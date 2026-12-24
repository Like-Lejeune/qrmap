{{-- resources/views/emails/reset-password.blade.php — lien « mot de passe oublié » --}}
@php
    $en = app()->getLocale() === 'en';
    $font = "font-family:'DM Sans',Helvetica,Arial,sans-serif;";
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ __('Nouveau mot de passe') }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f3;">
<div style="display:none;max-height:0;overflow:hidden;">{{ __('Le lien est valable :n minutes.', ['n' => $minutes]) }}</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f3;"><tr><td align="center" style="padding:28px 14px;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:14px;overflow:hidden;">
    <tr><td style="background:#0b0d12;padding:22px 32px;{{ $font }}font-size:21px;font-weight:800;color:#4fffb0;">&#9670;&nbsp;QRMap</td></tr>
    <tr><td style="padding:34px 32px 8px;{{ $font }}color:#10141b;">
      <h1 style="margin:0 0 14px;font-size:25px;line-height:1.25;">{{ __('Bonjour :name', ['name' => $firstName]) }}</h1>
      <p style="margin:0 0 22px;font-size:16px;line-height:1.6;color:#3b4350;">{{ __('Vous avez demandé à changer le mot de passe de votre compte QRMap. Cliquez sur ce bouton pour en choisir un nouveau :') }}</p>
      <p style="margin:0;text-align:center;"><a href="{{ $link }}" style="display:inline-block;background:#0f7a3a;color:#ffffff;text-decoration:none;font-size:15px;font-weight:700;padding:13px 26px;border-radius:999px;">{{ __('Choisir un nouveau mot de passe') }}</a></p>
      <p style="margin:18px 0 0;font-size:14px;line-height:1.6;color:#4a5260;text-align:center;">{{ __('Le lien est valable :n minutes.', ['n' => $minutes]) }}</p>
      <p style="margin:22px 0 28px;font-size:13px;line-height:1.6;color:#6b7280;">{{ __('Le bouton ne marche pas ? Copiez cette adresse dans votre navigateur :') }}<br><a href="{{ $link }}" style="color:#0f7a3a;overflow-wrap:anywhere;word-break:break-all;">{{ $link }}</a></p>
    </td></tr>
    <tr><td style="padding:18px 32px 24px;border-top:1px solid #e6e9ee;{{ $font }}font-size:12px;line-height:1.6;color:#6b7280;">
      {{ __('Vous n\'avez rien demandé ? Ignorez cet e-mail : votre mot de passe reste le même.') }}<br>
      QRMap · Yaoundé · <a href="{{ url($en ? '/en' : '/') }}" style="color:#0f7a3a;">qrmap.app</a> · <a href="mailto:{{ $contact }}" style="color:#0f7a3a;">{{ $contact }}</a>
    </td></tr>
  </table>
</td></tr></table>
</body>
</html>
