{{-- resources/views/en/demo.blade.php — English version of demo.blade.php.
     The demo buildings themselves (resources/demo/*.json) and the visitor app are in French for now. --}}
@php
  $titlesEn = [
    'hopital' => ['Hospital on 2 levels', 'Emergency, radiology, maternity on the 1st floor…'],
    'campus'  => ['Campus and car parks', 'Buildings, lobbies, car parks and outdoor paths'],
  ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Demo — QRMap, indoor navigation</title>
<meta name="description" content="Try QRMap as a visitor: pick a destination and let the full-screen map guide you to the right door.">
<meta property="og:title" content="Try QRMap — the demo">
<meta property="og:description" content="GPS stops at the entrance. QRMap takes over.">
<link rel="alternate" hreflang="fr" href="{{ url('/demo') }}">
<link rel="alternate" hreflang="en" href="{{ url('/en/demo') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@800&family=Space+Grotesk:wght@600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box}
body{margin:0;background:#0b0d12;color:#eef1f5;font-family:'DM Sans',sans-serif;-webkit-font-smoothing:antialiased}
a{color:#4fffb0;text-decoration:none}
.wrap{max-width:1200px;margin:0 auto;padding:0 28px}
header{border-bottom:1px solid #1c212c}
header .wrap{display:flex;align-items:center;gap:20px;padding-top:18px;padding-bottom:18px}
.logo{display:flex;align-items:center;gap:10px;font-family:Syne,sans-serif;font-weight:800;font-size:22px;color:#4fffb0}
.logo i{width:12px;height:12px;background:#4fffb0;transform:rotate(45deg);display:block}
.top-cta{margin-left:auto;padding:11px 18px;border-radius:999px;background:#4fffb0;color:#0b0d12;font-weight:700;font-size:15px}
.back{color:#9aa3b2;font-size:15px}
main{position:relative;overflow:hidden;background:radial-gradient(800px 520px at 75% 35%,rgba(79,255,176,.10),transparent 70%)}
main::before{content:'';position:absolute;inset:0;background-image:linear-gradient(#ffffff07 1px,transparent 1px),linear-gradient(90deg,#ffffff07 1px,transparent 1px);background-size:56px 56px;pointer-events:none}
.grid{position:relative;display:flex;flex-wrap:wrap;align-items:center;gap:56px;padding-top:64px;padding-bottom:80px}
.left{flex:999 1 440px;min-width:0}
.kick{display:inline-flex;align-items:center;gap:10px;margin:0 0 22px;padding:7px 14px;border:1px solid #2a3a33;border-radius:999px;background:rgba(79,255,176,.06);color:#4fffb0;font-size:14px;font-weight:600}
.kick i{width:7px;height:7px;background:#4fffb0;transform:rotate(45deg);display:block}
h1{margin:0;font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:clamp(36px,4.4vw,58px);line-height:1.05;letter-spacing:-.03em}
h1 span{color:#4fffb0}
.lead{margin:20px 0 0;max-width:520px;font-size:19px;line-height:1.55;color:#b4bcc9}
.tabs{display:flex;flex-wrap:wrap;gap:12px;margin-top:34px}
.tab{display:block;min-width:220px;flex:1 1 220px;max-width:300px;padding:16px 18px;border-radius:18px;border:1px solid #252c3a;background:#10141b;color:#eef1f5;text-align:left;font:inherit;cursor:pointer}
.tab b{display:block;font-family:'Space Grotesk',sans-serif;font-size:18px}
.tab small{display:block;margin-top:4px;font-size:14px;color:#9aa3b2;line-height:1.4}
.tab[aria-pressed="true"]{border-color:#4fffb0;background:rgba(79,255,176,.07);box-shadow:0 0 0 1px #4fffb0 inset}
.try{list-style:none;margin:34px 0 0;padding:0;display:flex;flex-direction:column;gap:14px;max-width:520px}
.try li{display:flex;gap:14px;align-items:flex-start;font-size:16px;line-height:1.5;color:#b4bcc9}
.try b{color:#eef1f5}
.try .n{flex:none;width:28px;height:28px;border-radius:9px;background:rgba(79,255,176,.12);color:#4fffb0;display:grid;place-items:center;font-weight:700;font-size:14px}
.scan{display:flex;align-items:center;gap:18px;margin-top:36px;padding:16px 18px;border-radius:18px;border:1px dashed #3a4a43;max-width:520px}
.scan .qr{flex:none;width:112px;height:112px;padding:8px;border-radius:14px;background:#fff}
.scan .qr svg{display:block;width:100%;height:100%}
.scan p{margin:0;font-size:15px;line-height:1.5;color:#b4bcc9}
.scan p b{color:#eef1f5}
.right{flex:0 0 auto;margin:0 auto;display:flex;flex-direction:column;align-items:center;gap:14px}
.phone{width:390px;height:800px;padding:12px;border-radius:54px;background:#1b1f29;box-shadow:0 0 0 2px #2b3140,0 50px 120px rgba(0,0,0,.6),0 0 100px rgba(79,255,176,.12)}
.phone iframe{display:block;width:100%;height:100%;border:0;border-radius:42px;background:#0d0f14}
.reset{border:0;background:none;color:#9aa3b2;font:inherit;font-size:14px;cursor:pointer;text-decoration:underline;text-underline-offset:3px}
.open-mobile{display:none}
footer{border-top:1px solid #1c212c;color:#9aa3b2;font-size:14px}
footer .wrap{display:flex;flex-wrap:wrap;gap:12px 28px;padding-top:28px;padding-bottom:28px}
/* Téléphone : la démo s'ouvre en plein écran, comme après un vrai scan */
@media (max-width:900px){
  .right,.scan{display:none}
  .open-mobile{display:inline-flex;align-items:center;gap:10px;margin-top:28px;padding:18px 26px;border-radius:999px;background:#4fffb0;color:#0b0d12;font-weight:700;font-size:17px}
  .grid{padding-top:40px}
  .back{display:none}
  .top-cta{padding:10px 16px;font-size:14px}
  .tab{max-width:none}
}
@media (max-height:900px) and (min-width:901px){ .phone{height:calc(100vh - 140px);min-height:620px} }
</style>
</head>
<body>
<header>
  <div class="wrap">
    <a class="logo" href="/en"><i></i>QRMap</a>
    <a class="back" href="/en">← Back to website</a>
    <a class="top-cta" href="/en/contact?sujet=demo">Book a demo</a>
  </div>
</header>

<main>
  <div class="wrap grid">
    <div class="left">
      <p class="kick"><i></i>Interactive demo · nothing to install</p>
      <h1>Put yourself in<br><span>the visitor's shoes.</span></h1>
      <p class="lead">You have just scanned the QR code at the entrance. Pick a destination and let the map guide you to the right door. The demo buildings are labelled in French; the English visitor interface is on its way.</p>

      <div class="tabs" role="group" aria-label="Choose a demo building">
        @foreach($scenarios as $key => $s)
          <button type="button" class="tab" data-plan="{{ $key }}" data-try="{{ $s['try'] ?? '' }}" aria-pressed="{{ $key === $current ? 'true' : 'false' }}">
            <b>{{ $titlesEn[$key][0] ?? $s['title'] }}</b>
            <small>{{ $titlesEn[$key][1] ?? ($s['subtitle'] ?? '') }}</small>
          </button>
        @endforeach
      </div>

      <ol class="try">
        <li><span class="n">1</span><span><b>Pick a destination</b>, for example “<span id="tryDest">{{ $scenarios[$current]['try'] ?? '' }}</span>”.</span></li>
        <li><span class="n">2</span><span><b>Drag, zoom, tap “Vue d'ensemble” (overview)</b>: the map follows every step.</span></li>
        <li><span class="n">3</span><span><b>Open the AI guide</b> and ask “Where are the restrooms?”.</span></li>
      </ol>

      <a class="open-mobile" id="openMobile" href="{{ url('/demo/'.$current) }}">Start the demo
        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>

      <div class="scan">
        @foreach($scenarios as $key => $s)
          <div class="qr" data-qr="{{ $key }}" @if($key !== $current) hidden @endif>
            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(220)->margin(0)->color(13, 15, 20)->generate(url('/demo/'.$key)) !!}
          </div>
        @endforeach
        <p><b>Even better on your phone.</b><br>Scan this code: you get exactly what a visitor will experience in your building.</p>
      </div>
    </div>

    <div class="right">
      <div class="phone">
        <iframe id="demoFrame" src="{{ url('/demo/'.$current) }}" title="QRMap demo: navigating the building" allow="microphone; autoplay"></iframe>
      </div>
      <button type="button" class="reset" id="resetDemo">Restart the demo</button>
    </div>
  </div>
</main>

<footer>
  <div class="wrap">
    <span>© {{ date('Y') }} QRMap · Yaoundé, Cameroon</span>
    <a href="mailto:contact@qrmap.app">contact@qrmap.app</a>
    <a href="https://wa.me/237695249549">WhatsApp +237 695 249 549</a>
  </div>
</footer>

<script>
(function () {
  const frame = document.getElementById('demoFrame');
  const base = @json(url('/demo'));
  let current = @json($current);

  function select(plan, tryLabel) {
    current = plan;
    document.querySelectorAll('.tab').forEach(t => t.setAttribute('aria-pressed', t.dataset.plan === plan ? 'true' : 'false'));
    document.querySelectorAll('[data-qr]').forEach(q => { q.hidden = q.dataset.qr !== plan; });
    document.getElementById('tryDest').textContent = tryLabel || '';
    document.getElementById('openMobile').href = base + '/' + plan;
    frame.src = base + '/' + plan;
    history.replaceState(null, '', '?plan=' + plan);
  }
  const small = window.matchMedia('(max-width: 900px)');
  document.querySelectorAll('.tab').forEach(t => t.addEventListener('click', () => {
    // On phones, tapping a building opens the full-screen demo directly
    if (small.matches) { location.href = base + '/' + t.dataset.plan; return; }
    select(t.dataset.plan, t.dataset.try);
  }));
  document.getElementById('resetDemo').addEventListener('click', () => { frame.src = base + '/' + current; });
})();
</script>
</body>
</html>
