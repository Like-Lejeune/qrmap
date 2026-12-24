{{-- resources/views/layouts/site.blade.php
     Gabarit commun du site public (accueil, signalétique…) : polices, styles de base,
     Google Analytics, en-tête et pied de page. Chaque page remplit @section('content').
     Bilingue : $en est vrai sur les pages /en (voir App\Http\Middleware\SiteLocale). --}}
@php
  $en   = \App\Http\Middleware\SiteLocale::isEn();
  $lp   = \App\Http\Middleware\SiteLocale::prefix();
  $home = $en ? '/en' : '/';
  $alt  = \App\Http\Middleware\SiteLocale::alternates();
@endphp
<!DOCTYPE html>
<html lang="{{ $en ? 'en' : 'fr' }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', $en ? 'QRMap — GPS stops at the entrance. QRMap takes over.' : "QRMap — Le GPS s'arrête à l'entrée. QRMap commence là.")</title>
<meta name="description" content="@yield('description', $en ? 'Indoor navigation with no app to install: scan a QR code and follow step-by-step directions to the right door, with an AI guide.' : 'Navigation intérieure sans application : scannez un QR code, suivez votre itinéraire pas à pas jusqu\'à la bonne porte, avec un guide IA.')">
<link rel="canonical" href="{{ url()->current() }}">
@if ($alt['same'])
<link rel="alternate" hreflang="fr" href="{{ $alt['fr'] }}">
<link rel="alternate" hreflang="en" href="{{ $alt['en'] }}">
<link rel="alternate" hreflang="x-default" href="{{ $alt['fr'] }}">
@endif
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="QRMap">
<meta property="og:title" content="@yield('og_title', $en ? 'QRMap — GPS stops at the entrance. QRMap takes over.' : "QRMap — Le GPS s'arrête à l'entrée. QRMap commence là.")">
<meta property="og:description" content="@yield('description', $en ? 'Indoor navigation with no app to install: scan a QR code and follow step-by-step directions to the right door.' : 'Navigation intérieure sans application : scannez un QR code, suivez votre itinéraire pas à pas jusqu\'à la bonne porte.')">
<meta property="og:image" content="@yield('og_image', 'https://qrmap.app/og-image.png')">
<meta property="og:locale" content="{{ $en ? 'en_US' : 'fr_FR' }}">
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
@media (max-width: 860px){ .site-nav{display:none !important} .lang-sw{margin-left:auto} }
@media (max-width: 520px){ .hdr-cta{display:none !important} }
.lang-sw a{padding:6px 10px;border-radius:999px;color:#9aa3b2;font-weight:700;font-size:13px;letter-spacing:.06em}
.lang-sw a[aria-current]{background:#1c212c;color:#eef1f5}
.prose{font-size:17px;line-height:1.75;color:#3a4250}
.prose h2{font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:28px;line-height:1.2;color:#10141b;margin:56px 0 0;letter-spacing:-.01em}
.prose h3{font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:21px;color:#10141b;margin:34px 0 0}
.prose p{margin:16px 0 0}
.prose ul,.prose ol{margin:16px 0 0;padding-left:24px}
.prose li{margin:6px 0}
.prose a{color:#0f7a3a;text-decoration:underline;text-underline-offset:3px}
.prose strong{color:#10141b}
.prose img{display:block;max-width:100%;height:auto;border-radius:16px;margin:24px 0 0}
.prose blockquote{margin:24px 0 0;padding:4px 0 4px 20px;border-left:3px solid #0f7a3a;color:#4a5260}
.prose table{width:100%;border-collapse:collapse;margin:20px 0 0;font-size:15px}
.prose th,.prose td{text-align:left;padding:10px 12px;border-bottom:1px solid #d6ddd3;vertical-align:top}
.prose th{color:#10141b}
@media (max-width: 600px){ .hero-visual{zoom:.6} .sig-illu{zoom:.72} }
</style>
@endverbatim
@stack('styles')
@stack('head')
</head>
<body>
<div style="font-family: 'DM Sans', sans-serif; color: #eef1f5; background: #0b0d12; min-width: 0">

<!-- NAV -->
<header style="position: sticky; top: 0; z-index: 10; background: rgba(11,13,18,.86); backdrop-filter: blur(10px); border-bottom: 1px solid #1c212c">
  <div style="max-width: 1240px; margin: 0 auto; padding: 18px 32px; display: flex; flex-wrap: wrap; align-items: center; gap: 24px">
    <a href="{{ $home }}" style="display: flex; align-items: center; gap: 10px; font-family: Syne, sans-serif; font-weight: 800; font-size: 24px; color: #4fffb0">
      <span style="width: 13px; height: 13px; background: #4fffb0; transform: rotate(45deg); display: block"></span>QRMap</a>
    <nav class="site-nav" aria-label="{{ $en ? 'Main navigation' : 'Navigation principale' }}" style="display: flex; flex-wrap: wrap; gap: 28px; margin-left: auto; font-size: 15px; font-weight: 500">
      <a href="{{ $home }}#parcours" style="color: #c3cad6">{{ $en ? 'How it works' : 'Le parcours' }}</a>
      <a href="{{ $home }}#ia" style="color: #c3cad6">{{ $en ? 'AI guide' : 'Guide IA' }}</a>
      <a href="{{ $home }}#gestion" style="color: #c3cad6">{{ $en ? 'For facility managers' : 'Pour les gestionnaires' }}</a>
      <a href="{{ $home }}#simulateur" style="color: #c3cad6">{{ $en ? 'Calculator' : 'Simulateur' }}</a>
      <a href="{{ $home }}#demo" style="color: #c3cad6">{{ $en ? 'Demo' : 'Démo' }}</a>
      <a href="{{ $lp }}/blog" style="color: #c3cad6">Blog</a>
    </nav>
    <nav class="lang-sw" aria-label="{{ $en ? 'Language' : 'Langue' }}" style="display: flex; gap: 2px; padding: 3px; border: 1px solid #262c38; border-radius: 999px">
      <a href="{{ $alt['fr'] }}" hreflang="fr" lang="fr" @if (!$en) aria-current="true" @endif title="Français">FR</a>
      <a href="{{ $alt['en'] }}" hreflang="en" lang="en" @if ($en) aria-current="true" @endif title="English">EN</a>
    </nav>
    <a class="hdr-cta" href="{{ $lp }}/contact?sujet=demo" style="padding: 12px 20px; border-radius: 999px; background: #4fffb0; color: #0b0d12; font-weight: 700; font-size: 15px">{{ $en ? 'Book a demo' : 'Demander une démo' }}</a>
  </div>
</header>

@yield('content')

<!-- PIED DE PAGE -->
<footer style="background: #08090d; border-top: 1px solid #1c212c; color: #9aa3b2; font-size: 15px">
  <div style="max-width: 1240px; margin: 0 auto; padding: 64px 32px 28px">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(200px, 100%), 1fr)); gap: 36px">
      <div>
        <p style="margin: 0; display: flex; align-items: center; gap: 10px; font-family: Syne, sans-serif; font-weight: 800; font-size: 22px; color: #4fffb0"><span style="width: 11px; height: 11px; background: #4fffb0; transform: rotate(45deg); display: block"></span>QRMap</p>
        @if ($en)
        <p style="margin: 14px 0 0; line-height: 1.6">GPS stops at the entrance.<br>QRMap takes over.</p>
        <p style="margin: 14px 0 0">Yaoundé, Cameroon</p>
        @else
        <p style="margin: 14px 0 0; line-height: 1.6">Le GPS s'arrête à l'entrée.<br>QRMap commence là.</p>
        <p style="margin: 14px 0 0">Yaoundé, Cameroun</p>
        @endif
      </div>
      <nav aria-label="{{ $en ? 'Product' : 'Produit' }}">
        <p style="margin: 0 0 14px; font-weight: 700; color: #eef1f5">{{ $en ? 'Product' : 'Produit' }}</p>
        <p style="margin: 0 0 10px"><a href="{{ $lp }}/demo" style="color: #9aa3b2">{{ $en ? 'Live demo' : 'Démo en ligne' }}</a></p>
        <p style="margin: 0 0 10px"><a href="{{ $home }}#simulateur" style="color: #9aa3b2">{{ $en ? 'Calculator' : 'Simulateur' }}</a></p>
        <p style="margin: 0 0 10px"><a href="{{ $home }}#ia" style="color: #9aa3b2">{{ $en ? 'AI guide' : 'Guide IA' }}</a></p>
        <p style="margin: 0"><a href="{{ $en ? '/en/signage' : '/signaletique' }}" style="color: #9aa3b2">{{ $en ? 'Signage' : 'Signalétique' }}</a></p>
      </nav>
      <nav aria-label="{{ $en ? 'Company' : 'Entreprise' }}">
        <p style="margin: 0 0 14px; font-weight: 700; color: #eef1f5">{{ $en ? 'Company' : 'Entreprise' }}</p>
        <p style="margin: 0 0 10px"><a href="{{ $lp }}/blog" style="color: #9aa3b2">Blog</a></p>
        <p style="margin: 0 0 10px"><a href="{{ $home }}#equipe" style="color: #9aa3b2">{{ $en ? 'Team' : "L'équipe" }}</a></p>
        <p style="margin: 0"><a href="{{ $lp }}/contact" style="color: #9aa3b2">Contact</a></p>
      </nav>
      <div>
        <p style="margin: 0 0 14px; font-weight: 700; color: #eef1f5">{{ $en ? 'Get in touch' : 'Nous joindre' }}</p>
        <p style="margin: 0 0 10px"><a href="mailto:contact@qrmap.app">contact@qrmap.app</a></p>
        <p style="margin: 0"><a href="https://wa.me/237695249549">WhatsApp +237 695 249 549</a></p>
      </div>
    </div>
    <div style="margin-top: 48px; padding-top: 22px; border-top: 1px solid #1c212c; display: flex; flex-wrap: wrap; gap: 10px 24px; font-size: 14px">
      <span>© {{ date('Y') }} QRMap</span>
      <a href="{{ $en ? '/en/legal-notice' : '/mentions-legales' }}" style="color: #9aa3b2">{{ $en ? 'Legal notice' : 'Mentions légales' }}</a>
      <a href="{{ $en ? '/en/privacy' : '/confidentialite' }}" style="color: #9aa3b2">{{ $en ? 'Privacy policy' : 'Politique de confidentialité' }}</a>
    </div>
  </div>
</footer>

</div>
@stack('scripts')
</body>
</html>
