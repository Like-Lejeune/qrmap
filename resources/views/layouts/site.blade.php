{{-- resources/views/layouts/site.blade.php
     Gabarit commun du site public (accueil, signalétique…) : polices, styles de base,
     Google Analytics, en-tête et pied de page. Chaque page remplit @section('content'). --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', "QRMap — Le GPS s'arrête à l'entrée. QRMap commence là.")</title>
<meta name="description" content="@yield('description', 'Navigation intérieure sans application : scannez un QR code, suivez votre itinéraire pas à pas jusqu\'à la bonne porte, avec un guide IA.')">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="QRMap">
<meta property="og:title" content="@yield('og_title', "QRMap — Le GPS s'arrête à l'entrée. QRMap commence là.")">
<meta property="og:description" content="@yield('description', 'Navigation intérieure sans application : scannez un QR code, suivez votre itinéraire pas à pas jusqu\'à la bonne porte.')">
<meta property="og:image" content="https://qrmap.app/og-image.png">
<meta property="og:locale" content="fr_FR">
<meta name="theme-color" content="#0b0d12">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@800&family=Space+Grotesk:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Google Analytics 4 — remplacer G-XXXXXXXXXX par l'ID de mesure -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XXXXXXXXXX');
  function trackEvent(name, params){ try { gtag('event', name, params || {}); } catch(e){} }
</script>

@verbatim
<style>
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;background:#0b0d12}
a{color:#4fffb0;text-decoration:none}a:hover{color:#9dffd2}
.flow{stroke-dasharray:10 14;animation:flow 1.6s linear infinite}
@keyframes flow{from{stroke-dashoffset:48}to{stroke-dashoffset:0}}
.pulse{animation:pulse 2.4s ease-out infinite;transform-origin:center;transform-box:fill-box}
@keyframes pulse{from{opacity:.7;transform:scale(1)}to{opacity:0;transform:scale(2.6)}}
.scr{animation:scr 16s ease-in-out infinite}
@keyframes scr{0%{opacity:0}6%{opacity:1}25%{opacity:1}31%{opacity:0}100%{opacity:0}}
.glow{animation:glow 4s ease-in-out infinite}
@keyframes glow{0%,100%{box-shadow:0 0 0 4px #4fffb0,0 24px 60px rgba(0,0,0,.5),0 0 30px rgba(79,255,176,.15)}50%{box-shadow:0 0 0 4px #4fffb0,0 24px 60px rgba(0,0,0,.5),0 0 70px rgba(79,255,176,.45)}}

@media (prefers-reduced-motion: reduce){.flow,.pulse,.scr,.glow{animation:none}}
input[type=range]{height:24px}
@media (max-width: 860px){ .site-nav{display:none !important} }
@media (max-width: 600px){ .hero-visual{zoom:.6} .sig-illu{zoom:.72} }
</style>
@endverbatim
@stack('styles')
</head>
<body>
<div style="font-family: 'DM Sans', sans-serif; color: #eef1f5; background: #0b0d12; min-width: 0">

<!-- NAV -->
<header style="position: sticky; top: 0; z-index: 10; background: rgba(11,13,18,.86); backdrop-filter: blur(10px); border-bottom: 1px solid #1c212c">
  <div style="max-width: 1240px; margin: 0 auto; padding: 18px 32px; display: flex; flex-wrap: wrap; align-items: center; gap: 24px">
    <a href="/" style="display: flex; align-items: center; gap: 10px; font-family: Syne, sans-serif; font-weight: 800; font-size: 24px; color: #4fffb0">
      <span style="width: 13px; height: 13px; background: #4fffb0; transform: rotate(45deg); display: block"></span>QRMap</a>
    <nav class="site-nav" aria-label="Navigation principale" style="display: flex; flex-wrap: wrap; gap: 28px; margin-left: auto; font-size: 15px; font-weight: 500">
      <a href="/#parcours" style="color: #c3cad6">Le parcours</a>
      <a href="/#ia" style="color: #c3cad6">Guide IA</a>
      <a href="/#gestion" style="color: #c3cad6">Pour les gestionnaires</a>
      <a href="/signaletique" style="color: #c3cad6">Signalétique</a>
      <a href="/#simulateur" style="color: #c3cad6">Simulateur</a>
      <a href="/#demo" style="color: #c3cad6">Démo</a>
      <a href="/#equipe" style="color: #c3cad6">L'équipe</a>
    </nav>
    <a href="/#demo" style="padding: 12px 20px; border-radius: 999px; background: #4fffb0; color: #0b0d12; font-weight: 700; font-size: 15px">Demander une démo</a>
  </div>
</header>

@yield('content')

<!-- PIED DE PAGE -->
<footer style="background: #08090d; border-top: 1px solid #1c212c">
  <div style="max-width: 1240px; margin: 0 auto; padding: 44px 32px; display: flex; flex-wrap: wrap; align-items: center; gap: 18px 36px; font-size: 15px; color: #9aa3b2">
    <p style="margin: 0; display: flex; align-items: center; gap: 10px; font-family: Syne, sans-serif; font-weight: 800; font-size: 20px; color: #4fffb0"><span style="width: 11px; height: 11px; background: #4fffb0; transform: rotate(45deg); display: block"></span>QRMap</p>
    <p style="margin: 0">Yaoundé, Cameroun</p>
    <a href="mailto:contact@qrmap.app">contact@qrmap.app</a>
    <a href="https://wa.me/237695249549">WhatsApp +237 695 249 549</a>
    <a href="/demo">Démo en ligne</a>
    <a href="/signaletique">Signalétique</a>
    <p style="margin: 0 0 0 auto">© {{ date('Y') }} QRMap · <a href="/mentions-legales" style="color: #9aa3b2">Mentions légales</a> · <a href="/mentions-legales#confidentialite" style="color: #9aa3b2">Confidentialité</a></p>
  </div>
</footer>

</div>
@stack('scripts')
</body>
</html>
