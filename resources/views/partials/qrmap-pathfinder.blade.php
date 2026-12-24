{{-- resources/views/partials/qrmap-pathfinder.blade.php : script intégré à la page (évite les 404 du dossier public) --}}
@verbatim
<script>
/*!
 * QRMap Pathfinder — moteur de navigation côté client
 * public/js/qrmap-pathfinder.js
 *
 * Portage FIDÈLE de app/Services/AStarPathfinder.php (v2 : plusieurs portes,
 * porte principale de sortie, pièces de départ / d'arrivée « à murs »).
 * Mêmes règles, même grille 100×100, même ordre de départage du tas, même
 * simplification Douglas-Peucker (ε = 1.5) : pour un même plan, le téléphone
 * calcule exactement le même itinéraire que le serveur.
 *
 * Pourquoi : chaque scan déclenchait un A* en PHP. Calculé sur le téléphone,
 * l'itinéraire est instantané, ne coûte rien au serveur et fonctionne hors
 * ligne dès que le plan du bâtiment est en cache.
 *
 * Utilisation navigateur : <script src="/js/qrmap-pathfinder.js"><\/script>
 *   → window.QRMapPathfinder
 * Utilisation Node (tests) : const PF = require('./qrmap-pathfinder.js');
 */
(function (root, factory) {
    if (typeof module === 'object' && module.exports) module.exports = factory();
    else root.QRMapPathfinder = factory();
})(typeof self !== 'undefined' ? self : this, function () {
    'use strict';

    const GRID = 100;
    const DOOR_HALF = 1;     // demi-largeur d'ouverture d'une porte (cases)
    const EDGE_TOL = 0.75;   // tolérance (%) d'un point d'arrivée posé sur un mur
    const DOOR_TOL = 3.0;    // distance (%) pour considérer un point « sur » une porte

    // Identiques à AStarPathfinder::OPEN_KEYWORDS / CONNECTOR_KEYWORDS (français + anglais)
    const OPEN_KEYWORDS = [
        'couloir', 'hall', 'accueil', 'sortie', 'entrée', 'entree',
        'escalier', 'ascenseur', 'attente', 'circulation', 'palier',
        'allée', 'allee', 'galerie', 'lobby', 'lounge', 'foyer',
        'terrasse', 'passage', 'rampe', 'esplanade', 'parvis',
        'corridor', 'reception', 'entrance', 'exit', 'stair', 'elevator', 'lift',
        'landing', 'waiting', 'walkway', 'aisle', 'gallery', 'terrace', 'ramp',
        'concourse', 'atrium',
    ];
    const CONNECTOR_KEYWORDS = ['ascenseur', 'escalier', 'palier', 'élévateur', 'elevateur', 'stair', 'elevator', 'lift', 'landing'];

    // Réplique de round() PHP : 1) pré-arrondi à 15 chiffres significatifs, qui
    // absorbe les erreurs de flottant (28.5/100*100 = 28.499999999999996 → 28.5),
    // 2) arrondi « loin de zéro » sur les .5. Sans ça, quelques cases de grille
    // diffèrent d'une unité et le chemin n'est plus identique au serveur.
    function phpRound(v, dec) {
        const m = Math.pow(10, dec || 0);
        const x = parseFloat((Math.abs(v) * m).toPrecision(15));
        const r = Math.round(x) / m;
        return v < 0 ? -r : r;
    }
    function num(v) { return typeof v === 'number' ? v : parseFloat(v); }

    function isOpenZone(name) {
        const n = String(name || '').toLowerCase();
        for (let i = 0; i < OPEN_KEYWORDS.length; i++) if (n.includes(OPEN_KEYWORDS[i])) return true;
        return false;
    }
    function pointInRect(px, py, rx, ry, rw, rh) {
        return px >= rx && px < rx + rw && py >= ry && py < ry + rh;
    }

    // ── Tas binaire min, même ordre que SplMinHeap sur [f, x, y] ────────────
    // (compare f, puis x, puis y — indispensable pour obtenir les mêmes chemins)
    function lessThan(a, b) {
        if (a[0] !== b[0]) return a[0] < b[0];
        if (a[1] !== b[1]) return a[1] < b[1];
        return a[2] < b[2];
    }
    class MinHeap {
        constructor() { this.a = []; }
        get size() { return this.a.length; }
        push(v) {
            const a = this.a; a.push(v);
            let i = a.length - 1;
            while (i > 0) {
                const p = (i - 1) >> 1;
                if (!lessThan(a[i], a[p])) break;
                [a[i], a[p]] = [a[p], a[i]]; i = p;
            }
        }
        pop() {
            const a = this.a, top = a[0], last = a.pop();
            if (a.length) {
                a[0] = last;
                let i = 0;
                for (;;) {
                    const l = 2 * i + 1, r = l + 1;
                    let m = i;
                    if (l < a.length && lessThan(a[l], a[m])) m = l;
                    if (r < a.length && lessThan(a[r], a[m])) m = r;
                    if (m === i) break;
                    [a[i], a[m]] = [a[m], a[i]]; i = m;
                }
            }
            return top;
        }
    }

    // ── A* ──────────────────────────────────────────────────────────────────
    function cell(p) { return Math.max(0, Math.min(GRID - 1, phpRound(p / 100 * GRID))); }
    function rect(room) {
        return [phpRound(num(room.x) / 100 * GRID), phpRound(num(room.y) / 100 * GRID),
                phpRound(num(room.w) / 100 * GRID), phpRound(num(room.h) / 100 * GRID)];
    }

    // ════════════════════════════════════════════════════════════════════════
    // MOTEUR v3 — en mètres, d'après les vraies formes
    //
    // - Cases carrées en mètres (0,25 m au mieux), au lieu de 1 % du bâtiment.
    // - Hors du contour : interdit. Dans le contour, le vide est une circulation.
    // - Une fente de moins de 0,9 m entre deux murs n'est pas un passage.
    // - Chaque zone a un type (zoneOf) : circ, pass, conn, room, block.
    // - Le trajet s'écarte des murs (milieu des couloirs) et évite les virages inutiles.
    //
    // Coûts ENTIERS partout dans la recherche : le téléphone et le serveur
    // (AStarPathfinder::search3) trouvent exactement le même trajet.
    // ════════════════════════════════════════════════════════════════════════
    const MIN_CELL = 0.25, MAX_CELLS = 160;  // taille des cases
    const GAP_M = 0.9;                       // fente la plus large refermée (m)
    const CLEAR_M = 2.0;                     // on cherche à rester à cette distance des murs
    const TURN_M = 3.0;                      // un virage « coûte » autant que cette distance
    const COST = { circ: 10, conn: 30, pass: 30, inside: 10, voidIn: 11, voidOut: 40, wait: 18 };   // wait : salle d'attente, franchissable mais pas un couloir
    const ZONES = ['circ', 'pass', 'conn', 'room', 'block'];
    const WAIT_RE = /attente|waiting|lounge/;
    const PASS_RE = /\b(espace vert|espaces verts|jardin|pelouse|gazon|parking|stationnement|cour|parc|patio|garden|lawn|green area|courtyard|car park)\b/;
    const BLOCK_RE = /\b(bassin|fontaine|chantier|pond|fountain|construction site)\b/;

    /** Type d'une zone : celui choisi dans l'éditeur, sinon déduit du nom. */
    function zoneOf(room) {
        if (room && ZONES.indexOf(room.zone) >= 0) return room.zone;
        const n = String((room && room.name) || '').toLowerCase();
        for (let i = 0; i < CONNECTOR_KEYWORDS.length; i++)
            if (CONNECTOR_KEYWORDS[i] !== 'palier' && CONNECTOR_KEYWORDS[i] !== 'landing' && n.includes(CONNECTOR_KEYWORDS[i])) return 'conn';
        if (isOpenZone(n)) return 'circ';
        if (BLOCK_RE.test(n)) return 'block';
        if (PASS_RE.test(n)) return 'pass';
        return 'room';
    }
    const isSolid = z => z === 'room' || z === 'block';

    /** Contour {x,y,cx?,cy?}[] → sommets en mètres (12 segments par côté arrondi). */
    function outlineMeters(outline, W, D) {
        if (!Array.isArray(outline) || outline.length < 3) return null;
        const out = [], n = outline.length;
        for (let i = 0; i < n; i++) {
            const p = outline[i], q = outline[(i + 1) % n];
            const x = num(p.x), y = num(p.y), x2 = num(q.x), y2 = num(q.y);
            out.push([x / 100 * W, y / 100 * D]);
            if (p.cx === undefined || p.cx === null || p.cy === undefined || p.cy === null) continue;
            const cx = num(p.cx), cy = num(p.cy);
            for (let s = 1; s < 12; s++) {
                const t = s / 12, u = 1 - t;
                out.push([(u * u * x + 2 * u * t * cx + t * t * x2) / 100 * W, (u * u * y + 2 * u * t * cy + t * t * y2) / 100 * D]);
            }
        }
        return out;
    }
    function inPoly(poly, x, y) {
        let inside = false;
        for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) {
            const a = poly[i], b = poly[j];
            if ((a[1] > y) !== (b[1] > y) && x < (b[0] - a[0]) * (y - a[1]) / (b[1] - a[1]) + a[0]) inside = !inside;
        }
        return inside;
    }

    /** Forme d'une pièce en mètres. Une zone plus étroite qu'une case est élargie à une case. */
    function shapeOf(room, W, D, c) {
        let x = num(room.x) / 100 * W, y = num(room.y) / 100 * D, w = num(room.w) / 100 * W, h = num(room.h) / 100 * D;
        const s = { kind: 'rect', x, y, w, h, bx: x, by: y, bw: w, bh: h };
        if (room.shape === 'circle') s.kind = 'circle';
        else if (room.shape === 'poly' && Array.isArray(room.points) && room.points.length >= 3) {
            s.kind = 'poly';
            s.pts = room.points.map(p => [num(p[0]) / 100 * W, num(p[1]) / 100 * D]);
        }
        if (s.kind === 'rect') {
            if (w < c) { s.x = x + w / 2 - c / 2; s.w = c; }
            if (h < c) { s.y = y + h / 2 - c / 2; s.h = c; }
        }
        return s;
    }
    function inShape(s, x, y) {
        if (x < s.x || x >= s.x + s.w || y < s.y || y >= s.y + s.h) return false;
        if (s.kind === 'rect') return true;
        if (s.kind === 'poly') return inPoly(s.pts, x, y);
        const dx = (x - s.x - s.w / 2) / (s.w / 2), dy = (y - s.y - s.h / 2) / (s.h / 2);
        return dx * dx + dy * dy <= 1;
    }

    /**
     * Recherche v3. plan : { outline, w, d } (contour en %, dimensions en mètres).
     * @returns {Array|null} points en %, ou null si aucun trajet
     */
    function search3(rooms, from, to, solidEnd, plan, anyExit) {
        rooms = rooms || [];
        const W = plan.w, D = plan.d;
        const c = Math.max(MIN_CELL, Math.max(W, D) / MAX_CELLS);
        const nx = Math.max(1, Math.ceil(W / c - 1e-9)), ny = Math.max(1, Math.ceil(D / c - 1e-9)), N = nx * ny;
        const cellX = m => Math.max(0, Math.min(nx - 1, Math.floor(m / c)));
        const cellY = m => Math.max(0, Math.min(ny - 1, Math.floor(m / c)));
        const sx = num(from.x) / 100 * W, sy = num(from.y) / 100 * D;
        const tx = num(to.x) / 100 * W, ty = num(to.y) / 100 * D;
        const start = cellY(sy) * nx + cellX(sx);

        const shapes = rooms.map(r => shapeOf(r, W, D, c));
        const zones = rooms.map(zoneOf);
        const outline = outlineMeters(plan.outline, W, D);

        // ── 1. Coût de chaque case ; owner : -1 libre, -2 dehors, i = pièce pleine ──
        const cost = new Int32Array(N).fill(outline ? COST.voidIn : COST.voidOut);
        const owner = new Int32Array(N).fill(-1);
        const isVoid = new Uint8Array(N).fill(1);
        if (outline)
            for (let j = 0; j < ny; j++)
                for (let i = 0; i < nx; i++)
                    if (!inPoly(outline, (i + .5) * c, (j + .5) * c)) owner[j * nx + i] = -2;
        const each = function (s, fn) {
            const i0 = cellX(s.x), i1 = cellX(s.x + s.w), j0 = cellY(s.y), j1 = cellY(s.y + s.h);
            for (let j = j0; j <= j1; j++)
                for (let i = i0; i <= i1; i++)
                    if (inShape(s, (i + .5) * c, (j + .5) * c)) fn(j * nx + i, i, j);
        };
        ['pass', 'circ', 'conn'].forEach(function (z) {
            shapes.forEach(function (s, i) {
                if (zones[i] !== z) return;
                const v = z === 'circ' && WAIT_RE.test(String(rooms[i].name || '').toLowerCase()) ? COST.wait : COST[z];
                each(s, function (k) { if (z !== 'circ' || isVoid[k] || cost[k] > v) cost[k] = v; isVoid[k] = 0; });
            });
        });

        // ── 2. Pièces pleines ; départ et arrivée « à murs » ──
        const destIdx = plan.probe ? null : destRoomIndex(rooms, to, solidEnd);   // probe : grille seule, pour walkable()
        const inner = function (a, b) {      // la zone a est entièrement dans la pièce b
            return a.bx >= b.bx - .01 && a.by >= b.by - .01 && a.bx + a.bw <= b.bx + b.bw + .01 && a.by + a.bh <= b.by + b.bh + .01;
        };
        const doorR = Math.max(.6, 1.5 * c);
        const openings = [];
        const addDoors = function (list) { list.forEach(d => openings.push([d.x / 100 * W, d.y / 100 * D, d.w !== null ? Math.max(doorR, d.w / 100 * W / 2) : doorR])); };
        rooms.forEach(function (room, i) {
            if (!isSolid(zones[i])) return;
            const s = shapes[i], doors = zones[i] === 'block' ? [] : doorsOf(room);
            const hasStart = inShape(s, sx, sy);
            const hasEnd = !solidEnd && inShape(s, tx, ty);
            if (hasStart && doors.length) {
                const main = doors.filter(d => d.main);
                addDoors(main.length && !anyExit ? main : doors);
            } else if (i === destIdx) {
                addDoors(doors);
            } else if (hasStart || hasEnd) {
                each(s, function (k) { if (owner[k] === -1) { cost[k] = COST.inside; isVoid[k] = 0; } });
                return;
            } else {
                // Obstacle plein, sauf les circulations dessinées à l'intérieur (hall d'un bâtiment…)
                const holes = [];
                shapes.forEach(function (t, j) { if (j !== i && !isSolid(zones[j]) && inner(t, s)) holes.push(t); });
                each(s, function (k, cx, cy) {
                    if (owner[k] === -2) return;
                    if (zones[i] !== 'block' && holes.some(t => inShape(t, (cx + .5) * c, (cy + .5) * c))) return;
                    owner[k] = i;
                });
                return;
            }
            // Murs : cases de la pièce qui touchent l'extérieur de la pièce
            each(s, function (k, cx, cy) {
                const x = (cx + .5) * c, y = (cy + .5) * c;
                if (inShape(s, x - c, y) && inShape(s, x + c, y) && inShape(s, x, y - c) && inShape(s, x, y + c)) {
                    if (owner[k] === -1) { cost[k] = COST.inside; isVoid[k] = 0; }
                } else if (owner[k] === -1) owner[k] = i;
            });
        });

        // ── 3. Fentes : vide coincé entre deux murs à moins de GAP_M ──
        const width = function (a, b, run, horiz) {
            if (a >= 0 && b >= 0 && shapes[a].kind === 'rect' && shapes[b].kind === 'rect')
                return horiz ? shapes[b].bx - shapes[a].bx - shapes[a].bw : shapes[b].by - shapes[a].by - shapes[a].bh;
            return run * c;
        };
        const slit = [];
        const scan = function (len, at, horiz) {
            let from0 = -1;
            for (let i = 0; i < len; i++) {
                const k = at(i);
                if (owner[k] === -1 && isVoid[k]) { if (from0 < 0) from0 = i; continue; }
                if (from0 > 0 && owner[k] !== -1 && owner[at(from0 - 1)] !== -1
                    && width(owner[at(from0 - 1)], owner[k], i - from0, horiz) < GAP_M)
                    for (let m = from0; m < i; m++) slit.push(at(m));
                from0 = -1;
            }
        };
        for (let j = 0; j < ny; j++) scan(nx, i => j * nx + i, true);
        for (let i = 0; i < nx; i++) scan(ny, j => j * nx + i, false);
        slit.forEach(k => { owner[k] = -2; });

        // ── 4. Portes : ouverture ronde autour de la porte ──
        openings.forEach(function ([x, y, r]) {
            const i0 = cellX(x - r), i1 = cellX(x + r), j0 = cellY(y - r), j1 = cellY(y + r);
            for (let j = j0; j <= j1; j++)
                for (let i = i0; i <= i1; i++) {
                    const dx = (i + .5) * c - x, dy = (j + .5) * c - y, k = j * nx + i;
                    if (dx * dx + dy * dy <= r * r && !(outline && owner[k] === -2 && !inPoly(outline, (i + .5) * c, (j + .5) * c))) {
                        if (owner[k] !== -1) cost[k] = COST.inside;
                        owner[k] = -1;
                    }
                }
        });

        if (plan.probe) { owner[start] = -1; return { nx, ny, c, owner, isVoid, start, shapes, zones, outline }; }

        // Cibles : les portes de la pièce, ou le point demandé
        let targets = [{ x: num(to.x), y: num(to.y) }];
        if (destIdx !== null && to.any_door) {
            const list = doorsOf(rooms[destIdx]).filter(d => !to.only_door || (Math.abs(d.x - num(to.x)) < 0.05 && Math.abs(d.y - num(to.y)) < 0.05));
            if (list.length) targets = list;
        }
        const goalAt = new Int32Array(N).fill(-1);
        const goals = targets.map(function (t, i) {
            const gx = cellX(t.x / 100 * W), gy = cellY(t.y / 100 * D), k = gy * nx + gx;
            if (goalAt[k] < 0) goalAt[k] = i;
            owner[k] = -1;
            return [gx, gy];
        });
        owner[start] = -1;

        // ── 5. Distance aux murs (cinquièmes de case), puis coût d'éloignement ──
        const FAR = 1000000, dist = new Int32Array(N);
        for (let k = 0; k < N; k++) dist[k] = owner[k] === -1 ? FAR : 0;
        for (let j = 0; j < ny; j++) for (let i = 0; i < nx; i++) {
            const k = j * nx + i; let d = dist[k];
            if (i > 0) d = Math.min(d, dist[k - 1] + 5);
            if (j > 0) { d = Math.min(d, dist[k - nx] + 5); if (i > 0) d = Math.min(d, dist[k - nx - 1] + 7); if (i < nx - 1) d = Math.min(d, dist[k - nx + 1] + 7); }
            dist[k] = d;
        }
        for (let j = ny - 1; j >= 0; j--) for (let i = nx - 1; i >= 0; i--) {
            const k = j * nx + i; let d = dist[k];
            if (i < nx - 1) d = Math.min(d, dist[k + 1] + 5);
            if (j < ny - 1) { d = Math.min(d, dist[k + nx] + 5); if (i < nx - 1) d = Math.min(d, dist[k + nx + 1] + 7); if (i > 0) d = Math.min(d, dist[k + nx - 1] + 7); }
            dist[k] = d;
        }
        const reach = Math.max(5, Math.floor(CLEAR_M / c * 5));
        for (let k = 0; k < N; k++) if (owner[k] === -1 && dist[k] < reach) cost[k] += Math.floor(14 * (reach - dist[k]) / reach);

        // ── 6. A* sur (case, direction) : les virages ont un coût ──
        const DX = [1, 1, 0, -1, -1, -1, 0, 1], DY = [0, 1, 1, 1, 0, -1, -1, -1];
        const turn = Math.floor(TURN_M / c * 100), TURN = [0, turn, turn, turn * 3, turn * 4];
        const h = function (x, y) {
            let best = Infinity;
            for (let g = 0; g < goals.length; g++) {
                const a = Math.abs(x - goals[g][0]), b = Math.abs(y - goals[g][1]);
                const d = a > b ? 10 * a + 4 * b : 10 * b + 4 * a;
                if (d < best) best = d;
            }
            return best * 10;
        };
        const STATES = N * 9, g = new Int32Array(STATES).fill(2000000000), prev = new Int32Array(STATES).fill(-1), done = new Uint8Array(STATES);
        const SHIFT = 1048576;                                             // f × 2^20 + état : un seul entier par entrée
        const heap = [];
        const push = function (v) { let i = heap.length; heap.push(v); while (i > 0) { const p = (i - 1) >> 1; if (heap[p] <= v) break; heap[i] = heap[p]; i = p; } heap[i] = v; };
        const pop = function () {
            const top = heap[0], v = heap.pop(), n = heap.length;
            if (n) { let i = 0; for (;;) { let m = 2 * i + 1; if (m >= n) break; if (m + 1 < n && heap[m + 1] < heap[m]) m++; if (heap[m] >= v) break; heap[i] = heap[m]; i = m; } heap[i] = v; }
            return top;
        };
        const s0 = start * 9 + 8;
        g[s0] = 0; push(h(start % nx, Math.floor(start / nx)) * SHIFT + s0);
        let end = -1;
        while (heap.length) {
            const st = pop() % SHIFT;
            if (done[st]) continue;
            done[st] = 1;
            const dir = st % 9, k = (st - dir) / 9, x = k % nx, y = (k - x) / nx;
            if (goalAt[k] >= 0) { end = st; break; }
            for (let d = 0; d < 8; d++) {
                const x2 = x + DX[d], y2 = y + DY[d];
                if (x2 < 0 || y2 < 0 || x2 >= nx || y2 >= ny) continue;
                const k2 = y2 * nx + x2;
                if (owner[k2] !== -1) continue;
                if ((d & 1) && (owner[y * nx + x2] !== -1 || owner[y2 * nx + x] !== -1)) continue;
                const st2 = k2 * 9 + d;
                if (done[st2]) continue;
                let a = dir === 8 ? 0 : Math.abs(d - dir); if (a > 4) a = 8 - a;
                const t = g[st] + ((d & 1) ? 14 : 10) * cost[k2] + TURN[a];
                if (t < g[st2]) { g[st2] = t; prev[st2] = st; push((t + h(x2, y2)) * SHIFT + st2); }
            }
        }
        if (end < 0) return null;

        // ── 7. Points de virage, en mètres ──
        const cells = [];
        for (let st = end; st >= 0; st = prev[st]) { const k = (st - st % 9) / 9; cells.push([k % nx, Math.floor(k / nx)]); }
        cells.reverse();
        let pts = [];
        cells.forEach(function (p, i) {
            const a = cells[i - 1], b = cells[i + 1];
            if (a && b && b[0] - p[0] === p[0] - a[0] && b[1] - p[1] === p[1] - a[1]) return;
            pts.push([(p[0] + .5) * c, (p[1] + .5) * c]);
        });
        // Départ et arrivée exacts : le premier et le dernier tronçon restent d'équerre
        const goal = targets[goalAt[(end - end % 9) / 9]], ex = goal.x / 100 * W, ey = goal.y / 100 * D;
        if (pts.length < 2) pts = [[sx, sy], [ex, ey]];
        else {
            const square = function (p, q, x, y) {                         // p : extrémité, q : point suivant
                if (p[0] === q[0]) q[0] = x; else if (p[1] === q[1]) q[1] = y;
                p[0] = x; p[1] = y;
            };
            if (pts.length > 2) { square(pts[0], pts[1], sx, sy); if (pts.length > 3) square(pts[pts.length - 1], pts[pts.length - 2], ex, ey); }
            pts[0] = [sx, sy]; pts[pts.length - 1] = [ex, ey];
        }

        // ── 8. Lissage : on remplace un détour par une ligne droite si elle ne coûte pas plus ──
        const line = function (a, b) {
            const L = Math.sqrt((b[0] - a[0]) * (b[0] - a[0]) + (b[1] - a[1]) * (b[1] - a[1])), n = Math.max(1, Math.ceil(L / (c / 2)));
            let sum = 0;
            for (let i = 0; i <= n; i++) {
                const k = cellY(a[1] + (b[1] - a[1]) * i / n) * nx + cellX(a[0] + (b[0] - a[0]) * i / n);
                if (owner[k] !== -1) return Infinity;
                sum += cost[k];
            }
            return sum / (n + 1) * L * 100 / 10;
        };
        const n = pts.length, best = new Array(n).fill(Infinity), back = new Array(n).fill(-1), bend = TURN_M * 100;
        best[0] = 0;
        for (let j = 1; j < n; j++)
            for (let i = 0; i < j; i++) {
                let l = line(pts[i], pts[j]);
                if (l === Infinity && j === i + 1) l = 1e9;                 // tronçon trouvé par l'A* : toujours permis
                const v = best[i] + l + (i > 0 ? bend : 0);
                if (v < best[j] - 1e-6) { best[j] = v; back[j] = i; }
            }
        const out = [];
        for (let i = n - 1; i >= 0; i = back[i]) out.push({ x: phpRound(pts[i][0] / W * 100, 2), y: phpRound(pts[i][1] / D * 100, 2) });
        return out.reverse();
    }

    /**
     * Où peut-on marcher ? Carte affichée dans l'éditeur, avec les règles du calcul v3.
     *
     * starts : points de départ en % (QR codes, ascenseurs).
     * @returns {
     *   nx, ny, c,
     *   cells : par case, 0 rien, 1 accessible, 2 libre mais isolé, 3 hors des zones (évité), 4 trop étroit
     *   rooms : par pièce, 'ok' | 'nodoor' (accessible, sans porte) | 'blocked' | 'closed' (zone interdite)
     *   reach : par départ, une carte des cases atteintes
     * }
     */
    function walkable(rooms, plan, starts) {
        rooms = rooms || [];
        const p = { outline: plan.outline || null, w: num(plan.w), d: num(plan.d), probe: true };
        const base = search3(rooms, { x: -1e6, y: -1e6 }, { x: -1e6, y: -1e6 }, true, p, false);
        const { nx, ny, c, shapes, zones, outline } = base, N = nx * ny;
        const next = function (owner, k, fn) {                 // mêmes déplacements que la recherche
            const x = k % nx, y = (k - x) / nx;
            for (let dy = -1; dy <= 1; dy++) for (let dx = -1; dx <= 1; dx++) {
                if (!dx && !dy) continue;
                const x2 = x + dx, y2 = y + dy;
                if (x2 < 0 || y2 < 0 || x2 >= nx || y2 >= ny) continue;
                if (dx && dy && (owner[y * nx + x2] !== -1 || owner[y2 * nx + x] !== -1)) continue;
                fn(y2 * nx + x2);
            }
        };
        const grids = [];
        const reach = (starts || []).map(function (s) {
            const seen = new Uint8Array(N);
            [false, true].forEach(function (anyExit) {         // porte principale, sinon les autres portes
                const g = search3(rooms, s, s, true, p, anyExit), stack = [g.start], mine = new Uint8Array(N);
                mine[g.start] = 1;
                while (stack.length) {
                    const k = stack.pop(); seen[k] = 1;
                    next(g.owner, k, function (k2) { if (!mine[k2] && g.owner[k2] === -1) { mine[k2] = 1; stack.push(k2); } });
                }
                grids.push({ owner: g.owner, seen: mine });
            });
            return seen;
        });
        const any = new Uint8Array(N);
        reach.forEach(r => { for (let k = 0; k < N; k++) if (r[k]) any[k] = 1; });

        // Une pièce est accessible si l'une de ses portes touche une case atteinte
        const touches = function (region) {
            return grids.some(function (g) {
                const own = g.owner.slice(); region.forEach(k => { own[k] = -1; });
                return region.some(function (k) {
                    if (g.seen[k]) return true;
                    let hit = false; next(own, k, k2 => { if (g.seen[k2]) hit = true; }); return hit;
                });
            });
        };
        const within = function (x0, y0, x1, y1, test) {
            const out = [];
            for (let j = Math.max(0, Math.floor(y0 / c)); j <= Math.min(ny - 1, Math.floor(y1 / c)); j++)
                for (let i = Math.max(0, Math.floor(x0 / c)); i <= Math.min(nx - 1, Math.floor(x1 / c)); i++) {
                    const x = (i + .5) * c, y = (j + .5) * c;
                    if (test(x, y, j * nx + i)) out.push(j * nx + i);
                }
            return out;
        };
        const doorR = Math.max(.6, 1.5 * c);
        // Vérification par la vraie recherche (cas douteux : pièce sans porte, ou jugée inaccessible),
        // dans une limite de temps pour que l'éditeur reste fluide sur un très grand plan
        const t0 = Date.now(), real = { outline: p.outline, w: p.w, d: p.d };
        const check = function (room, guess) {
            if (Date.now() - t0 > 800) return guess;
            const solid = hasDoor(room), to = targetPoint(room);
            return (starts || []).some(f => search3(rooms, f, to, solid, real, false) || search3(rooms, f, to, solid, real, true));
        };
        const status = rooms.map(function (room, i) {
            const s = shapes[i];
            if (zones[i] === 'block') return 'closed';
            const free = within(s.x, s.y, s.x + s.w, s.y + s.h, (x, y, k) => inShape(s, x, y) && (base.owner[k] === -1 || base.owner[k] === i));
            if (zones[i] !== 'room') return free.some(k => any[k]) ? 'ok' : 'blocked';
            const doors = doorsOf(room);
            if (!doors.length) return check(room, touches(free)) ? 'nodoor' : 'blocked';
            const near = doors.some(function (d) {
                const x = d.x / 100 * p.w, y = d.y / 100 * p.d, r = d.w !== null ? Math.max(doorR, d.w / 100 * p.w / 2) : doorR;
                const region = within(x - r, y - r, x + r, y + r, (a, b) => (a - x) * (a - x) + (b - y) * (b - y) <= r * r && !(outline && !inPoly(outline, a, b)));
                const gx = Math.max(0, Math.min(nx - 1, Math.floor(x / c))), gy = Math.max(0, Math.min(ny - 1, Math.floor(y / c)));
                region.push(gy * nx + gx);                      // la case de la porte est toujours ouverte
                return touches(region);
            });
            return near || check(room, false) ? 'ok' : 'blocked';
        });

        const cells = new Uint8Array(N);
        for (let k = 0; k < N; k++) {
            const x = (k % nx + .5) * c, y = (Math.floor(k / nx) + .5) * c;
            if (any[k]) cells[k] = !outline && base.isVoid[k] && base.owner[k] === -1 ? 3 : 1;
            else if (base.owner[k] === -1) cells[k] = !outline && base.isVoid[k] ? 0 : 2;
            else if (base.owner[k] === -2 && (!outline || inPoly(outline, x, y))) cells[k] = 4;
        }
        return { nx, ny, c, cells, rooms: status, reach };
    }

    /** plan : { outline, w, d } ; sans plan, seul l'ancien calcul (v2) est utilisé. */
    function find(rooms, from, to, solidEnd, plan) {
        if (plan && num(plan.w) > 0 && num(plan.d) > 0) {
            const p = { outline: plan.outline || null, w: num(plan.w), d: num(plan.d) };
            const v3 = search3(rooms, from, to, solidEnd, p, false) || search3(rooms, from, to, solidEnd, p, true);
            if (v3) return v3;
        }
        // Secours : ancien calcul, si une porte ou un contour mal placé ne laisse aucun passage
        // 1) règles complètes  2) toutes les portes de sortie  3) ancien modèle
        const path = search(rooms, from, to, solidEnd, false)
                  || search(rooms, from, to, solidEnd, false, true)
                  || search(rooms, from, to, solidEnd, true);
        if (path) return path;
        return [
            { x: phpRound(num(from.x), 1), y: phpRound(num(from.y), 1) },
            { x: phpRound(num(to.x), 1),   y: phpRound(num(to.y), 1) },
        ];
    }

    function search(rooms, from, to, solidEnd, legacy, anyExit) {
        const G = GRID;
        rooms = rooms || [];
        const grid = new Uint8Array(G * G); // 0 = libre, 1 = mur

        const startX = cell(num(from.x)), startY = cell(num(from.y));
        const endX = cell(num(to.x)), endY = cell(num(to.y));

        // 1. Pièce d'arrivée « à murs » et cibles
        const destIdx = legacy ? null : destRoomIndex(rooms, to, solidEnd);
        let goals = [[endX, endY]];
        if (destIdx !== null && to.any_door) {
            goals = doorsOf(rooms[destIdx])
                .filter(d => !to.only_door || (Math.abs(d.x - num(to.x)) < 0.05 && Math.abs(d.y - num(to.y)) < 0.05))
                .map(d => doorOpening(rooms[destIdx], d).goal);
            if (!goals.length) goals = [[endX, endY]];
        }

        // 2. Grille
        const walled = [], openings = [];
        rooms.forEach(function (room, i) {
            if (isOpenZone(room.name)) return;
            const [rx, ry, rw, rh] = rect(room);
            const doors = legacy ? [] : doorsOf(room);
            const inStart = pointInRect(startX, startY, rx, ry, rw, rh);
            if (inStart && doors.length) {
                const main = doors.filter(d => d.main);
                walled.push([i, (main.length && !anyExit) ? main : doors]);
                return;
            }
            if (i === destIdx) { walled.push([i, doors]); return; }
            if (inStart) return;
            if (!solidEnd && pointInRect(endX, endY, rx, ry, rw, rh)) return;
            for (let cy = Math.max(0, ry); cy < Math.min(ry + rh, G); cy++)
                for (let cx = Math.max(0, rx); cx < Math.min(rx + rw, G); cx++)
                    grid[cy * G + cx] = 1;
        });
        walled.forEach(function ([i, doors]) {
            const [rx, ry, rw, rh] = rect(rooms[i]);
            const x2 = rx + rw - 1, y2 = ry + rh - 1;
            for (let cy = ry; cy <= y2; cy++)
                for (let cx = rx; cx <= x2; cx++)
                    if ((cx === rx || cx === x2 || cy === ry || cy === y2) && cx >= 0 && cy >= 0 && cx < G && cy < G)
                        grid[cy * G + cx] = 1;
            doors.forEach(d => doorOpening(rooms[i], d).cells.forEach(c => openings.push(c)));
        });
        openings.forEach(([cx, cy]) => { grid[cy * G + cx] = 0; });
        grid[startY * G + startX] = 0;
        goals.forEach(([gx, gy]) => { grid[gy * G + gx] = 0; });

        // 3. A* multi-cibles
        const isGoal = new Uint8Array(G * G);
        goals.forEach(([gx, gy]) => { isGoal[gy * G + gx] = 1; });
        const h = function (x, y) {
            let best = Infinity;
            for (let k = 0; k < goals.length; k++) {
                const d = Math.abs(x - goals[k][0]) + Math.abs(y - goals[k][1]);
                if (d < best) best = d;
            }
            return best;
        };

        const open = new MinHeap();
        const closed = new Uint8Array(G * G);
        const cameFrom = new Int32Array(G * G).fill(-1);
        const gScore = new Float64Array(G * G).fill(Infinity);
        gScore[startY * G + startX] = 0;
        open.push([h(startX, startY), startX, startY]);

        const dirs = [[0,1],[0,-1],[1,0],[-1,0],[1,1],[1,-1],[-1,1],[-1,-1]];
        let found = null, it = 0;
        const maxIt = G * G * 2;

        while (open.size && it++ < maxIt) {
            const cur = open.pop(), cx = cur[1], cy = cur[2], ck = cy * G + cx;
            if (isGoal[ck]) { found = [cx, cy]; break; }
            if (closed[ck]) continue;
            closed[ck] = 1;
            for (let d = 0; d < 8; d++) {
                const dx = dirs[d][0], dy = dirs[d][1], nx = cx + dx, ny = cy + dy;
                if (nx < 0 || nx >= G || ny < 0 || ny >= G) continue;
                if (grid[ny * G + nx] === 1) continue;
                if (dx !== 0 && dy !== 0 && grid[cy * G + nx] === 1 && grid[ny * G + cx] === 1) continue;
                const nk = ny * G + nx;
                if (closed[nk]) continue;
                const tg = gScore[ck] + ((dx !== 0 && dy !== 0) ? 1.414 : 1.0);
                if (tg < gScore[nk]) {
                    cameFrom[nk] = ck;
                    gScore[nk] = tg;
                    open.push([tg + h(nx, ny), nx, ny]);
                }
            }
        }
        if (!found) return null;

        // 4. Reconstruction + simplification
        const path = [];
        let cx = found[0], cy = found[1];
        while (!(cx === startX && cy === startY)) {
            path.push({ x: phpRound(cx / G * 100, 1), y: phpRound(cy / G * 100, 1) });
            const prev = cameFrom[cy * G + cx];
            if (prev < 0) break;
            cx = prev % G; cy = (prev - cx) / G;
        }
        path.push({ x: phpRound(startX / G * 100, 1), y: phpRound(startY / G * 100, 1) });
        path.reverse();
        return simplify(path, 1.5);
    }

    // ── Douglas-Peucker (identique au PHP) ──────────────────────────────────
    function perpendicularDistance(p, a, b) {
        const dx = b.x - a.x, dy = b.y - a.y;
        if (dx === 0 && dy === 0) return Math.sqrt((p.x - a.x) ** 2 + (p.y - a.y) ** 2);
        let t = ((p.x - a.x) * dx + (p.y - a.y) * dy) / (dx * dx + dy * dy);
        t = Math.max(0, Math.min(1, t));
        return Math.sqrt((p.x - (a.x + t * dx)) ** 2 + (p.y - (a.y + t * dy)) ** 2);
    }
    function simplify(points, eps) {
        if (points.length <= 2) return points;
        let dmax = 0, index = 0;
        const end = points.length - 1;
        for (let i = 1; i < end; i++) {
            const d = perpendicularDistance(points[i], points[0], points[end]);
            if (d > dmax) { dmax = d; index = i; }
        }
        if (dmax > eps) {
            const left = simplify(points.slice(0, index + 1), eps);
            const right = simplify(points.slice(index), eps);
            return left.slice(0, -1).concat(right);
        }
        return [points[0], points[end]];
    }

    // ── Pièces : centre, porte, connecteurs ─────────────────────────────────
    function roomCenter(room) {
        return { x: num(room.x) + num(room.w) / 2, y: num(room.y) + num(room.h) / 2 };
    }
    // Toutes les portes : 'doors' (liste) + ancien 'door' (objet), dédoublonnées
    function doorsOf(room) {
        if (!room) return [];
        const raw = [];
        if (Array.isArray(room.doors)) room.doors.forEach(d => raw.push(d));
        if (room.door && typeof room.door === 'object') raw.push(room.door);
        const out = [];
        raw.forEach(function (d) {
            if (!d || typeof d !== 'object') return;
            const x = num(d.x), y = num(d.y);
            if (!isFinite(x) || !isFinite(y)) return;
            const dup = out.find(o => Math.abs(o.x - x) < 0.05 && Math.abs(o.y - y) < 0.05);
            if (dup) { dup.main = dup.main || !!d.main; return; }
            const w = num(d.w);
            out.push({ x, y, main: !!d.main, w: isFinite(w) ? w : null });
        });
        return out;
    }
    // Porte principale, sinon la première
    function doorOf(room) {
        const ds = doorsOf(room);
        if (!ds.length) return null;
        const m = ds.find(d => d.main) || ds[0];
        return { x: m.x, y: m.y };
    }
    function hasDoor(room) { return doorOf(room) !== null; }
    // Avec portes : cible « n'importe quelle porte » (la plus proche gagne)
    function targetPoint(room) {
        const d = doorOf(room);
        return d ? { x: d.x, y: d.y, any_door: true } : roomCenter(room);
    }
    function doorOpening(room, door) {
        const G = GRID;
        const [rx, ry, rw, rh] = rect(room);
        const s = snapToEdge(room, door.x, door.y);
        const x2 = rx + rw - 1, y2 = ry + rh - 1;
        let wx, wy, n, t;
        if (s.side === 'left')       { wx = rx; wy = Math.max(ry, Math.min(y2, cell(s.y))); n = [-1, 0]; t = [0, 1]; }
        else if (s.side === 'right') { wx = x2; wy = Math.max(ry, Math.min(y2, cell(s.y))); n = [1, 0];  t = [0, 1]; }
        else if (s.side === 'top')   { wy = ry; wx = Math.max(rx, Math.min(x2, cell(s.x))); n = [0, -1]; t = [1, 0]; }
        else                         { wy = y2; wx = Math.max(rx, Math.min(x2, cell(s.x))); n = [0, 1];  t = [1, 0]; }
        const half = door.w !== null ? Math.max(1, phpRound(door.w / 100 * G / 2)) : DOOR_HALF;
        const cells = [];
        for (let k = -half; k <= half; k++)
            for (let depth = -1; depth <= 2; depth++) {
                const cx = wx + k * t[0] + depth * n[0], cy = wy + k * t[1] + depth * n[1];
                if (cx >= 0 && cy >= 0 && cx < G && cy < G) cells.push([cx, cy]);
            }
        return { goal: [Math.max(0, Math.min(G - 1, wx)), Math.max(0, Math.min(G - 1, wy))], cells };
    }
    function destRoomIndex(rooms, to, solidEnd) {
        const tx = num(to.x), ty = num(to.y);
        if (to.any_door) {
            for (let i = 0; i < rooms.length; i++)
                if (doorsOf(rooms[i]).some(d => Math.abs(d.x - tx) < 0.05 && Math.abs(d.y - ty) < 0.05)) return i;
            return null;
        }
        const tol = solidEnd ? EDGE_TOL : 0;
        let best = null, bestArea = Infinity;
        rooms.forEach(function (r, i) {
            if (!isSolid(zoneOf(r)) || !doorsOf(r).length) return;
            const x = num(r.x), y = num(r.y), w = num(r.w), hh = num(r.h);
            const inside = solidEnd
                ? (tx >= x - tol && tx <= x + w + tol && ty >= y - tol && ty <= y + hh + tol)
                : (tx > x && tx < x + w && ty > y && ty < y + hh);
            if (inside && w * hh < bestArea) { best = i; bestArea = w * hh; }
        });
        return best;
    }
    function validPoint(p) {
        return p && isFinite(num(p.x)) && isFinite(num(p.y)) ? { x: num(p.x), y: num(p.y) } : null;
    }

    function snapToEdge(room, x, y) {
        const rx = num(room.x), ry = num(room.y), rw = num(room.w), rh = num(room.h);
        const cx = Math.max(rx, Math.min(rx + rw, x)), cy = Math.max(ry, Math.min(ry + rh, y));
        const dL = cx - rx, dR = rx + rw - cx, dT = cy - ry, dB = ry + rh - cy;
        const m = Math.min(dL, dR, dT, dB);
        if (m === dL) return { x: rx, y: cy, side: 'left' };
        if (m === dR) return { x: rx + rw, y: cy, side: 'right' };
        if (m === dT) return { x: cx, y: ry, side: 'top' };
        return { x: cx, y: ry + rh, side: 'bottom' };
    }

    function findConnectorRoom(rooms, near) {
        const cands = (rooms || []).filter(function (r) {
            if (r.zone) return r.zone === 'conn';
            const n = String(r.name || '').toLowerCase();
            return CONNECTOR_KEYWORDS.some(k => n.includes(k));
        });
        if (!cands.length) return null;
        if (!near) return cands[0];
        return cands.slice().sort(function (a, b) {
            const ca = roomCenter(a), cb = roomCenter(b);
            const da = (ca.x - near.x) ** 2 + (ca.y - near.y) ** 2;
            const db = (cb.x - near.x) ** 2 + (cb.y - near.y) ** 2;
            return da - db;
        })[0];
    }

    /**
     * Itinéraire complet, même logique que NavigationController (patché).
     *
     * @param {object} p
     *   floors   : { [floorId]: { id, label, level, rooms:[] } }
     *   qr       : { floor_id, pos_x, pos_y }
     *   dest     : { floor_id, room_id, label }
     *   override : NavigationPath sérialisé ou null —
     *              { waypoints, end_point, smooth, segments:[{waypoints,end_point,smooth}] }
     * @returns même format que l'API /api/v1/navigate (type, segments[], …)
     */
    function route(p) {
        const floors = p.floors, qr = p.qr, dest = p.dest, ov = p.override || null;
        const cf = floors[qr.floor_id], df = floors[dest.floor_id];
        if (!cf || !df) return null;

        const from = { x: num(qr.pos_x), y: num(qr.pos_y) };
        const destRoom = (df.rooms || []).find(r => r.id === dest.room_id) || null;

        // Tronçons enregistrés (multi : ov.segments ; mono : colonnes plates)
        const bld = p.building;      // absent : ancien calcul (QRMAP_PATHFINDER=v2)
        const planOf = f => !bld ? null : ({ outline: f.outline || null, w: num(bld.width_m) || 40, d: num(bld.depth_m) || 25 });

        const saved = ov ? ((ov.segments && ov.segments.length)
            ? ov.segments
            : [{ waypoints: ov.waypoints, end_point: ov.end_point, smooth: ov.smooth }]) : [];

        // Priorité du point d'arrivée : porte enregistrée › porte du plan › centre
        // Pièce avec portes : l'arrivée est TOUJOURS une porte (celle choisie
        // par l'admin, sinon la plus rapide d'accès) ; sans porte : le centre.
        function doorNear(room, p) {
            const pt = validPoint(Array.isArray(p) ? { x: p[0], y: p[1] } : p);
            if (!pt) return null;
            let best = null, bd = DOOR_TOL;
            doorsOf(room).forEach(d => { const dd = Math.hypot(d.x - pt.x, d.y - pt.y); if (dd <= bd) { bd = dd; best = d; } });
            return best;
        }
        function arrival(savedSeg) {
            const ep = validPoint(savedSeg && savedSeg.end_point);
            if (destRoom && hasDoor(destRoom)) {
                const d = ep && doorNear(destRoom, ep);
                if (d) return { to: { x: d.x, y: d.y, any_door: true, only_door: true }, solid: true };
                return { to: targetPoint(destRoom), solid: true };
            }
            if (ep) return { to: ep, solid: true };
            if (destRoom) return { to: roomCenter(destRoom), solid: false };
            return { to: { x: 50, y: 50 }, solid: false };
        }
        // Tracé figé par l'admin : ignoré s'il finit ailleurs que sur une porte
        const figé = s => {
            if (!(s && Array.isArray(s.waypoints) && s.waypoints.length >= 2)) return null;
            if (destRoom && hasDoor(destRoom) && !doorNear(destRoom, s.waypoints[s.waypoints.length - 1])) return null;
            return s.waypoints;
        };

        // ── Même étage ───────────────────────────────────────────────────
        if (String(cf.id) === String(df.id)) {
            const a = arrival(saved[0]);
            const path = figé(saved[0]) || find(cf.rooms, from, a.to, a.solid, planOf(cf)) || [from, a.to];
            const seg = { floor_id: cf.id, floor_label: cf.label, floor_level: cf.level,
                          role: 'direct', path, smooth: !!(saved[0] && saved[0].smooth) };
            return {
                type: 'same_floor',
                current_floor: { id: cf.id, label: cf.label, level: cf.level },
                target_floor:  { id: df.id, label: df.label, level: df.level },
                destination: { label: dest.label, room: destRoom },
                instruction: 'Suivez le chemin vers ' + dest.label + '.',
                path, floor_id: cf.id, smooth: seg.smooth, segments: [seg],
                computed: 'client',
            };
        }

        // ── Multi-étages ─────────────────────────────────────────────────
        const connC = findConnectorRoom(cf.rooms, from);
        const connD = findConnectorRoom(df.rooms, connC ? roomCenter(connC) : null);
        const cC = connC ? roomCenter(connC) : { x: 50, y: 95 };
        const cD = connD ? roomCenter(connD) : cC;
        const a = arrival(saved[1]);

        const leg1 = ((saved[0] && Array.isArray(saved[0].waypoints) && saved[0].waypoints.length >= 2) ? saved[0].waypoints : null) || find(cf.rooms, from, cC, false, planOf(cf)) || [from, cC];
        const leg2 = figé(saved[1]) || find(df.rooms, cD, a.to, a.solid, planOf(df)) || [cD, a.to];

        const diff = df.level - cf.level, n = Math.abs(diff);
        const connLabel = (connC && connC.name) || (connD && connD.name) || 'escaliers/ascenseur';
        return {
            type: 'multi_floor',
            current_floor: { id: cf.id, label: cf.label, level: cf.level },
            target_floor:  { id: df.id, label: df.label, level: df.level },
            connector: { from: connC, to: connD },
            destination: { label: dest.label, room: destRoom },
            instruction: 'Dirigez-vous vers « ' + connLabel + ' », ' + (diff > 0 ? 'montez' : 'descendez') +
                ' de ' + n + ' niveau' + (n > 1 ? 'x' : '') + ', puis suivez le chemin jusqu\'à ' +
                dest.label + ' (' + df.label + ').',
            path: leg1, floor_id: cf.id, smooth: false,
            segments: [
                { floor_id: cf.id, floor_label: cf.label, floor_level: cf.level, role: 'vers_connecteur',
                  connector: connC, path: leg1, smooth: !!(saved[0] && saved[0].smooth) },
                { floor_id: df.id, floor_label: df.label, floor_level: df.level, role: 'depuis_connecteur',
                  connector: connD, path: leg2, smooth: !!(saved[1] && saved[1].smooth) },
            ],
            computed: 'client',
        };
    }

    return {
        GRID, OPEN_KEYWORDS, CONNECTOR_KEYWORDS,
        find, walkable, simplify, isOpenZone, zoneOf, roomCenter, doorsOf, doorOf, hasDoor, targetPoint,
        snapToEdge, findConnectorRoom, route,
    };
});
</script>
@endverbatim
