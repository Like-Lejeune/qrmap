{!! __('Bienvenue :name', ['name' => $firstName]) !!}

{!! __('Votre compte QRMap est créé. Pour l\'activer, saisissez ce code sur la page d\'activation :') !!}

    {{ $code }}

{!! __('Valable :n minutes', ['n' => $minutes]) !!}
{{ route('activation.show') }}

{!! __('Une question, ou besoin d\'aide pour votre premier plan ? Répondez simplement à cet e-mail.') !!}

{!! __('L\'équipe QRMap') !!}

--
{!! __('Vous n\'avez pas créé de compte QRMap ? Ignorez cet e-mail : sans ce code, le compte reste inactif.') !!}
