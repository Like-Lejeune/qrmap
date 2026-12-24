{{-- resources/views/partials/submit-once.blade.php
     Bloque le deuxième envoi d'un formulaire (double-clic, connexion lente). --}}
<script>
document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (form.dataset.sent) { e.preventDefault(); return; }
        form.dataset.sent = '1';
        var b = form.querySelector('button[type=submit]');
        if (b) { b.dataset.label = b.textContent; b.textContent = @json(__('Un instant…')); b.style.opacity = .7; }
    });
});
// Retour arrière du navigateur : la page peut revenir avec le formulaire bloqué
window.addEventListener('pageshow', function (e) {
    if (!e.persisted) return;
    document.querySelectorAll('form[data-sent]').forEach(function (form) {
        delete form.dataset.sent;
        var b = form.querySelector('button[type=submit]');
        if (b && b.dataset.label) { b.textContent = b.dataset.label; b.style.opacity = ''; }
    });
});
</script>
