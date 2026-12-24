{{-- resources/views/partials/qrmap-outline.blade.php
     Contour d'un étage : [{x, y, cx?, cy?}, …]. Le côté qui part d'un coin est une courbe
     (Bézier quadratique) quand ce coin porte cx, cy. Utilisé par l'éditeur, l'éditeur de
     tracé et la page de scan. --}}
@verbatim
<script>
window.QRMapOutline = {
    valid(o) { return Array.isArray(o) && o.length >= 3 && o.every(p => p && isFinite(p.x) && isFinite(p.y)); },
    curved(p) { return p.cx != null && p.cy != null && isFinite(p.cx) && isFinite(p.cy); },
    /** Attribut « d » d'un <path> ; fx, fy convertissent les coordonnées. */
    path(o, fx, fy) {
        let d = `M ${fx(o[0].x)} ${fy(o[0].y)}`;
        o.forEach((p, i) => {
            const n = o[(i + 1) % o.length];
            d += this.curved(p) ? ` Q ${fx(p.cx)} ${fy(p.cy)} ${fx(n.x)} ${fy(n.y)}` : ` L ${fx(n.x)} ${fy(n.y)}`;
        });
        return d + ' Z';
    },
    /** Contour en segments droits : [[x, y], …]. */
    flatten(o, steps) {
        const out = [];
        o.forEach((p, i) => {
            out.push([+p.x, +p.y]);
            if (!this.curved(p)) return;
            const n = o[(i + 1) % o.length], k = steps || 12;
            for (let s = 1; s < k; s++) {
                const t = s / k, u = 1 - t;
                out.push([u * u * p.x + 2 * u * t * p.cx + t * t * n.x, u * u * p.y + 2 * u * t * p.cy + t * t * n.y]);
            }
        });
        return out;
    },
};
</script>
@endverbatim
