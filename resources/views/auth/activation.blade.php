{{-- resources/views/auth/activation.blade.php — saisie du code reçu par e-mail --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
@include('partials.favicon')
<title>{{ __('Activation — QRMap') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --bg:#0d0f14;--bg2:#13161e;--bg3:#1a1e28;--border:rgba(255,255,255,0.08);--accent:#4fffb0;--text:#f0f2f5;--muted:#8892a4;--danger:#ff5f5f;--font-head:'Syne',sans-serif;--font-body:'DM Sans',sans-serif; }
        body { background:var(--bg);color:var(--text);font-family:var(--font-body);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem; }
        body::before { content:'';position:fixed;inset:0;pointer-events:none;background:radial-gradient(ellipse 60% 50% at 80% 20%,rgba(79,255,176,0.06) 0%,transparent 60%),radial-gradient(ellipse 50% 40% at 20% 80%,rgba(79,159,255,0.05) 0%,transparent 60%); }
        .auth-card { position:relative;z-index:1;background:var(--bg2);border:1px solid var(--border);border-radius:16px;padding:2.5rem 2rem;width:100%;max-width:420px; }
        .logo { font-family:var(--font-head);font-weight:800;font-size:1.4rem;color:var(--accent);display:flex;align-items:center;gap:10px;justify-content:center;margin-bottom:2rem; }
        .logo::before { content:'';width:14px;height:14px;background:var(--accent);border-radius:3px;transform:rotate(45deg);display:inline-block; }
        h1 { font-family:var(--font-head);font-size:1.5rem;font-weight:700;text-align:center;margin-bottom:0.4rem; }
        .subtitle { color:var(--muted);font-size:13px;text-align:center;margin-bottom:2rem; }
        .form-group { margin-bottom:1.1rem; }
        label { display:block;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.07em;color:var(--muted);margin-bottom:6px; }
        input { width:100%;background:var(--bg3);border:1px solid var(--border);border-radius:8px;padding:11px 14px;color:var(--text);font-family:var(--font-body);font-size:14px;transition:border-color 0.2s;outline:none; }
        input:focus { border-color:var(--accent); }
        .btn-submit { width:100%;padding:12px;background:var(--accent);color:#0d0f14;border:none;border-radius:8px;font-size:14px;font-weight:600;font-family:var(--font-body);cursor:pointer;transition:background 0.2s;margin-bottom:1rem; }
        .btn-submit:hover { background:#3de89d; }
        .error-msg { color:var(--danger);font-size:11px;margin-top:4px; }
        .footer-links { text-align:center;font-size:13px;color:var(--muted);margin-top:1rem; }
        .link { color:var(--accent);text-decoration:none; }
        .link:hover { text-decoration:underline; }
        .form-row { display:grid;grid-template-columns:1fr 1fr;gap:12px; }
        @media(max-width:480px) { .form-row { grid-template-columns:1fr; } }
        .strength-bar { height:3px;border-radius:2px;background:var(--bg3);margin-top:6px;overflow:hidden; }
        .strength-fill { height:100%;border-radius:2px;transition:width 0.3s,background 0.3s; }
        .code-input { font-family:Consolas,Menlo,monospace;font-size:28px;letter-spacing:10px;text-align:center;padding:14px 4px 14px 14px; }
        .status { background:rgba(79,255,176,0.07);border:1px solid rgba(79,255,176,0.2);color:var(--accent);padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:1rem; }
        .btn-text { background:none;border:none;color:var(--accent);font:500 13px var(--font-body);cursor:pointer;padding:6px; }
        .btn-text:disabled { color:var(--muted);cursor:default; }
        details { margin-top:.6rem;text-align:center;font-size:13px;color:var(--muted); }
        summary { cursor:pointer;padding:6px; }
        details form { margin-top:.6rem;text-align:left; }
    </style>
</head>
<body>
<div class="auth-card">
    <div style="display:flex;justify-content:space-between;align-items:center"><div class="logo">QRMap</div>@include('partials.lang-switch')</div>
    <h1>{{ __('Activez votre compte') }}</h1>
    <p class="subtitle">{{ __('Nous avons envoyé un code à 6 chiffres à') }} <strong style="color:var(--text);overflow-wrap:anywhere">{{ $email }}</strong></p>

    @if (session('status'))<div class="status" role="status">{{ session('status') }}</div>@endif

    <form method="POST" action="{{ route('activation.confirm') }}">
        @csrf
        <div class="form-group">
            <label for="code">{{ __('Code d\'activation') }}</label>
            <input class="code-input" type="text" id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="9" required autofocus placeholder="000000">
            @error('code')<div class="error-msg" role="alert" style="font-size:13px">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn-submit">{{ __('Activer mon compte') }}</button>
    </form>

    <div class="footer-links">
        {{ __('Rien reçu ? Regardez aussi dans les courriers indésirables.') }}
        <form method="POST" action="{{ route('activation.resend') }}">
            @csrf
            <button type="submit" class="btn-text" id="resend" data-wait="{{ $wait }}">{{ __('Renvoyer un code') }}</button>
        </form>
    </div>

    <details @if ($errors->has('email')) open @endif>
        <summary>{{ __('L\'adresse n\'est pas la bonne ?') }}</summary>
        <form method="POST" action="{{ route('activation.email') }}">
            @csrf
            <div class="form-group">
                <label for="email">{{ __('Adresse e-mail') }}</label>
                <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required>
                @error('email')<div class="error-msg" role="alert">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn-submit">{{ __('Corriger et renvoyer le code') }}</button>
        </form>
    </details>

    <form method="POST" action="{{ route('logout') }}" style="text-align:center">
        @csrf
        <button type="submit" class="btn-text" style="color:var(--muted)">{{ __('Se déconnecter') }}</button>
    </form>
</div>
<script>
// Compte à rebours avant de pouvoir redemander un code
(function () {
    var b = document.getElementById('resend'), n = parseInt(b.dataset.wait, 10) || 0, label = b.textContent;
    function tick() {
        b.disabled = n > 0;
        b.textContent = n > 0 ? label + ' (' + n + ' s)' : label;
        if (n-- > 0) setTimeout(tick, 1000);
    }
    tick();
})();
</script>
@include('partials.submit-once')
</body>
</html>
