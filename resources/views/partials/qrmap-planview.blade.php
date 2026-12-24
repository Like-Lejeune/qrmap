{{-- resources/views/partials/qrmap-planview.blade.php : script intégré à la page (évite les 404 du dossier public) --}}
@verbatim
<script>
/*!
 * public/js/qrmap-planview.js — rendu du plan et caméra fluide pour QRMap
 *
 * - Proportions réelles : les coordonnées en % sont converties en mètres
 *   (largeur × profondeur du bâtiment), le plan n'est plus étiré.
 * - Un style par type de zone, déduit du nom : bâtiment, hall, couloir/allée,
 *   parking, espace vert, escalier/ascenseur, pièce.
 * - Caméra : « suivre » (zoom sur l'étape en cours), « vue d'ensemble »,
 *   ou libre dès que l'utilisateur manipule le plan.
 * - Gestes : glisser avec inertie, pincer, molette, double-tap ; transitions
 *   animées entre les étapes.
 * - Les textes, marqueurs et traits gardent la même taille à l'écran quel
 *   que soit le zoom (couche « overlay » recalculée à chaque image).
 *
 * La vue prend la taille de son conteneur ; setInsets(haut, bas) indique la place
 *   occupée par l'interface posée par-dessus (carte en plein écran).
 *
 * Utilisation :
 *   const view = QRMapPlanView.create(svgElement, {
 *       widthM: 40, depthM: 25,                 // dimensions du bâtiment
 *       onModeChange: mode => {},               // 'follow' | 'overview' | 'free'
 *   });
 *   view.show({ floorKey, rooms, path, at, type, from, first, last,
 *               destLabel, connectorLabel });   // coordonnées en %
 *   view.follow(); view.overview(); view.refresh();
 */
