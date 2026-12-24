{{-- resources/views/partials/lang-switch.blade.php — sélecteur FR/EN de l'espace gestionnaire
     @include('partials.lang-switch', ['style' => '…']) --}}
@php($__loc = app()->getLocale())
<span class="qr-lang-switch" style="display:inline-flex;gap:2px;padding:2px;border:1px solid var(--border);border-radius:8px;flex-shrink:0;{{ $style ?? '' }}" role="group" aria-label="{{ __('Langue') }}">
    @foreach (['fr' => 'FR', 'en' => 'EN'] as $__code => $__label)
        <a href="{{ route('app.locale', $__code) }}" hreflang="{{ $__code }}" lang="{{ $__code }}" title="{{ $__code === 'fr' ? 'Français' : 'English' }}"
           @if ($__loc === $__code) aria-current="true" @endif
           style="padding:3px 7px;border-radius:6px;font-size:11px;font-weight:700;letter-spacing:.05em;text-decoration:none;{{ $__loc === $__code ? 'background:var(--accent);color:#0d0f14' : 'color:var(--muted)' }}">{{ $__label }}</a>
    @endforeach
</span>
