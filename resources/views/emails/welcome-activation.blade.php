{{-- resources/views/emails/welcome-activation.blade.php — e-mail de bienvenue + code d'activation --}}
@php
    $en = app()->getLocale() === 'en';
    $steps = [
        [__('Importez ou dessinez votre plan'), __('Une photo, un PDF, ou quelques rectangles tracés à la souris.')],
        [__('Placez vos QR codes'), __('À l\'entrée, dans les halls, sur les paliers. Il ne reste qu\'à les imprimer.')],
        [__('Testez comme un visiteur'), __('Scannez un code avec votre téléphone et suivez l\'itinéraire.')],
    ];
    $font = "font-family:'DM Sans',Helvetica,Arial,sans-serif;";
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ __('Bienvenue sur QRMap') }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f3;">
<div style="display:none;max-height:0;overflow:hidden;">{{ __('Votre code d\'activation est valable :n minutes.', ['n' => $minutes]) }}</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f3;"><tr><td align="center" style="padding:28px 14px;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:14px;overflow:hidden;">
    <tr><td style="background:#0b0d12;padding:22px 32px;{{ $font }}font-size:21px;font-weight:800;color:#4fffb0;">&#9670;&nbsp;QRMap</td></tr>
    <tr><td style="padding:34px 32px 8px;{{ $font }}color:#10141b;">
      <h1 style="margin:0 0 14px;font-size:25px;line-height:1.25;">{{ __('Bienvenue :name', ['name' => $firstName]) }}</h1>
      <p style="margin:0 0 22px;font-size:16px;line-height:1.6;color:#3b4350;">{{ __('Votre compte QRMap est créé. Pour l\'activer, saisissez ce code sur la page d\'activation :') }}</p>
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="background:#eafaf2;border:1px solid #bfe9d3;border-radius:12px;padding:20px 10px;">
        <div style="font-family:Consolas,Menlo,'Courier New',monospace;font-size:36px;font-weight:700;letter-spacing:9px;color:#0f7a3a;">{{ $code }}</div>
        <div style="margin-top:6px;font-size:13px;color:#4a5260;">{{ __('Valable :n minutes', ['n' => $minutes]) }}</div>
      </td></tr></table>
      <p style="margin:22px 0 0;text-align:center;"><a href="{{ route('activation.show') }}" style="display:inline-block;background:#0f7a3a;color:#ffffff;text-decoration:none;font-size:15px;font-weight:700;padding:13px 26px;border-radius:999px;">{{ __('Activer mon compte') }}</a></p>
    </td></tr>
    <tr><td style="padding:26px 32px 6px;{{ $font }}color:#10141b;">
      <h2 style="margin:0 0 14px;font-size:17px;">{{ __('Ensuite, trois étapes pour guider vos visiteurs') }}</h2>
      @foreach ($steps as $i => [$title, $text])
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:13px;"><tr>
        <td width="38" valign="top" style="{{ $font }}font-size:17px;font-weight:700;color:#0f7a3a;">{{ $i + 1 }}.</td>
        <td style="{{ $font }}font-size:15px;line-height:1.5;color:#4a5260;"><strong style="color:#10141b;">{{ $title }}</strong><br>{{ $text }}</td>
      </tr></table>
      @endforeach
      <p style="margin:14px 0 0;font-size:15px;line-height:1.6;color:#3b4350;">{{ __('Une question, ou besoin d\'aide pour votre premier plan ? Répondez simplement à cet e-mail.') }}</p>
      <p style="margin:18px 0 28px;font-size:15px;color:#3b4350;">{{ __('L\'équipe QRMap') }}</p>
    </td></tr>
    <tr><td style="padding:18px 32px 24px;border-top:1px solid #e6e9ee;{{ $font }}font-size:12px;line-height:1.6;color:#6b7280;">
      {{ __('Vous n\'avez pas créé de compte QRMap ? Ignorez cet e-mail : sans ce code, le compte reste inactif.') }}<br>
      QRMap · Yaoundé · <a href="{{ url($en ? '/en' : '/') }}" style="color:#0f7a3a;">qrmap.app</a> · <a href="mailto:{{ $contact }}" style="color:#0f7a3a;">{{ $contact }}</a>
    </td></tr>
  </table>
</td></tr></table>
</body>
</html>
