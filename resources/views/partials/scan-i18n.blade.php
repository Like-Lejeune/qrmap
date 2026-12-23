{{-- resources/views/partials/scan-i18n.blade.php
     Langue de l'application visiteur (page de scan) : français ou anglais.

     Choix de la langue, dans l'ordre :
       1. ?lang=fr|en dans l'adresse (ex. la démo anglaise), sans le mémoriser ;
       2. le choix du visiteur (bouton FR/EN), mémorisé dans le téléphone ;
       3. la langue du téléphone (première langue réglée qui est fr ou en) ;
       4. sinon l'anglais (visiteur international).

     API (window.QRI18N) :
       QRI18N.lang                 'fr' | 'en'
       QRI18N.t('cle', {n: 3})     texte traduit, avec remplacement de {n}
       QRI18N.pick(obj, 'label')   obj.label_en en anglais s'il est rempli, sinon obj.label
       QRI18N.setLang('en')        change de langue et prévient la page (évènement « qrmap:lang »)
       QRI18N.apply(racine)        traduit les éléments marqués data-i18n, data-i18n-ph, data-i18n-aria
       QRI18N.speech()             'fr-FR' | 'en-US' pour la voix et la reconnaissance vocale

     Pour ajouter un texte : une clé dans FR et la même dans EN. --}}
