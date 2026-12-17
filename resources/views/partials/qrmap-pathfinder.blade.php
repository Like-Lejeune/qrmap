{{-- resources/views/partials/qrmap-pathfinder.blade.php : script intégré à la page (évite les 404 du dossier public) --}}
@verbatim
<script>
/*!
 * QRMap Pathfinder — moteur de navigation côté client
 * public/js/qrmap-pathfinder.js
 *
 * Portage FIDÈLE de app/Services/AStarPathfinder.php (version avec portes).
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

    const OPEN_KEYWORDS = [
        'couloir', 'hall', 'accueil', 'sortie', 'entrée', 'entree',
        'escalier', 'ascenseur', 'attente', 'circulation', 'palier',
        'allée', 'allee', 'galerie', 'lobby', 'lounge', 'foyer',
        'terrasse', 'passage', 'rampe', 'esplanade', 'parvis',
    ];
    const CONNECTOR_KEYWORDS = ['ascenseur', 'escalier', 'palier', 'élévateur', 'elevateur'];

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
    function find(rooms, from, to, solidEnd) {
        const G = GRID;
        const grid = new Uint8Array(G * G); // 0 = libre, 1 = mur

        let startX = phpRound(num(from.x) / 100 * G), startY = phpRound(num(from.y) / 100 * G);
        let endX   = phpRound(num(to.x)   / 100 * G), endY   = phpRound(num(to.y)   / 100 * G);
        startX = Math.max(0, Math.min(G - 1, startX)); startY = Math.max(0, Math.min(G - 1, startY));
        endX   = Math.max(0, Math.min(G - 1, endX));   endY   = Math.max(0, Math.min(G - 1, endY));

        (rooms || []).forEach(function (room) {
            if (isOpenZone(room.name)) return;
            const rx = phpRound(num(room.x) / 100 * G), ry = phpRound(num(room.y) / 100 * G);
            const rw = phpRound(num(room.w) / 100 * G), rh = phpRound(num(room.h) / 100 * G);
            if (pointInRect(startX, startY, rx, ry, rw, rh)) return;
            if (!solidEnd && pointInRect(endX, endY, rx, ry, rw, rh)) return;
            for (let cy = ry; cy < Math.min(ry + rh, G); cy++)
                for (let cx = rx; cx < Math.min(rx + rw, G); cx++)
                    if (cx >= 0 && cy >= 0) grid[cy * G + cx] = 1;
        });
        grid[startY * G + startX] = 0;
        grid[endY * G + endX] = 0;

        const open = new MinHeap();
        const closed = new Uint8Array(G * G);
        const cameFrom = new Int32Array(G * G).fill(-1);
        const gScore = new Float64Array(G * G).fill(Infinity);
        const h = (x, y) => Math.abs(x - endX) + Math.abs(y - endY);

        const sk = startY * G + startX;
        gScore[sk] = 0;
        open.push([h(startX, startY), startX, startY]);

        const dirs = [[0,1],[0,-1],[1,0],[-1,0],[1,1],[1,-1],[-1,1],[-1,-1]];
        let found = false, it = 0;
        const maxIt = G * G * 2;

        while (open.size && it++ < maxIt) {
            const cur = open.pop(), cx = cur[1], cy = cur[2], ck = cy * G + cx;
            if (cx === endX && cy === endY) { found = true; break; }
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

        if (!found) {
            return [
                { x: phpRound(num(from.x), 1), y: phpRound(num(from.y), 1) },
                { x: phpRound(num(to.x), 1),   y: phpRound(num(to.y), 1) },
            ];
        }

        const path = [];
        let cx = endX, cy = endY;
        while (!(cx === startX && cy === startY)) {
            path.push({ x: phpRound(cx / G * 100, 1), y: phpRound(cy / G * 100, 1) });
            const prev = cameFrom[cy * G + cx];
            if (prev < 0) { cx = startX; cy = startY; }
            else { cx = prev % G; cy = (prev - cx) / G; }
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
    function doorOf(room) {
        const d = room && room.door;
        if (!d || typeof d !== 'object') return null;
        const x = num(d.x), y = num(d.y);
        if (!isFinite(x) || !isFinite(y)) return null;
        return { x, y };
    }
    function hasDoor(room) { return doorOf(room) !== null; }
    function targetPoint(room) { return doorOf(room) || roomCenter(room); }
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
        function arrival(savedSeg) {
            const ep = validPoint(savedSeg && savedSeg.end_point);
            if (ep) return { to: ep, solid: true };
            if (destRoom && hasDoor(destRoom)) return { to: targetPoint(destRoom), solid: true };
            if (destRoom) return { to: roomCenter(destRoom), solid: false };
            return { to: { x: 50, y: 50 }, solid: false };
        }
        const figé = s => (s && Array.isArray(s.waypoints) && s.waypoints.length >= 2) ? s.waypoints : null;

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

        const leg1 = figé(saved[0]) || find(cf.rooms, from, cC, false) || [from, cC];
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
        find, simplify, isOpenZone, roomCenter, doorOf, hasDoor, targetPoint,
        snapToEdge, findConnectorRoom, route,
    };
});
</script>
@endverbatim