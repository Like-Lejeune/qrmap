{{-- resources/views/partials/js-i18n.blade.php
     Traduction des textes écrits dans le JavaScript de l'espace gestionnaire.
     __t('Texte français', {n: 3}) → traduction de lang/en.json si l'interface est en anglais,
     sinon le texte français ; « :n » est remplacé par la valeur donnée (comme __() en PHP). --}}
@php
    $__jsDict = [];
    if (app()->getLocale() === 'en' && is_file(lang_path('en.json'))) {
        $__jsDict = json_decode(file_get_contents(lang_path('en.json')), true) ?: [];
    }
@endphp
<script>
window.__T = @json((object) $__jsDict);
window.__t = function (s, p) {
    var r = (window.__T && Object.prototype.hasOwnProperty.call(window.__T, s)) ? window.__T[s] : s;
    if (p) Object.keys(p).sort(function (a, b) { return b.length - a.length; })
        .forEach(function (k) { r = r.split(':' + k).join(p[k]); });
    return r;
};
</script>