<script>
(function () {
    const FR = {
        theme: 'Thème', language: 'Langue', switch_to: 'English',
        here: 'Vous êtes à :', where_to: 'Où voulez-vous aller ?', search_ph: 'Rechercher un service…',
        loading: 'Chargement des destinations…', load_error: 'Impossible de charger les destinations.',
        no_match: 'Aucune destination ne correspond.', this_floor: 'Cet étage',
        quit: 'Quitter', to: 'Vers', voice: 'Guidage vocal', mic: 'Commandes vocales',
        overview: "Vue d'ensemble", follow: 'Suivre', follow_step: "Suivre l'étape",
        all_steps: 'Toutes les étapes', prev: 'Précédent', next: 'Étape suivante', finish: 'Terminer',
        level: 'Niveau :', step_of: 'Étape {i} / {n}',
        straight: 'Continuez tout droit', about_m: 'Sur environ {m} mètres',
        left: 'Prenez à gauche', right: 'Prenez à droite', at_next: 'Au prochain croisement',
        take_stairs: "Prenez l'escalier", take_elevator: "Prenez l'ascenseur",
        up_to: "Jusqu'au {f}", level_n: 'niveau {n}', change_floor: "Changez d'étage", connector: 'ascenseur / escalier',
        arrived: 'Vous êtes arrivé', in_front: '{d} est juste devant vous',
        arrived_voice: 'Vous êtes arrivé à destination.', arrived_toast: 'Arrivé à destination 🎉',
        route_error: "Erreur de calcul d'itinéraire", plan_unavailable: 'Plan indisponible (script du plan non chargé)',
        voice_on: 'Guidage vocal activé', voice_off: 'Guidage vocal coupé',
        mic_denied: 'Accès au micro refusé', mic_unavailable: 'Micro indisponible',
        mic_unsupported: 'Commandes vocales non supportées sur ce navigateur',
        mic_hint: 'Dites : « suivant », « précédent », « répète », « stop »', mic_off: 'Micro coupé',
        here_marker: 'Vous êtes ici',
        cat_medical: 'Médical', cat_exit: 'Sortie', cat_service: 'Services', cat_admin: 'Admin', cat_shop: 'Boutiques',
        // Guide IA
        ai_fab: 'Demander au guide', ai_title: 'Guide QRMap', ai_sub: "Posez votre question, à l'écrit ou à la voix",
        ai_close: 'Fermer', ai_hello: "Bonjour ! Dites-moi où vous voulez aller, ou ce dont vous avez besoin. Je vous guide depuis votre position.",
        ai_s1: 'Où sont les toilettes ?', ai_s2: "Je cherche l'accueil", ai_s3: 'Où est la sortie ?',
        ai_ph: 'Ex. : je dois aller en cardiologie', ai_speak: 'Parler', ai_send: 'Envoyer',
        ai_not_understood: "Désolé, je n'ai pas compris. Pouvez-vous reformuler ?",
        ai_follow: 'Suivre sur le plan →', ai_offline: 'Connexion impossible. Vous pouvez choisir votre destination dans la liste.',
    };
    const EN = {
        theme: 'Theme', language: 'Language', switch_to: 'Français',
        here: 'You are at:', where_to: 'Where do you want to go?', search_ph: 'Search for a place…',
        loading: 'Loading destinations…', load_error: 'Could not load the destinations.',
        no_match: 'No destination matches.', this_floor: 'This floor',
        quit: 'Exit', to: 'To', voice: 'Voice guidance', mic: 'Voice commands',
        overview: 'Overview', follow: 'Follow', follow_step: 'Follow current step',
        all_steps: 'All steps', prev: 'Previous', next: 'Next step', finish: 'Finish',
        level: 'Level:', step_of: 'Step {i} / {n}',
        straight: 'Continue straight ahead', about_m: 'For about {m} metres',
        left: 'Turn left', right: 'Turn right', at_next: 'At the next junction',
        take_stairs: 'Take the stairs', take_elevator: 'Take the elevator',
        up_to: 'To {f}', level_n: 'level {n}', change_floor: 'Change floors', connector: 'elevator / stairs',
        arrived: 'You have arrived', in_front: '{d} is right in front of you',
        arrived_voice: 'You have arrived at your destination.', arrived_toast: 'You have arrived 🎉',
        route_error: 'Could not calculate the route', plan_unavailable: 'Map unavailable (map script not loaded)',
        voice_on: 'Voice guidance on', voice_off: 'Voice guidance off',
        mic_denied: 'Microphone access denied', mic_unavailable: 'Microphone unavailable',
        mic_unsupported: 'Voice commands are not supported in this browser',
        mic_hint: 'Say: “next”, “previous”, “repeat”, “stop”', mic_off: 'Microphone off',
        here_marker: 'You are here',
        cat_medical: 'Medical', cat_exit: 'Exit', cat_service: 'Services', cat_admin: 'Admin', cat_shop: 'Shops',
        ai_fab: 'Ask the guide', ai_title: 'QRMap guide', ai_sub: 'Ask your question by typing or speaking',
        ai_close: 'Close', ai_hello: "Hello! Tell me where you want to go, or what you need. I'll guide you from where you are.",
        ai_s1: 'Where are the restrooms?', ai_s2: "I'm looking for reception", ai_s3: 'Where is the exit?',
        ai_ph: 'E.g. I need to go to cardiology', ai_speak: 'Speak', ai_send: 'Send',
        ai_not_understood: "Sorry, I didn't understand. Could you rephrase?",
        ai_follow: 'Follow on the map →', ai_offline: 'No connection. You can choose your destination from the list.',
    };
    const DICT = { fr: FR, en: EN };
    const KEY = 'qrmap-lang';
    const ok = l => l === 'fr' || l === 'en';

    function detect() {
        let l = null;
        try { l = new URLSearchParams(location.search).get('lang'); } catch (e) {}
        if (ok(l)) return l;   // imposé par l'adresse (démo) : non mémorisé
        try { l = localStorage.getItem(KEY); } catch (e) { l = null; }
        if (ok(l)) return l;
        const list = (navigator.languages && navigator.languages.length) ? navigator.languages : [navigator.language || ''];
        for (const x of list) { const p = String(x || '').slice(0, 2).toLowerCase(); if (ok(p)) return p; }
        return 'en';
    }

    const I = {
        lang: detect(),
        t(k, p) {
            let s = (DICT[I.lang] && DICT[I.lang][k]) ?? FR[k] ?? k;
            if (p) Object.keys(p).forEach(n => { s = s.split('{' + n + '}').join(p[n]); });
            return s;
        },
        pick(o, k) {
            if (!o) return '';
            if (I.lang === 'en' && o[k + '_en']) return o[k + '_en'];
            return o[k] ?? '';
        },
        speech() { return I.lang === 'en' ? 'en-US' : 'fr-FR'; },
        apply(root) {
            root = root || document;
            document.documentElement.lang = I.lang;
            root.querySelectorAll('[data-i18n]').forEach(el => { el.textContent = I.t(el.dataset.i18n); });
            root.querySelectorAll('[data-i18n-ph]').forEach(el => { el.placeholder = I.t(el.dataset.i18nPh); });
            root.querySelectorAll('[data-i18n-aria]').forEach(el => { el.setAttribute('aria-label', I.t(el.dataset.i18nAria)); });
            root.querySelectorAll('[data-fr]').forEach(el => {
                el.textContent = (I.lang === 'en' && el.dataset.en) ? el.dataset.en : el.dataset.fr;
            });
        },
        setLang(l) {
            if (!ok(l) || l === I.lang) return;
            I.lang = l;
            try { localStorage.setItem(KEY, l); } catch (e) {}
            I.apply(document);
            document.dispatchEvent(new CustomEvent('qrmap:lang', { detail: { lang: l } }));
        },
        toggle() { I.setLang(I.lang === 'en' ? 'fr' : 'en'); },
    };
    window.QRI18N = I;
    document.documentElement.lang = I.lang;
})();
</script>
