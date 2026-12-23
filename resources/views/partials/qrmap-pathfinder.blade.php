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

    function find(rooms, from, to, solidEnd) {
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
            if (isOpenZone(r.name) || !doorsOf(r).length) return;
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
            const path = figé(saved[0]) || find(cf.rooms, from, a.to, a.solid) || [from, a.to];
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

        const leg1 = ((saved[0] && Array.isArray(saved[0].waypoints) && saved[0].waypoints.length >= 2) ? saved[0].waypoints : null) || find(cf.rooms, from, cC, false) || [from, cC];
        const leg2 = figé(saved[1]) || find(df.rooms, cD, a.to, a.solid) || [cD, a.to];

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
        find, simplify, isOpenZone, roomCenter, doorsOf, doorOf, hasDoor, targetPoint,
        snapToEdge, findConnectorRoom, route,
    };
});
</script>
@endverbatim