(function (global) {
    'use strict';
    const NS = 'http://www.w3.org/2000/svg';

    // ───────────── Styles (variables de la page : --bg, --accent, --muted…) ─────────────
    const CSS = `
.qpv-ground{fill:var(--qpv-ground,#10141b)}
.qpv-gdot{fill:var(--qpv-gdot,rgba(255,255,255,.06))}
.qpv-slab{fill:var(--qpv-slab,#181d27);stroke:var(--qpv-slab-s,#66738a);stroke-width:4;stroke-linejoin:round}
.qpv-bldg{fill:var(--qpv-bldg,#1f2633);stroke:var(--qpv-bldg-s,#4a5568);stroke-width:3}
.qpv-room{fill:var(--qpv-room,#1c222d);stroke:var(--qpv-room-s,#3a4250);stroke-width:1.6}
.qpv-hall{fill:var(--qpv-hall,#24314a);stroke:var(--qpv-hall-s,#5b8def);stroke-width:2.2}
.qpv-path{fill:var(--qpv-path,#232a36);stroke:none}
.qpv-conn{fill:var(--qpv-conn,#1c2c3e);stroke:var(--qpv-conn-s,#4f9fff);stroke-width:2}
.qpv-park{fill:url(#qpvPark);stroke:var(--qpv-park-s,#3a4250);stroke-width:1.4}
.qpv-green{fill:url(#qpvGreen);stroke:var(--qpv-green-s,#2f6b4a);stroke-width:1.4}
.qpv-park-bg{fill:var(--qpv-park-bg,#1a1f28)}.qpv-park-ln{stroke:var(--qpv-park-ln,#2a313d)}
.qpv-green-bg{fill:var(--qpv-green-bg,#15271f)}.qpv-green-dt{fill:var(--qpv-green-dt,#24503a)}
.qpv-block{fill:var(--qpv-block,#2a1d22);stroke:var(--qpv-block-s,#8a4a55);stroke-width:1.6;stroke-dasharray:5 4}
.qpv-shadow{fill:rgba(0,0,0,.45)}
.qpv-case{fill:none;stroke:var(--bg,#0d0f14);stroke-width:10;stroke-linecap:round;stroke-linejoin:round}
.qpv-todo{fill:none;stroke:var(--accent,#4fffb0);stroke-width:6;stroke-linecap:round;stroke-linejoin:round}
.qpv-done{fill:none;stroke:var(--muted,#8892a4);stroke-width:6;stroke-linecap:round;stroke-linejoin:round;opacity:.45}
.qpv-lbl{font-family:var(--head,sans-serif);font-weight:600;letter-spacing:.04em;fill:var(--qpv-lbl,#c3cad6);stroke:var(--bg,#0d0f14);stroke-width:3.5px;paint-order:stroke;pointer-events:none}
.qpv-lbl.green{fill:var(--qpv-lbl-green,#7fbf9a)}
.qpv-ico{color:var(--muted,#8892a4);opacity:.55}
.qpv-chev{fill:none;stroke:var(--bg,#0d0f14);stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
.qpv-door{fill:var(--accent,#4fffb0);stroke:var(--bg,#0d0f14);stroke-width:2}
.qpv-pill{fill:var(--accent,#4fffb0)}.qpv-pill-t{fill:var(--bg,#0d0f14);font:800 13px var(--body,sans-serif)}
.qpv-me{fill:var(--accent2,#4f9fff)}.qpv-me-t{fill:#fff;font:700 13px var(--body,sans-serif)}
.qpv-hud{fill:var(--bg2,#13161e);opacity:.88}.qpv-hud-t{fill:var(--text,#f0f2f5);font:600 11px var(--body,sans-serif)}
.qpv-hud-l{stroke:var(--text,#f0f2f5);stroke-width:2}
@keyframes qpvPulse{0%{opacity:.5;r:10}100%{opacity:0;r:26}}
.qpv-pulse{animation:qpvPulse 1.6s ease-out infinite}
:root[data-theme="light"]{--qpv-ground:#eef2f7;--qpv-gdot:rgba(15,23,42,.08);--qpv-block:#fdeaea;--qpv-block-s:#e08a8a;--qpv-slab:#e9eef5;--qpv-slab-s:#7b8aa0;--qpv-bldg:#ffffff;--qpv-bldg-s:#94a3b8;--qpv-room:#f8fafc;--qpv-room-s:#cbd5e1;
 --qpv-hall:#e6efff;--qpv-hall-s:#2563eb;--qpv-path:#e2e8f0;--qpv-conn:#e0ecff;--qpv-conn-s:#2563eb;--qpv-park-bg:#e5e7eb;--qpv-park-ln:#d1d5db;--qpv-park-s:#9ca3af;
 --qpv-green-bg:#dcfce7;--qpv-green-dt:#86efac;--qpv-green-s:#4ade80;--qpv-lbl:#334155;--qpv-lbl-green:#15803d}
:root[data-theme="light"] .qpv-shadow{fill:rgba(15,23,42,.12)}
:root[data-theme="light"] .qpv-lbl{stroke:#fff}`;
    function injectCss() {
        if (document.getElementById('qpv-css')) return;
        const s = document.createElement('style'); s.id = 'qpv-css'; s.textContent = CSS;
        document.head.appendChild(s);
    }

    // ───────────── Type de zone, déduit du nom ─────────────
    function kindOf(r) {
        const k = kindFromName(r);
        // Le type choisi dans l'éditeur l'emporte ; le nom ne sert plus qu'à nuancer le dessin
        switch (r.zone) {
            case 'conn': return 'conn';
            case 'block': return 'block';
            case 'circ': return k === 'hall' ? 'hall' : 'path';
            case 'pass': return k === 'park' ? 'park' : 'green';
            case 'room': return k === 'bldg' ? 'bldg' : 'room';
            default: return k;
        }
    }
    function kindFromName(r) {
        const n = (r.name || '').toLowerCase();
        if (/park|stationnement|garage/.test(n)) return 'park';
        if (/verte?\b|jardin|pelouse|gazon|espace vert|\bparc\b|garden|lawn|green area/.test(n)) return 'green';
        if (/escalier|ascenseur|lift|elevator|stair|palier|landing|rampe|\bramp\b/.test(n)) return 'conn';
        if (/couloir|all[ée]e|fussweg|chemin|passage|circulation|galerie|\bcour\b|corridor|walkway|aisle|footpath|gallery|courtyard/.test(n)) return 'path';
        if (/hall|accueil|entr[ée]e|eingang|lobby|attente|r[ée]ception|entrance|waiting|atrium|concourse/.test(n)) return 'hall';
        if (/b[âa]timent|building|immeuble|\bbloc\b|pavillon|\bblock\b/.test(n)) return 'bldg';
        return 'room';
    }
    const ORDER = ['green', 'park', 'block', 'path', 'bldg', 'room', 'hall', 'conn'];
    const esc = s => String(s).replace(/[<>&'"]/g, c => ({ '<': '&lt;', '>': '&gt;', '&': '&amp;', "'": '&apos;', '"': '&quot;' }[c]));
    const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
    const ease = t => t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;

    function create(svg, opts) {
        injectCss();
        opts = opts || {};
        let BW = +opts.widthM || 40, BD = +opts.depthM || 25;
        const onMode = opts.onModeChange || function () {};
        const M = p => ({ x: (+p.x) / 100 * BW, y: (+p.y) / 100 * BD });        // % → mètres

        // Taille réelle de la zone d'affichage (en pixels) + marges occupées par l'interface
        let W = 600, H = 380, insT = 0, insB = 0;
        const CY = () => insT + (H - insT - insB) / 2;                          // centre vertical de la zone visible
        const VH = () => Math.max(80, H - insT - insB);                         // hauteur visible
        svg.setAttribute('viewBox', `0 0 ${W} ${H}`);
        svg.innerHTML = `<defs>
 <pattern id="qpvPark" width="1" height="1" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><rect class="qpv-park-bg" width="1" height="1"/><line class="qpv-park-ln" x1="0" y1="0" x2="0" y2="1" stroke-width=".32"/></pattern>
 <pattern id="qpvGreen" width="1.4" height="1.4" patternUnits="userSpaceOnUse"><rect class="qpv-green-bg" width="1.4" height="1.4"/><circle class="qpv-green-dt" cx=".4" cy=".4" r=".16"/><circle class="qpv-green-dt" cx="1.1" cy="1" r=".16"/></pattern>
 <pattern id="qpvDots" width="2" height="2" patternUnits="userSpaceOnUse"><circle class="qpv-gdot" cx="1" cy="1" r=".09"/></pattern>
</defs>
<rect class="qpv-ground" width="4000" height="4000"/>
<g class="qpv-world"><rect fill="url(#qpvDots)" x="-200" y="-200" width="600" height="600"/><g class="qpv-floor"></g><g class="qpv-route"></g></g>
<g class="qpv-ovl"></g>`;
        const world = svg.querySelector('.qpv-world');
        const floorG = svg.querySelector('.qpv-floor');
        const routeG = svg.querySelector('.qpv-route');
        const ovl = svg.querySelector('.qpv-ovl');

        let cam = { cx: BW / 2, cy: BD / 2, z: 10 };
        let mode = 'follow';
        let cur = null;            // dernière scène reçue
        let floorKey = null, rooms = [], outline = null, bounds = { x0: 0, y0: 0, x1: BW, y1: BD };
        let anim = null, inertia = null, raf = 0;

        // ───────────── Géométrie de la caméra ─────────────
        function fitZ(x0, y0, x1, y1, pad) {
            pad = pad == null ? 22 : pad;
            return Math.min((W - 2 * pad) / Math.max(.5, x1 - x0), (VH() - 2 * pad) / Math.max(.5, y1 - y0));
        }
        const zFit = () => fitZ(bounds.x0, bounds.y0, bounds.x1, bounds.y1);
        const zMin = () => zFit() * .75, zMax = () => Math.max(zFit() * 10, 60);
        function clampCam(c) {
            c.z = clamp(c.z, zMin(), zMax());
            const mx = W / 2 / c.z, my = VH() / 2 / c.z;                          // demi-vue en mètres
            const bw = bounds.x1 - bounds.x0, bh = bounds.y1 - bounds.y0;
            // on peut déplacer tant qu'un morceau du plan reste visible
            c.cx = clamp(c.cx, bounds.x0 - mx + Math.min(bw, mx) * .5, bounds.x1 + mx - Math.min(bw, mx) * .5);
            c.cy = clamp(c.cy, bounds.y0 - my + Math.min(bh, my) * .5, bounds.y1 + my - Math.min(bh, my) * .5);
            return c;
        }
        const S = p => ({ x: (p.x - cam.cx) * cam.z + W / 2, y: (p.y - cam.cy) * cam.z + CY() });   // mètres → écran
        function screenToWorld(sx, sy) { return { x: (sx - W / 2) / cam.z + cam.cx, y: (sy - CY()) / cam.z + cam.cy }; }
        function clientToSvg(e) {
            const r = svg.getBoundingClientRect();
            return { x: (e.clientX - r.left) * W / r.width, y: (e.clientY - r.top) * H / r.height };
        }

        function overviewCam() {
            return { cx: (bounds.x0 + bounds.x1) / 2, cy: (bounds.y0 + bounds.y1) / 2, z: zFit() };
        }
        function followCam() {
            if (!cur || !cur.at) return overviewCam();
            const a = M(cur.at), f = cur.from ? M(cur.from) : a;
            let x0 = Math.min(a.x, f.x), x1 = Math.max(a.x, f.x), y0 = Math.min(a.y, f.y), y1 = Math.max(a.y, f.y);
            // largeur visible minimale : ~40 % du site (entre 16 et 40 m), pour garder des repères autour
            const minSpan = clamp(.4 * Math.max(bounds.x1 - bounds.x0, bounds.y1 - bounds.y0), 16, 40);
            if (x1 - x0 < minSpan) { const c = (x0 + x1) / 2; x0 = c - minSpan / 2; x1 = c + minSpan / 2; }
            if (y1 - y0 < minSpan * VH() / W) { const c = (y0 + y1) / 2; y0 = c - minSpan * VH() / W / 2; y1 = c + minSpan * VH() / W / 2; }
            const z = Math.min(fitZ(x0, y0, x1, y1, 46), zFit() * 5);
            // ligne droite : tout le segment est visible ; virage / arrivée : centré sur le repère
            const w = cur.type === 'straight' ? 0 : .6;
            return { cx: a.x * w + (x0 + x1) / 2 * (1 - w), cy: a.y * w + (y0 + y1) / 2 * (1 - w), z: Math.max(z, zFit()) };
        }

        // ───────────── Boucle d'affichage ─────────────
        function apply() {
            world.setAttribute('transform', `matrix(${cam.z} 0 0 ${cam.z} ${W / 2 - cam.cx * cam.z} ${CY() - cam.cy * cam.z})`);
            drawOverlay();
        }
        function tick(t) {
            raf = 0;
            let more = false;
            if (anim) {
                const k = clamp((t - anim.t0) / anim.ms, 0, 1), e = ease(k);
                cam.cx = anim.a.cx + (anim.b.cx - anim.a.cx) * e;
                cam.cy = anim.a.cy + (anim.b.cy - anim.a.cy) * e;
                cam.z = Math.exp(Math.log(anim.a.z) + (Math.log(anim.b.z) - Math.log(anim.a.z)) * e);
                if (k < 1) more = true; else anim = null;
            } else if (inertia) {
                cam.cx -= inertia.vx / cam.z; cam.cy -= inertia.vy / cam.z;
                inertia.vx *= .92; inertia.vy *= .92;
                clampCam(cam);
                if (Math.hypot(inertia.vx, inertia.vy) > .3) more = true; else inertia = null;
            }
            apply();
            if (more) raf = requestAnimationFrame(tick);
        }
        const kick = () => { if (!raf) raf = requestAnimationFrame(tick); };
        function animateTo(target, ms) {
            inertia = null;
            target = clampCam(Object.assign({}, target));
            if (ms === 0) { anim = null; cam = target; apply(); return; }
            anim = { a: Object.assign({}, cam), b: target, t0: performance.now(), ms: ms || 480 };
            kick();
        }
        function setMode(m) { if (m !== mode) { mode = m; onMode(m); } }

        // ───────────── Plan de l'étage (couche « monde », en mètres) ─────────────
        function buildFloor() {
            const list = [...rooms].sort((a, b) => ORDER.indexOf(kindOf(a)) - ORDER.indexOf(kindOf(b)));
            let h = '';
            let x0 = Infinity, y0 = Infinity, x1 = -Infinity, y1 = -Infinity;
            list.forEach(r => {
                const k = kindOf(r), x = r.x / 100 * BW, y = r.y / 100 * BD, w = r.w / 100 * BW, hh = r.h / 100 * BD;
                x0 = Math.min(x0, x); y0 = Math.min(y0, y); x1 = Math.max(x1, x + w); y1 = Math.max(y1, y + hh);
                const raised = k === 'bldg' || k === 'room' || k === 'hall' || k === 'conn';
                const rx = k === 'path' ? Math.min(w, hh) * .18 : .25;
                const shape = (cls, dx, dy) => {
                    if (r.shape === 'circle') return `<ellipse class="${cls}" cx="${x + w / 2 + dx}" cy="${y + hh / 2 + dy}" rx="${w / 2}" ry="${hh / 2}" vector-effect="non-scaling-stroke"/>`;
                    if (r.shape === 'poly' && Array.isArray(r.points) && r.points.length >= 3)
                        return `<polygon class="${cls}" points="${r.points.map(p => `${p[0] / 100 * BW + dx},${p[1] / 100 * BD + dy}`).join(' ')}" vector-effect="non-scaling-stroke"/>`;
                    return `<rect class="${cls}" x="${x + dx}" y="${y + dy}" width="${w}" height="${hh}" rx="${rx}" vector-effect="non-scaling-stroke"/>`;
                };
                if (raised) h += shape('qpv-shadow', .12, .28);                   // ombre portée (relief)
                h += shape('qpv-' + k, 0, 0);
            });
            // Contour libre du bâtiment, sous les pièces
            const OL = global.QRMapOutline;
            if (OL && OL.valid(outline)) {
                const fx = v => v / 100 * BW, fy = v => v / 100 * BD;
                OL.flatten(outline).forEach(([px, py]) => { x0 = Math.min(x0, fx(px)); x1 = Math.max(x1, fx(px)); y0 = Math.min(y0, fy(py)); y1 = Math.max(y1, fy(py)); });
                h = `<path class="qpv-slab" d="${OL.path(outline, fx, fy)}" vector-effect="non-scaling-stroke"/>` + h;
            }
            floorG.innerHTML = h;
            if (!isFinite(x0)) { x0 = 0; y0 = 0; x1 = BW; y1 = BD; }
            bounds = { x0, y0, x1, y1 };
        }

        // ───────────── Tracé (couche « monde ») ─────────────
        let routePts = [], splitIdx = 0;
        function buildRoute() {
            const pts = (cur && cur.path || []).map(M);
            routePts = pts;
            if (pts.length < 2) { routeG.innerHTML = ''; return; }
            splitIdx = 0;
            const ref = cur.type === 'arrive' ? null : (cur.type === 'straight' && cur.from ? cur.from : cur.at);
            if (ref) { const a = M(ref); let bd = Infinity; pts.forEach((p, i) => { const d = Math.hypot(p.x - a.x, p.y - a.y); if (d < bd) { bd = d; splitIdx = i; } }); }
            const d = list => 'M ' + list.map(p => `${p.x} ${p.y}`).join(' L ');
            const done = pts.slice(0, splitIdx + 1), todo = pts.slice(splitIdx);
            routeG.innerHTML = `<path class="qpv-case" d="${d(pts)}" vector-effect="non-scaling-stroke"/>`
                + (done.length >= 2 ? `<path class="qpv-done" d="${d(done)}" vector-effect="non-scaling-stroke"/>` : '')
                + (todo.length >= 2 ? `<path class="qpv-todo" d="${d(todo)}" vector-effect="non-scaling-stroke"/>` : '');
        }

        // ───────────── Couche écran : noms, repères, boussole, échelle ─────────────
        const ICONS = {
            left: '<path d="M6 8 V-2 a4 4 0 0 0-4-4 H-8 M-4 -11 l-5 5 5 5"/>',
            right: '<path d="M-6 8 V-2 a4 4 0 0 1 4-4 H8 M4 -11 l5 5 -5 5"/>',
            straight: '<path d="M0 9 V-9 M-6 -3 l6 -6 6 6"/>',
            connector: '<path d="M-5 -2 l5 -6 5 6 M-5 2 l5 6 5 -6"/>',
        };
        function drawOverlay() {
            let h = '';
            const vis = p => p.x > -40 && p.x < W + 40 && p.y > -40 && p.y < H + 40;
            const destRoom = cur && cur.destRoomId;

            // noms des zones (taille constante, masqués si la zone est trop petite à l'écran)
            const fs = cam.z > zFit() * 2.2 ? 13 : 11;
            const placed = [];
            const free = (x, y, w, hh) => { if (placed.some(b => x - w / 2 < b.x + b.w / 2 && x + w / 2 > b.x - b.w / 2 && y - hh / 2 < b.y + b.h / 2 && y + hh / 2 > b.y - b.h / 2)) return false; placed.push({ x, y, w, h: hh }); return true; };
            // les grandes zones d'abord : elles gardent leur nom en priorité
            [...rooms].sort((a, b) => b.w * b.h - a.w * a.h).forEach(r => {
                if (!r.name || r.id === destRoom) return;
                const k = kindOf(r);
                const c = S({ x: (r.x + r.w / 2) / 100 * BW, y: (r.y + r.h / 2) / 100 * BD });
                const sw = r.w / 100 * BW * cam.z, sh = r.h / 100 * BD * cam.z;
                if (!vis(c) || sh < fs + 4) return;
                // Nom affiché dans la langue du visiteur (le nom français reste la référence du moteur)
                const nm = (global.QRI18N && global.QRI18N.lang === 'en' && r.name_en) ? r.name_en : r.name;
                let label = nm.length > 26 ? nm.slice(0, 24) + '…' : nm;
                const tw = label.length * fs * .62;
                if (tw > sw + 8) { if (sw < 40) return; label = label.slice(0, Math.max(3, Math.floor((sw - 6) / (fs * .62)) - 1)) + '…'; }
                let ty = c.y;
                if (k === 'park' && sh > 54 && sw > 34) { h += `<g transform="translate(${c.x} ${c.y - 10})"><rect x="-12" y="-12" width="24" height="24" rx="6" fill="#2f6fde"/><text y="5.5" text-anchor="middle" font-size="16" font-weight="800" fill="#fff" font-family="sans-serif">P</text></g>`; ty = c.y + 18; }
                else if (k === 'room' && typeof global.roomKind === 'function' && sw > 70 && sh > 54) {
                    const t = global.roomKind(r);
                    if (t && t.icon) { h += `<svg class="qpv-ico" x="${c.x - 10}" y="${c.y - 24}" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">${t.icon}</svg>`; ty = c.y + 10; }
                }
                if (!free(c.x, ty, label.length * fs * .62 + 6, fs + 4)) return;
                h += `<text class="qpv-lbl${k === 'green' ? ' green' : ''}" x="${c.x}" y="${ty}" font-size="${fs}" text-anchor="middle" dominant-baseline="middle">${esc(label.toUpperCase())}</text>`;
            });

            // portes
            rooms.forEach(r => {
                const ds = (Array.isArray(r.doors) ? r.doors : []).concat(r.door ? [r.door] : []);
                const seen = [];
                ds.forEach(d => {
                    if (!d || d.x == null || seen.some(o => Math.abs(o.x - d.x) < .05 && Math.abs(o.y - d.y) < .05)) return;
                    seen.push(d);
                    const p = S(M(d)); if (vis(p)) h += `<circle class="qpv-door" cx="${p.x}" cy="${p.y}" r="4"/>`;
                });
            });

            // chevrons de direction sur la partie restante du tracé
            const todo = routePts.slice(splitIdx);
            for (let i = 0; i < todo.length - 1; i++) {
                const a = S(todo[i]), b = S(todo[i + 1]), L = Math.hypot(b.x - a.x, b.y - a.y);
                if (L < 30) continue;
                const ang = Math.atan2(b.y - a.y, b.x - a.x) * 180 / Math.PI;
                for (let t = 22; t < L - 12; t += 38) {
                    const px = a.x + (b.x - a.x) * t / L, py = a.y + (b.y - a.y) * t / L;
                    if (vis({ x: px, y: py })) h += `<path class="qpv-chev" d="M -3 -4 L 2 0 L -3 4" transform="translate(${px.toFixed(1)} ${py.toFixed(1)}) rotate(${ang.toFixed(1)})"/>`;
                }
            }

            if (cur && routePts.length) {
                // départ : « Vous êtes ici » (premier segment uniquement)
                if (cur.first) {
                    const s = S(routePts[0]);
                    if (vis(s)) {
                        h += `<circle class="qpv-me qpv-pulse" cx="${s.x}" cy="${s.y}" r="10"/><circle class="qpv-me" cx="${s.x}" cy="${s.y}" r="8" stroke="#fff" stroke-width="3"/>`;
                        const px = clamp(s.x, 66, W - 66), py = s.y + 28 > H - insB - 20 ? s.y - 28 : s.y + 28;
                        h += `<g transform="translate(${px} ${py})"><rect class="qpv-me" x="-58" y="-13" width="116" height="26" rx="13"/><text class="qpv-me-t" y="4.5" text-anchor="middle">${global.QRI18N ? global.QRI18N.t('here_marker') : 'Vous êtes ici'}</text></g>`;
                    }
                }
                // arrivée : épingle + nom (dernier segment)
                if (cur.last) {
                    const e = S(routePts[routePts.length - 1]);
                    if (vis(e)) {
                        h += `<g transform="translate(${e.x} ${e.y})"><path d="M0 0 C -10 -14 -14 -20 -14 -27 a14 14 0 0 1 28 0 c0 7 -4 13 -14 27z" class="qpv-pill" stroke="var(--bg,#0d0f14)" stroke-width="2"/><circle cy="-27" r="5" fill="var(--bg,#0d0f14)"/></g>`;
                        if (cur.destLabel) {
                            const t = cur.destLabel.length > 24 ? cur.destLabel.slice(0, 22) + '…' : cur.destLabel;
                            const tw = t.length * 7.4 + 26;
                            // au-dessus de l'épingle ; s'il n'y a pas la place, sur le côté
                            let px = clamp(e.x, tw / 2 + 6, W - tw / 2 - 6), py = e.y - 56;
                            if (py < insT + 16) { py = e.y - 27; px = e.x + 20 + tw / 2 > W - 6 ? e.x - 20 - tw / 2 : e.x + 20 + tw / 2; }
                            h += `<g transform="translate(${px} ${py})"><rect class="qpv-pill" x="${-tw / 2}" y="-13" width="${tw}" height="26" rx="13"/><text class="qpv-pill-t" y="4.5" text-anchor="middle">${esc(t)}</text></g>`;
                        }
                    }
                }
                // repère de l'étape en cours
                if (cur.at && cur.type !== 'arrive') {
                    const a = S(M(cur.at));
                    if (vis(a)) {
                        h += `<circle class="qpv-pill qpv-pulse" cx="${a.x}" cy="${a.y}" r="10"/>`;
                        const e = cur.last ? S(routePts[routePts.length - 1]) : null;
                        const nearPin = e && Math.hypot(e.x - a.x, e.y - a.y) < 90;
                        const ic = ICONS[cur.type] || ICONS.straight, up = nearPin || a.y - 44 < insT + 6;
                        h += `<g transform="translate(${a.x} ${up ? a.y + 40 : a.y - 40})"><rect class="qpv-pill" x="-18" y="-18" width="36" height="36" rx="11" stroke="var(--bg,#0d0f14)" stroke-width="2"/><g fill="none" stroke="var(--bg,#0d0f14)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">${ic}</g></g>`;
                        h += `<circle class="qpv-pill" cx="${a.x}" cy="${a.y}" r="7" stroke="var(--bg,#0d0f14)" stroke-width="2.5"/>`;
                    }
                }
            }

            // échelle (longueur « ronde » entre 50 et 120 px) + boussole
            const nice = [1, 2, 5, 10, 20, 50, 100, 200];
            let m = nice[0]; for (const n of nice) { if (n * cam.z <= 120) m = n; }
            const L = m * cam.z;
            h += `<g transform="translate(14 ${H - insB - 18})"><rect class="qpv-hud" x="-6" y="-15" width="${L + 44}" height="26" rx="8"/><path class="qpv-hud-l" d="M0 -4 V4 M0 0 H${L} M${L} -4 V4"/><text class="qpv-hud-t" x="${L + 7}" y="4">${m} m</text></g>`;
            h += `<g transform="translate(${W - 26} ${H - insB - 26})"><circle class="qpv-hud" r="16"/><path d="M0 -11 L4.5 2 L0 -.5 L-4.5 2Z" fill="var(--accent,#4fffb0)"/><text class="qpv-hud-t" y="12" text-anchor="middle" font-size="8">N</text></g>`;
            ovl.innerHTML = h;
        }

        // ───────────── Taille : la vue s'adapte à son conteneur (plein écran possible) ─────────────
        function resize() {
            const r = svg.getBoundingClientRect();
            if (r.width < 10 || r.height < 10) return;
            const keep = { cx: cam.cx, cy: cam.cy };
            W = Math.round(r.width); H = Math.round(r.height);
            svg.setAttribute('viewBox', `0 0 ${W} ${H}`);
            cam.cx = keep.cx; cam.cy = keep.cy;
            if (cur) { if (mode === 'follow') { anim = null; cam = clampCam(followCam()); } else if (mode === 'overview') { anim = null; cam = clampCam(overviewCam()); } }
            apply();
        }
        if (global.ResizeObserver) new ResizeObserver(resize).observe(svg); else global.addEventListener('resize', resize);

        // ───────────── Gestes : glisser (inertie), pincer, molette, double-tap ─────────────
        const ptrs = new Map();
        let pinch = null, last = null, moved = 0, lastTap = 0, samples = [];
        svg.style.touchAction = 'none';
        svg.addEventListener('pointerdown', e => {
            svg.setPointerCapture(e.pointerId);
            ptrs.set(e.pointerId, clientToSvg(e));
            anim = null; inertia = null;
            if (ptrs.size === 2) {
                const [a, b] = [...ptrs.values()];
                pinch = { d: Math.hypot(a.x - b.x, a.y - b.y), z: cam.z, mid: screenToWorld((a.x + b.x) / 2, (a.y + b.y) / 2) };
            } else { last = clientToSvg(e); moved = 0; samples = [{ t: performance.now(), x: last.x, y: last.y }]; }
        });
        svg.addEventListener('pointermove', e => {
            if (!ptrs.has(e.pointerId)) return;
            const p = clientToSvg(e); ptrs.set(e.pointerId, p);
            if (ptrs.size >= 2 && pinch) {
                const [a, b] = [...ptrs.values()];
                const d = Math.hypot(a.x - b.x, a.y - b.y), mx = (a.x + b.x) / 2, my = (a.y + b.y) / 2;
                cam.z = clamp(pinch.z * d / pinch.d, zMin(), zMax());
                // le point du plan sous les doigts reste sous les doigts
                cam.cx = pinch.mid.x - (mx - W / 2) / cam.z; cam.cy = pinch.mid.y - (my - CY()) / cam.z;
                clampCam(cam); setMode('free'); apply();
            } else if (last) {
                const dx = p.x - last.x, dy = p.y - last.y; last = p; moved += Math.abs(dx) + Math.abs(dy);
                if (moved > 4) {
                    cam.cx -= dx / cam.z; cam.cy -= dy / cam.z; clampCam(cam); setMode('free'); apply();
                    const t = performance.now(); samples.push({ t, x: p.x, y: p.y }); while (samples.length > 2 && t - samples[0].t > 90) samples.shift();
                }
            }
        });
        function endPtr(e) {
            if (!ptrs.has(e.pointerId)) return;
            ptrs.delete(e.pointerId);
            if (ptrs.size < 2) pinch = null;
            if (ptrs.size === 1) { last = [...ptrs.values()][0]; samples = []; return; }
            if (ptrs.size) return;
            if (moved > 4 && samples.length >= 2) {                           // lancer avec inertie
                const a = samples[0], b = samples[samples.length - 1], dt = Math.max(16, b.t - a.t);
                const vx = (b.x - a.x) / dt * 16, vy = (b.y - a.y) / dt * 16;
                if (Math.hypot(vx, vy) > 1.5) { inertia = { vx, vy }; kick(); }
            } else if (moved <= 4) {                                          // tap / double-tap
                const now = performance.now(), p = clientToSvg(e);
                if (now - lastTap < 300) {
                    lastTap = 0; setMode('free');
                    if (cam.z > zFit() * 5) animateTo(overviewCam(), 380);
                    else { const w = screenToWorld(p.x, p.y), z = cam.z * 2; animateTo({ z, cx: w.x - (p.x - W / 2) / z, cy: w.y - (p.y - CY()) / z }, 320); }
                } else lastTap = now;
            }
            last = null;
        }
        svg.addEventListener('pointerup', endPtr);
        svg.addEventListener('pointercancel', endPtr);
        svg.addEventListener('wheel', e => {
            e.preventDefault(); anim = null; inertia = null;
            const p = clientToSvg(e), w = screenToWorld(p.x, p.y);
            cam.z = clamp(cam.z * Math.exp(-e.deltaY * .0015), zMin(), zMax());
            cam.cx = w.x - (p.x - W / 2) / cam.z; cam.cy = w.y - (p.y - CY()) / cam.z;
            clampCam(cam); setMode('free'); apply();
        }, { passive: false });

        // ───────────── API ─────────────
        return {
            /** Affiche une étape. scene : { floorKey, rooms, outline, path, at, from, type, first, last, destLabel, destRoomId } (coordonnées en %) */
            show(scene) {
                const r = svg.getBoundingClientRect();
                if (r.width > 10 && r.height > 10) { W = Math.round(r.width); H = Math.round(r.height); svg.setAttribute('viewBox', `0 0 ${W} ${H}`); }
                const newFloor = scene.floorKey !== floorKey;
                cur = scene;
                if (newFloor) { floorKey = scene.floorKey; rooms = scene.rooms || []; outline = scene.outline || null; buildFloor(); }
                buildRoute();
                if (newFloor) {
                    // nouvel étage : on part de la vue d'ensemble puis on glisse vers l'étape
                    cam = overviewCam(); apply();
                    if (mode === 'free') setMode('follow');
                    if (mode === 'follow') setTimeout(() => animateTo(followCam(), 650), 250);
                } else if (mode === 'follow') animateTo(followCam(), 480);
                else if (mode === 'overview') animateTo(overviewCam(), 380);
                else apply();
            },
            follow() { setMode('follow'); animateTo(followCam(), 450); },
            overview() { setMode('overview'); animateTo(overviewCam(), 450); },
            get mode() { return mode; },
            refresh() { if (cur) { buildFloor(); buildRoute(); } apply(); },     // après un changement de thème
            /** Hauteur (px) cachée par l'interface en haut et en bas : la caméra centre l'itinéraire dans la partie visible */
            setInsets(top, bottom, silent) {
                const t = Math.max(0, top || 0), b = Math.max(0, bottom || 0);
                if (t === insT && b === insB) return;
                insT = t; insB = b;
                if (!cur || silent) return;
                if (mode === 'follow') animateTo(followCam(), 300); else if (mode === 'overview') animateTo(overviewCam(), 300); else apply();
            },
            resize,
            setSize(widthM, depthM) { BW = +widthM || BW; BD = +depthM || BD; floorKey = null; },
        };
    }

    global.QRMapPlanView = { create, kindOf };
})(window);
</script>
@endverbatim