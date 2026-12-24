{{-- resources/views/auth/reset-password.blade.php — choix du nouveau mot de passe --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="referrer" content="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
@include('partials.favicon')
<title>{{ __('Nouveau mot de passe — QRMap') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --bg:#0d0f14;--bg2:#13161e;--bg3:#1a1e28;--border:rgba(255,255,255,0.08);--accent:#4fffb0;--text:#f0f2f5;--muted:#8892a4;--danger:#ff5f5f;--font-head:'Syne',sans-serif;--font-body:'DM Sans',sans-serif; }
        body { background:var(--bg);color:var(--text);font-family:var(--font-body);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem; }
        body::before { content:'';position:fixed;inset:0;pointer-events:none;background:radial-gradient(ellipse 60% 50% at 80% 20%,rgba(79,255,176,0.06) 0%,transparent 60%),radial-gradient(ellipse 50% 40% at 20% 80%,rgba(79,159,255,0.05) 0%,transparent 60%); }
        .auth-card { position:relative;z-index:1;background:var(--bg2);border:1px solid var(--border);border-radius:16px;padding:2.5rem 2rem;width:100%;max-width:420px; }
        .logo { font-family:var(--font-head);font-weight:800;font-size:1.4rem;color:var(--accent);display:flex;align-items:center;gap:10px;justify-content:center;margin-bottom:2rem; }
        .logo::before { content:'';width:14px;height:14px;background:var(--accent);border-radius:3px;transform:rotate(45deg);display:inline-block; }
        h1 { text-wrap:balance;font-family:var(--font-head);font-size:1.5rem;font-weight:700;text-align:center;margin-bottom:0.4rem; }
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
        .status { background:rgba(79,255,176,0.07);border:1px solid rgba(79,255,176,0.2);color:var(--accent);padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:1rem; }
    </style>
</head>
<body>
<div class="auth-card">
    <div style="display:flex;justify-content:space-between;align-items:center"><div class="logo">QRMap</div>@include('partials.lang-switch')</div>
    <h1>{{ __('Nouveau mot de passe') }}</h1>
    <p class="subtitle">{{ __('Au moins 8 caractères.') }}</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="form-group">
            <label for="email">{{ __('Adresse e-mail') }}</label>
            <input type="email" id="email" name="email" value="{{ old('email', $email) }}" autocomplete="username" required>
            @error('email')<div class="error-msg" role="alert" style="font-size:13px">{{ $message }} <a href="{{ route('password.request') }}" class="link">{{ __('Demander un lien') }}</a></div>@enderror
        </div>
        <div class="form-group">
            <label for="password">{{ __('Nouveau mot de passe') }}</label>
            <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required autofocus>
            @error('password')<div class="error-msg" role="alert" style="font-size:13px">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="password_confirmation">{{ __('Confirmez le mot de passe') }}</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" minlength="8" required>
        </div>
        <button type="submit" class="btn-submit">{{ __('Enregistrer le mot de passe') }}</button>
    </form>
</div>
@include('partials.submit-once')
</body>
</html>
