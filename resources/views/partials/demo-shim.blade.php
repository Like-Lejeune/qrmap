{{-- resources/views/partials/demo-shim.blade.php
     Mode démo de la page de scan : les appels /api/v1/... sont servis par le
     plan embarqué ($demoBundle), sans serveur ni base de données.
     Inclus par scan/show.blade.php uniquement quand $demoBundle existe. --}}
<script>
window.QRMAP_DEMO_BUNDLE = @json($demoBundle);
</script>
@verbatim
<script>
(function () {
    const B = window.QRMAP_DEMO_BUNDLE;
    const realFetch = window.fetch.bind(window);
    const json = (data, status) => Promise.resolve(new Response(JSON.stringify(data), {
        status: status || 200, headers: { 'Content-Type': 'application/json' }
    }));

    // Guide IA de démonstration : reconnaît la destination citée dans la question.
    const norm = s => (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    const STOP = new Set(['salle', 'service', 'etage', 'consultation', 'chambres', 'sortie', 'room', 'floor', 'rooms', 'department']);
    const EN = () => !!(window.QRI18N && window.QRI18N.lang === 'en');
    const pick = (o, k) => (EN() && o[k + '_en']) ? o[k + '_en'] : o[k];
    function demoGuide(opts) {
        let q = '';
        try {
            const msgs = JSON.parse(opts && opts.body || '{}').messages || [];
            const last = msgs.filter(m => m.role === 'user').pop();
            q = norm(last && last.content);
        } catch (e) {}
        const all = [];
        (B.destinations || []).forEach(g => (g.destinations || []).forEach(d => all.push(Object.assign({ floor_label: g.floor_label, floor_label_en: g.floor_label_en }, d))));

        let best = null, bestScore = 0;
        all.forEach(d => {
            const words = norm(d.label + ' ' + (d.label_en || '')).split(/[^a-z0-9]+/).filter(w => w.length >= 4 && !STOP.has(w));
            let score = 0;
            words.forEach(w => { if (q.includes(w) || q.includes(w.slice(0, -1))) score += w.length; });
            if (score > bestScore || (score === bestScore && score > 0 && best && !best.same_floor && d.same_floor)) {
                best = d; bestScore = score;
            }
        });

        if (!best) {
            const ex = all.slice(0, 5).map(d => pick(d, 'label')).join(', ');
            return {
                reply: EN()
                    ? "I'm the demo guide. I can take you to places like: " + ex + "… Just tell me where you want to go."
                    : "Je suis le guide de démonstration. Je peux vous conduire par exemple vers : " + ex +
                      "… Dites-moi simplement où vous voulez aller.",
                route: null
            };
        }
        if (EN()) {
            const whereEn = best.same_floor ? 'on this floor' : ('on the ' + (pick(best, 'floor_label') || 'other level'));
            return {
                reply: pick(best, 'label') + ' is ' + whereEn + '. Tap “Follow on the map” and I will guide you step by step.',
                route: { destination_id: best.id, label: best.label }
            };
        }
        const where = best.same_floor ? 'à cet étage' : ('au ' + (best.floor_label || 'autre niveau').toLowerCase());
        return {
            reply: 'Pour « ' + best.label + ' », c\'est ' + where + '. Appuyez sur « Suivre sur le plan » et je vous guide pas à pas.',
            route: { destination_id: best.id, label: best.label }
        };
    }

    window.fetch = function (input, opts) {
        const url = typeof input === 'string' ? input : (input && input.url) || '';
        if (/\/api\/v1\/scan\/[^/]+\/bundle/.test(url))       return json(B);
        if (/\/api\/v1\/scan\/[^/]+\/destinations/.test(url)) return json({ destinations: B.destinations || [] });
        if (/\/api\/v1\/scan\/[^/]+\/guide/.test(url))        return json(demoGuide(opts));
        if (/\/api\/v1\/navigate/.test(url))                   return json({ error: 'demo' }, 503); // calcul sur le téléphone
        if (/\/api\/v1\//.test(url))                           return json({});   // journaux, stats : ignorés en démo
        return realFetch(input, opts);
    };
})();
</script>
@endverbatim
