{{-- resources/views/vitrine.blade.php — page d'accueil (refonte décembre 2026) --}}
@extends('layouts.site')
@php
  $seoGraph = [\App\Support\Seo::service("Navigation intérieure par QR code", "Guidez vos visiteurs jusqu'à la bonne porte : un QR code à scanner, un plan interactif, un itinéraire pas à pas. Hôpitaux, administrations, campus, banques.", '/')];
@endphp

@section('title', "Navigation intérieure par QR code, sans application | QRMap")
@section('og_title', "QRMap — Le GPS s'arrête à l'entrée. QRMap commence là.")
@section('description', "Guidez vos visiteurs jusqu'à la bonne porte : un QR code à scanner, un plan interactif, un itinéraire pas à pas. Hôpitaux, administrations, campus, banques.")

@section('content')
<!-- HERO -->
<section id="top" style="position: relative; overflow: hidden; background: radial-gradient(900px 520px at 78% 30%, rgba(79,255,176,.10), transparent 70%), #0b0d12">
  <div aria-hidden="true" style="position: absolute; inset: 0; background-image: linear-gradient(#ffffff07 1px, transparent 1px), linear-gradient(90deg, #ffffff07 1px, transparent 1px); background-size: 56px 56px"></div>
  <div style="position: relative; max-width: 1240px; margin: 0 auto; padding: 96px 32px 110px; display: flex; flex-wrap: wrap; align-items: center; gap: 56px">
    <div style="flex: 999 1 520px; min-width: 0">
      <p style="margin: 0 0 28px; display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px; border: 1px solid #2a3a33; border-radius: 999px; font-size: 14px; font-weight: 600; color: #4fffb0; background: rgba(79,255,176,.06)">
        <span style="width: 7px; height: 7px; background: #4fffb0; transform: rotate(45deg); display: block"></span>Navigation intérieure · guide IA · sans application</p>
      <h1 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(40px, 4.4vw, 66px); line-height: 1.04; letter-spacing: -0.03em">Le GPS s'arrête à l'entrée.<br><span style="color: #4fffb0">QRMap commence là.</span></h1>
      <p style="margin: 28px 0 0; max-width: 560px; font-size: 20px; line-height: 1.55; color: #b4bcc9">Un QR code imprimé suffit. Vos visiteurs le scannent, choisissent leur destination et suivent l'itinéraire pas à pas jusqu'à la bonne porte, d'un étage à l'autre, sur n'importe quel smartphone.</p>
      <div style="display: flex; flex-wrap: wrap; gap: 14px; margin-top: 40px">
        <a href="https://qrmap.app/demo" style="display: inline-flex; align-items: center; gap: 10px; padding: 18px 28px; border-radius: 999px; background: #4fffb0; color: #0b0d12; font-weight: 700; font-size: 17px; box-shadow: 0 12px 40px rgba(79,255,176,.25)">Essayer sur un vrai plan
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="#parcours" style="display: inline-flex; align-items: center; gap: 10px; padding: 18px 26px; border-radius: 999px; border: 1px solid #343b49; color: #eef1f5; font-weight: 600; font-size: 17px">
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M8 5v14l11-7z"/></svg>Voir la démo en 30 s</a>
      </div>
      <ul style="list-style: none; margin: 44px 0 0; padding: 0; display: flex; flex-wrap: wrap; gap: 12px 28px; font-size: 15px; color: #9aa3b2">
        <li style="display: flex; align-items: center; gap: 8px"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Rien à installer</li>
        <li style="display: flex; align-items: center; gap: 8px"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Pensé pour les réseaux lents</li>
        <li style="display: flex; align-items: center; gap: 8px"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Multi-étages, portes, ascenseurs</li>
        <li style="display: flex; align-items: center; gap: 8px"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Guide IA à l'écrit ou à la voix</li>
      </ul>
    </div>

    <!-- Visuel : on scanne le QR code → le plan s'ouvre -->
    <div class="hero-visual" style="flex: 0 0 560px; max-width: none; margin: 0 auto; display: flex; align-items: center; gap: 0">
      <figure style="margin: 0; flex: 0 0 168px; display: flex; flex-direction: column; align-items: center; gap: 16px">
        <div class="glow" style="position: relative; overflow: hidden; width: 168px; height: 168px; padding: 16px; border-radius: 26px; background: #ffffff; box-shadow: 0 0 0 4px #4fffb0, 0 24px 60px rgba(0,0,0,.5), 0 0 60px rgba(79,255,176,.25)">
          <svg role="img" aria-label="QR code QRMap" viewBox="0 0 25 25" width="100%" height="100%" shape-rendering="crispEdges" style="display: block"><path fill="#0b0d12" d="M0 0h1v1h-1zM1 0h1v1h-1zM2 0h1v1h-1zM3 0h1v1h-1zM4 0h1v1h-1zM5 0h1v1h-1zM6 0h1v1h-1zM8 0h1v1h-1zM9 0h1v1h-1zM10 0h1v1h-1zM11 0h1v1h-1zM12 0h1v1h-1zM14 0h1v1h-1zM15 0h1v1h-1zM18 0h1v1h-1zM19 0h1v1h-1zM20 0h1v1h-1zM21 0h1v1h-1zM22 0h1v1h-1zM23 0h1v1h-1zM24 0h1v1h-1zM0 1h1v1h-1zM6 1h1v1h-1zM10 1h1v1h-1zM11 1h1v1h-1zM18 1h1v1h-1zM24 1h1v1h-1zM0 2h1v1h-1zM2 2h1v1h-1zM3 2h1v1h-1zM4 2h1v1h-1zM6 2h1v1h-1zM9 2h1v1h-1zM11 2h1v1h-1zM14 2h1v1h-1zM15 2h1v1h-1zM16 2h1v1h-1zM18 2h1v1h-1zM20 2h1v1h-1zM21 2h1v1h-1zM22 2h1v1h-1zM24 2h1v1h-1zM0 3h1v1h-1zM2 3h1v1h-1zM3 3h1v1h-1zM4 3h1v1h-1zM6 3h1v1h-1zM8 3h1v1h-1zM10 3h1v1h-1zM12 3h1v1h-1zM13 3h1v1h-1zM14 3h1v1h-1zM15 3h1v1h-1zM18 3h1v1h-1zM20 3h1v1h-1zM21 3h1v1h-1zM22 3h1v1h-1zM24 3h1v1h-1zM0 4h1v1h-1zM2 4h1v1h-1zM3 4h1v1h-1zM4 4h1v1h-1zM6 4h1v1h-1zM8 4h1v1h-1zM9 4h1v1h-1zM10 4h1v1h-1zM11 4h1v1h-1zM12 4h1v1h-1zM13 4h1v1h-1zM14 4h1v1h-1zM15 4h1v1h-1zM16 4h1v1h-1zM18 4h1v1h-1zM20 4h1v1h-1zM21 4h1v1h-1zM22 4h1v1h-1zM24 4h1v1h-1zM0 5h1v1h-1zM6 5h1v1h-1zM8 5h1v1h-1zM11 5h1v1h-1zM12 5h1v1h-1zM13 5h1v1h-1zM18 5h1v1h-1zM24 5h1v1h-1zM0 6h1v1h-1zM1 6h1v1h-1zM2 6h1v1h-1zM3 6h1v1h-1zM4 6h1v1h-1zM5 6h1v1h-1zM6 6h1v1h-1zM8 6h1v1h-1zM10 6h1v1h-1zM12 6h1v1h-1zM14 6h1v1h-1zM16 6h1v1h-1zM18 6h1v1h-1zM19 6h1v1h-1zM20 6h1v1h-1zM21 6h1v1h-1zM22 6h1v1h-1zM23 6h1v1h-1zM24 6h1v1h-1zM8 7h1v1h-1zM9 7h1v1h-1zM10 7h1v1h-1zM12 7h1v1h-1zM15 7h1v1h-1zM16 7h1v1h-1zM0 8h1v1h-1zM4 8h1v1h-1zM6 8h1v1h-1zM7 8h1v1h-1zM8 8h1v1h-1zM9 8h1v1h-1zM10 8h1v1h-1zM16 8h1v1h-1zM17 8h1v1h-1zM18 8h1v1h-1zM19 8h1v1h-1zM20 8h1v1h-1zM21 8h1v1h-1zM24 8h1v1h-1zM0 9h1v1h-1zM1 9h1v1h-1zM2 9h1v1h-1zM3 9h1v1h-1zM4 9h1v1h-1zM5 9h1v1h-1zM9 9h1v1h-1zM10 9h1v1h-1zM12 9h1v1h-1zM13 9h1v1h-1zM14 9h1v1h-1zM15 9h1v1h-1zM16 9h1v1h-1zM17 9h1v1h-1zM20 9h1v1h-1zM21 9h1v1h-1zM23 9h1v1h-1zM0 10h1v1h-1zM1 10h1v1h-1zM2 10h1v1h-1zM4 10h1v1h-1zM6 10h1v1h-1zM8 10h1v1h-1zM12 10h1v1h-1zM14 10h1v1h-1zM15 10h1v1h-1zM17 10h1v1h-1zM19 10h1v1h-1zM21 10h1v1h-1zM22 10h1v1h-1zM1 11h1v1h-1zM2 11h1v1h-1zM3 11h1v1h-1zM4 11h1v1h-1zM5 11h1v1h-1zM7 11h1v1h-1zM9 11h1v1h-1zM10 11h1v1h-1zM14 11h1v1h-1zM15 11h1v1h-1zM16 11h1v1h-1zM17 11h1v1h-1zM18 11h1v1h-1zM22 11h1v1h-1zM23 11h1v1h-1zM0 12h1v1h-1zM1 12h1v1h-1zM2 12h1v1h-1zM4 12h1v1h-1zM5 12h1v1h-1zM6 12h1v1h-1zM8 12h1v1h-1zM9 12h1v1h-1zM10 12h1v1h-1zM11 12h1v1h-1zM17 12h1v1h-1zM18 12h1v1h-1zM21 12h1v1h-1zM22 12h1v1h-1zM23 12h1v1h-1zM24 12h1v1h-1zM0 13h1v1h-1zM2 13h1v1h-1zM4 13h1v1h-1zM7 13h1v1h-1zM8 13h1v1h-1zM12 13h1v1h-1zM14 13h1v1h-1zM15 13h1v1h-1zM16 13h1v1h-1zM20 13h1v1h-1zM23 13h1v1h-1zM6 14h1v1h-1zM8 14h1v1h-1zM10 14h1v1h-1zM11 14h1v1h-1zM12 14h1v1h-1zM14 14h1v1h-1zM15 14h1v1h-1zM16 14h1v1h-1zM18 14h1v1h-1zM19 14h1v1h-1zM20 14h1v1h-1zM21 14h1v1h-1zM22 14h1v1h-1zM2 15h1v1h-1zM4 15h1v1h-1zM9 15h1v1h-1zM10 15h1v1h-1zM11 15h1v1h-1zM14 15h1v1h-1zM19 15h1v1h-1zM20 15h1v1h-1zM22 15h1v1h-1zM23 15h1v1h-1zM0 16h1v1h-1zM1 16h1v1h-1zM2 16h1v1h-1zM3 16h1v1h-1zM4 16h1v1h-1zM6 16h1v1h-1zM8 16h1v1h-1zM12 16h1v1h-1zM15 16h1v1h-1zM16 16h1v1h-1zM17 16h1v1h-1zM18 16h1v1h-1zM19 16h1v1h-1zM20 16h1v1h-1zM21 16h1v1h-1zM22 16h1v1h-1zM8 17h1v1h-1zM14 17h1v1h-1zM16 17h1v1h-1zM20 17h1v1h-1zM0 18h1v1h-1zM1 18h1v1h-1zM2 18h1v1h-1zM3 18h1v1h-1zM4 18h1v1h-1zM5 18h1v1h-1zM6 18h1v1h-1zM8 18h1v1h-1zM10 18h1v1h-1zM13 18h1v1h-1zM14 18h1v1h-1zM16 18h1v1h-1zM18 18h1v1h-1zM20 18h1v1h-1zM0 19h1v1h-1zM6 19h1v1h-1zM12 19h1v1h-1zM14 19h1v1h-1zM15 19h1v1h-1zM16 19h1v1h-1zM20 19h1v1h-1zM21 19h1v1h-1zM22 19h1v1h-1zM23 19h1v1h-1zM24 19h1v1h-1zM0 20h1v1h-1zM2 20h1v1h-1zM3 20h1v1h-1zM4 20h1v1h-1zM6 20h1v1h-1zM8 20h1v1h-1zM9 20h1v1h-1zM10 20h1v1h-1zM11 20h1v1h-1zM13 20h1v1h-1zM14 20h1v1h-1zM16 20h1v1h-1zM17 20h1v1h-1zM18 20h1v1h-1zM19 20h1v1h-1zM20 20h1v1h-1zM21 20h1v1h-1zM22 20h1v1h-1zM23 20h1v1h-1zM24 20h1v1h-1zM0 21h1v1h-1zM2 21h1v1h-1zM3 21h1v1h-1zM4 21h1v1h-1zM6 21h1v1h-1zM10 21h1v1h-1zM12 21h1v1h-1zM14 21h1v1h-1zM17 21h1v1h-1zM18 21h1v1h-1zM19 21h1v1h-1zM22 21h1v1h-1zM23 21h1v1h-1zM24 21h1v1h-1zM0 22h1v1h-1zM2 22h1v1h-1zM3 22h1v1h-1zM4 22h1v1h-1zM6 22h1v1h-1zM10 22h1v1h-1zM11 22h1v1h-1zM12 22h1v1h-1zM13 22h1v1h-1zM14 22h1v1h-1zM15 22h1v1h-1zM16 22h1v1h-1zM17 22h1v1h-1zM18 22h1v1h-1zM21 22h1v1h-1zM23 22h1v1h-1zM0 23h1v1h-1zM6 23h1v1h-1zM11 23h1v1h-1zM13 23h1v1h-1zM17 23h1v1h-1zM19 23h1v1h-1zM20 23h1v1h-1zM21 23h1v1h-1zM22 23h1v1h-1zM23 23h1v1h-1zM0 24h1v1h-1zM1 24h1v1h-1zM2 24h1v1h-1zM3 24h1v1h-1zM4 24h1v1h-1zM5 24h1v1h-1zM6 24h1v1h-1zM8 24h1v1h-1zM9 24h1v1h-1zM10 24h1v1h-1zM12 24h1v1h-1zM13 24h1v1h-1zM15 24h1v1h-1zM17 24h1v1h-1zM18 24h1v1h-1zM22 24h1v1h-1zM23 24h1v1h-1zM24 24h1v1h-1z"/></svg>
        </div>
        <figcaption style="text-align: center; font-size: 15px; line-height: 1.4; color: #b4bcc9"><strong style="display: block; color: #eef1f5; font-size: 16px">1. Le visiteur scanne</strong>le QR code collé à l'accueil</figcaption>
      </figure>

      <div aria-hidden="true" style="flex: 1 1 auto; min-width: 70px; display: flex; flex-direction: column; align-items: center; gap: 8px; margin-bottom: 52px">
        <svg width="100%" height="28" viewBox="0 0 100 28" preserveAspectRatio="none" style="display: block">
          <line class="flow" x1="4" y1="14" x2="84" y2="14" stroke="#4fffb0" stroke-width="4" stroke-linecap="round"/>
        </svg>
      </div>
      <svg aria-hidden="true" width="26" height="34" viewBox="0 0 26 34" style="flex: none; margin: 0 6px 52px -14px"><path d="M2 2l20 15L2 32" fill="none" stroke="#4fffb0" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/></svg>

      <figure style="margin: 0; flex: 0 0 270px; display: flex; flex-direction: column; align-items: center; gap: 16px">
        <div style="width: 270px; padding: 10px; border-radius: 44px; background: #1b1f29; box-shadow: 0 0 0 2px #2b3140, 0 40px 100px rgba(0,0,0,.6), 0 0 90px rgba(79,255,176,.12)">
          <div style="position: relative; overflow: hidden; border-radius: 34px">
            <img width="600" height="1221" fetchpriority="high" src="/images/vitrine/trajet-depart-fr.jpg" alt="Écran QRMap : le plan s'ouvre avec l'itinéraire, puis le guidage pas à pas jusqu'à l'arrivée" style="display: block; width: 100%; height: auto">
            <img class="scr" src="/images/vitrine/trajet-virage-fr.jpg" alt="" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; animation-delay: -12s">
            <img class="scr" src="/images/vitrine/trajet-etage-fr.jpg" alt="" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; animation-delay: -8s">
            <img class="scr" src="/images/vitrine/trajet-arrivee-fr.jpg" alt="" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; animation-delay: -4s">
          </div>
        </div>
        <figcaption style="text-align: center; font-size: 15px; line-height: 1.4; color: #b4bcc9"><strong style="display: block; color: #eef1f5; font-size: 16px">2. Le plan s'ouvre</strong>avec l'itinéraire jusqu'à la bonne porte</figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- PREUVES -->
<section aria-label="Repères" style="border-top: 1px solid #1c212c; border-bottom: 1px solid #1c212c; background: #0d1016">
  <div style="max-width: 1240px; margin: 0 auto; padding: 30px 32px; display: flex; flex-wrap: wrap; align-items: center; gap: 18px 44px; font-size: 15px; color: #9aa3b2">
    <p style="margin: 0; display: flex; align-items: center; gap: 10px"><span style="font-family: 'Space Grotesk', sans-serif; font-weight: 700; color: #eef1f5">Meta</span>Présenté au Global AI Developer Hackathon 2026</p>
    <p style="margin: 0; display: flex; align-items: center; gap: 10px"><span style="font-family: 'Space Grotesk', sans-serif; font-weight: 700; color: #eef1f5">CM</span>Conçu et développé à Yaoundé</p>
    <a href="#demo" style="margin-left: auto; padding: 10px 18px; border: 1px dashed #3a4a43; border-radius: 12px; font-weight: 600">Votre établissement ici ?</a>
  </div>
</section>

<!-- CONSTAT -->
<section style="background: #f4f6f3; color: #10141b">
  <div style="max-width: 1240px; margin: 0 auto; padding: 110px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #0f7a3a"><span style="width: 8px; height: 8px; background: #0f7a3a; transform: rotate(45deg); display: block"></span>Le constat</p>
    <h2 style="margin: 0; max-width: 820px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(34px, 3.8vw, 54px); line-height: 1.08; letter-spacing: -0.025em">Dans un grand bâtiment, chaque visiteur perdu coûte à quelqu'un.</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr)); gap: 20px; margin-top: 56px">
      <div style="padding: 32px; border-radius: 24px; background: #ffffff; border: 1px solid #e1e6df">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-size: 22px; font-weight: 700">Le patient arrive en retard</p>
        <p style="margin: 12px 0 0; font-size: 17px; line-height: 1.55; color: #4a5260">Il cherche la radiologie entre deux bâtiments et trois étages. Le rendez-vous glisse, le service prend du retard.</p>
      </div>
      <div style="padding: 32px; border-radius: 24px; background: #ffffff; border: 1px solid #e1e6df">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-size: 22px; font-weight: 700">L'accueil répète la même phrase</p>
        <p style="margin: 12px 0 0; font-size: 17px; line-height: 1.55; color: #4a5260">« Au fond du couloir, puis à gauche. » Toute la journée, au lieu de s'occuper des vraies demandes.</p>
      </div>
      <div style="padding: 32px; border-radius: 24px; background: #ffffff; border: 1px solid #e1e6df">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-size: 22px; font-weight: 700">Les panneaux ont un service de retard</p>
        <p style="margin: 12px 0 0; font-size: 17px; line-height: 1.55; color: #4a5260">Un service déménage, des travaux ferment un couloir : la signalétique imprimée, elle, ne bouge pas.</p>
      </div>
    </div>
  </div>
</section>

<!-- AVANT / APRÈS -->
<section style="background: #0b0d12">
  <div style="max-width: 1240px; margin: 0 auto; padding: 120px 32px; display: flex; flex-wrap: wrap; align-items: center; gap: 64px">
    <div style="flex: 1 1 420px; min-width: 0">
      <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0"><span style="width: 8px; height: 8px; background: #4fffb0; transform: rotate(45deg); display: block"></span>Nouveau</p>
      <h2 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(34px, 3.8vw, 54px); line-height: 1.08; letter-spacing: -0.025em">La carte prend<br><span style="color: #4fffb0">tout l'écran.</span></h2>
      <p style="margin: 24px 0 0; font-size: 19px; line-height: 1.6; color: #b4bcc9">Avant, un petit plan coincé dans la page. Maintenant, une vraie carte qu'on manipule au doigt, comme une application de cartographie.</p>
      <ul style="list-style: none; margin: 36px 0 0; padding: 0; display: flex; flex-direction: column; gap: 18px; font-size: 17px">
        <li style="display: flex; gap: 14px"><span style="flex: none; width: 30px; height: 30px; border-radius: 9px; background: rgba(79,255,176,.12); color: #4fffb0; display: grid; place-items: center; font-weight: 700; font-size: 14px">1</span><span><strong style="color: #eef1f5">La caméra suit</strong><span style="color: #9aa3b2"> : chaque virage est cadré automatiquement.</span></span></li>
        <li style="display: flex; gap: 14px"><span style="flex: none; width: 30px; height: 30px; border-radius: 9px; background: rgba(79,255,176,.12); color: #4fffb0; display: grid; place-items: center; font-weight: 700; font-size: 14px">2</span><span><strong style="color: #eef1f5">Glisser, pincer, zoomer</strong><span style="color: #9aa3b2"> : fluide, avec inertie.</span></span></li>
        <li style="display: flex; gap: 14px"><span style="flex: none; width: 30px; height: 30px; border-radius: 9px; background: rgba(79,255,176,.12); color: #4fffb0; display: grid; place-items: center; font-weight: 700; font-size: 14px">3</span><span><strong style="color: #eef1f5">Vue d'ensemble</strong><span style="color: #9aa3b2"> : tout l'itinéraire en un geste.</span></span></li>
      </ul>
    </div>
    <div style="flex: 1 1 480px; min-width: 0; display: flex; justify-content: center; align-items: flex-end; gap: 28px">
      <figure style="margin: 0; width: 210px; opacity: .55">
        <div style="padding: 8px; border-radius: 34px; background: #1b1f29; box-shadow: 0 0 0 2px #2b3140"><img width="600" height="1221" loading="lazy" decoding="async" src="/images/vitrine/avant.jpg" alt="Ancienne interface : petit plan dans la page" style="display: block; width: 100%; height: auto; border-radius: 27px; filter: grayscale(.6)"></div>
        <figcaption style="margin-top: 16px; text-align: center; font-size: 14px; font-weight: 700; letter-spacing: .14em; color: #9aa3b2">AVANT</figcaption>
      </figure>
      <figure style="margin: 0; width: 280px">
        <div style="padding: 10px; border-radius: 44px; background: #1b1f29; box-shadow: 0 0 0 2px #2b3140, 0 30px 80px rgba(0,0,0,.6), 0 0 80px rgba(79,255,176,.14)"><img width="600" height="1221" loading="lazy" decoding="async" src="/images/vitrine/trajet-depart-fr.jpg" alt="Nouvelle interface : carte en plein écran" style="display: block; width: 100%; height: auto; border-radius: 34px"></div>
        <figcaption style="margin-top: 16px; text-align: center; font-size: 14px; font-weight: 700; letter-spacing: .14em; color: #4fffb0">MAINTENANT</figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- PARCOURS -->
<section id="parcours" style="background: #0d1016; border-top: 1px solid #1c212c">
  <div style="max-width: 1240px; margin: 0 auto; padding: 120px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0"><span style="width: 8px; height: 8px; background: #4fffb0; transform: rotate(45deg); display: block"></span>Le parcours du visiteur</p>
    <h2 style="margin: 0; max-width: 760px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(34px, 3.8vw, 54px); line-height: 1.08; letter-spacing: -0.025em">Du QR code à la bonne porte, en quatre gestes.</h2>
    <div style="position: relative; margin-top: 72px">
      <div aria-hidden="true" style="position: absolute; left: 6%; right: 6%; top: 21px; height: 4px; border-radius: 2px; background: repeating-linear-gradient(90deg, #4fffb0 0 14px, transparent 14px 26px); opacity: .7"></div>
      <ol style="list-style: none; margin: 0; padding: 0; position: relative; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(230px, 100%), 1fr)); gap: 32px">
        <li style="display: flex; flex-direction: column; align-items: center; text-align: center">
          <span style="width: 46px; height: 46px; border-radius: 50%; background: #4fffb0; color: #0b0d12; display: grid; place-items: center; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 18px; box-shadow: 0 0 0 8px #0d1016">1</span>
          <div style="margin-top: 28px; width: 210px; padding: 8px; border-radius: 34px; background: #1b1f29; box-shadow: 0 0 0 2px #2b3140"><img width="600" height="1221" loading="lazy" decoding="async" src="/images/vitrine/trajet-depart-fr.jpg" alt="Plan ouvert après le scan" style="display: block; width: 100%; height: auto; border-radius: 27px"></div>
          <p style="margin: 24px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">Scanner</p>
          <p style="margin: 8px 0 0; max-width: 240px; font-size: 16px; line-height: 1.5; color: #9aa3b2">L'appareil photo suffit. Le plan s'ouvre, sans téléchargement.</p>
        </li>
        <li style="display: flex; flex-direction: column; align-items: center; text-align: center">
          <span style="width: 46px; height: 46px; border-radius: 50%; background: #4fffb0; color: #0b0d12; display: grid; place-items: center; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 18px; box-shadow: 0 0 0 8px #0d1016">2</span>
          <div style="margin-top: 28px; width: 210px; padding: 8px; border-radius: 34px; background: #1b1f29; box-shadow: 0 0 0 2px #2b3140"><img width="600" height="1221" loading="lazy" decoding="async" src="/images/vitrine/trajet-virage-fr.jpg" alt="Instruction : prenez à droite, la carte zoome sur le virage" style="display: block; width: 100%; height: auto; border-radius: 27px"></div>
          <p style="margin: 24px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">Suivre</p>
          <p style="margin: 8px 0 0; max-width: 240px; font-size: 16px; line-height: 1.5; color: #9aa3b2">« Prenez à droite. » La carte se cale sur chaque virage, avec guidage vocal.</p>
        </li>
        <li style="display: flex; flex-direction: column; align-items: center; text-align: center">
          <span style="width: 46px; height: 46px; border-radius: 50%; background: #4fffb0; color: #0b0d12; display: grid; place-items: center; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 18px; box-shadow: 0 0 0 8px #0d1016">3</span>
          <div style="margin-top: 28px; width: 210px; padding: 8px; border-radius: 34px; background: #1b1f29; box-shadow: 0 0 0 2px #2b3140"><img width="600" height="1221" loading="lazy" decoding="async" src="/images/vitrine/trajet-etage-fr.jpg" alt="Instruction : prenez l'ascenseur jusqu'au 1er étage" style="display: block; width: 100%; height: auto; border-radius: 27px"></div>
          <p style="margin: 24px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">Changer d'étage</p>
          <p style="margin: 8px 0 0; max-width: 240px; font-size: 16px; line-height: 1.5; color: #9aa3b2">Ascenseur ou escalier : le plan bascule seul au bon niveau.</p>
        </li>
        <li style="display: flex; flex-direction: column; align-items: center; text-align: center">
          <span style="width: 46px; height: 46px; border-radius: 50%; background: #0b0d12; color: #4fffb0; border: 3px solid #4fffb0; box-sizing: border-box; display: grid; place-items: center; box-shadow: 0 0 0 8px #0d1016"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg></span>
          <div style="margin-top: 28px; width: 210px; padding: 8px; border-radius: 34px; background: #1b1f29; box-shadow: 0 0 0 2px #2b3140, 0 0 60px rgba(79,255,176,.15)"><img width="600" height="1221" loading="lazy" decoding="async" src="/images/vitrine/trajet-arrivee-fr.jpg" alt="Vous êtes arrivé : la maternité est devant vous" style="display: block; width: 100%; height: auto; border-radius: 27px"></div>
          <p style="margin: 24px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">Arriver</p>
          <p style="margin: 8px 0 0; max-width: 240px; font-size: 16px; line-height: 1.5; color: #9aa3b2">Devant la bonne porte. Pas devant le mur d'à côté.</p>
        </li>
      </ol>
    </div>
  </div>
</section>

<!-- GUIDE IA -->
<section id="ia" style="position: relative; overflow: hidden; background: radial-gradient(800px 500px at 15% 40%, rgba(79,255,176,.09), transparent 70%), #0b0d12; border-top: 1px solid #1c212c">
  <div style="max-width: 1240px; margin: 0 auto; padding: 120px 32px; display: flex; flex-wrap: wrap-reverse; align-items: center; gap: 64px">

    <!-- Conversation -->
    <div style="flex: 1 1 420px; min-width: 0; max-width: 480px; margin: 0 auto; padding: 22px; border-radius: 32px; background: #121722; border: 1px solid #252c3a; box-shadow: 0 40px 100px rgba(0,0,0,.5)">
      <div style="display: flex; align-items: center; gap: 12px; padding-bottom: 18px; border-bottom: 1px solid #252c3a">
        <span style="width: 40px; height: 40px; border-radius: 12px; background: rgba(79,255,176,.12); display: grid; place-items: center"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.8 4.6L18.5 9l-4.7 1.6L12 15l-1.8-4.4L5.5 9l4.7-1.4z"/><path d="M19 15l.8 2 2 .8-2 .7-.8 2-.8-2-2-.7 2-.8z"/></svg></span>
        <div><p style="margin: 0; font-size: 16px; font-weight: 700">Guide QRMap</p><p style="margin: 2px 0 0; font-size: 13px; color: #9aa3b2">Hôpital · Rez-de-chaussée, hall d'accueil</p></div>
      </div>
      <div style="display: flex; flex-direction: column; gap: 14px; padding: 22px 0">
        <p style="margin: 0; align-self: flex-end; max-width: 78%; padding: 12px 16px; border-radius: 18px 18px 4px 18px; background: #4fffb0; color: #0b0d12; font-size: 15px; font-weight: 500">Où se trouve la maternité ?</p>
        <div style="align-self: flex-start; max-width: 88%; padding: 14px 16px; border-radius: 18px 18px 18px 4px; background: #1b2230; font-size: 15px; line-height: 1.5; color: #dfe4ec">
          La maternité est au 1er étage. Prenez l'ascenseur sur votre droite, puis suivez le couloir jusqu'au bout : c'est la dernière porte à gauche.
          <a href="#parcours" style="margin-top: 12px; display: inline-flex; align-items: center; gap: 8px; padding: 9px 14px; border-radius: 999px; background: rgba(79,255,176,.14); font-size: 14px; font-weight: 700">Suivre sur le plan
            <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </div>
        <p style="margin: 0; align-self: flex-end; max-width: 78%; padding: 12px 16px; border-radius: 18px 18px 4px 18px; background: #4fffb0; color: #0b0d12; font-size: 15px; font-weight: 500; display: flex; align-items: center; gap: 8px"><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 3a3 3 0 0 0-3 3v6a3 3 0 0 0 6 0V6a3 3 0 0 0-3-3zM5 11a7 7 0 0 0 14 0M12 18v3"/></svg>Et les toilettes les plus proches ?</p>
      </div>
      <div style="display: flex; align-items: center; gap: 10px; padding: 8px 8px 8px 18px; border-radius: 999px; background: #0b0d12; border: 1px solid #252c3a">
        <label for="iaQ" style="position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0)">Votre question</label>
        <input id="iaQ" placeholder="Posez votre question…" style="flex: 1; min-width: 0; border: 0; background: transparent; color: #eef1f5; font: inherit; font-size: 15px; outline: none">
        <button aria-label="Parler" style="width: 44px; height: 44px; border: 0; border-radius: 50%; background: #4fffb0; color: #0b0d12; display: grid; place-items: center; cursor: pointer"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 3a3 3 0 0 0-3 3v6a3 3 0 0 0 6 0V6a3 3 0 0 0-3-3zM5 11a7 7 0 0 0 14 0M12 18v3"/></svg></button>
      </div>
    </div>

    <div style="flex: 999 1 460px; min-width: 0">
      <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0"><span style="width: 8px; height: 8px; background: #4fffb0; transform: rotate(45deg); display: block"></span>Guide IA</p>
      <h2 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(34px, 3.8vw, 54px); line-height: 1.08; letter-spacing: -0.025em">Posez la question.<br><span style="color: #4fffb0">L'IA vous y conduit.</span></h2>
      <p style="margin: 24px 0 0; max-width: 560px; font-size: 19px; line-height: 1.6; color: #b4bcc9">Plus besoin de connaître le nom exact du service. Le visiteur écrit ou parle, en français ou en anglais. Le guide IA connaît le plan du bâtiment, répond simplement et lance l'itinéraire pas à pas.</p>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(200px, 100%), 1fr)); gap: 16px; margin-top: 36px">
        <div style="padding: 20px; border-radius: 18px; background: #121722; border: 1px solid #252c3a">
          <p style="margin: 0; font-size: 17px; font-weight: 700">À l'écrit ou à la voix</p>
          <p style="margin: 6px 0 0; font-size: 15px; line-height: 1.5; color: #9aa3b2">Utile pour les personnes âgées ou peu à l'aise avec l'écrit.</p>
        </div>
        <div style="padding: 20px; border-radius: 18px; background: #121722; border: 1px solid #252c3a">
          <p style="margin: 0; font-size: 17px; font-weight: 700">Réponses lues à voix haute</p>
          <p style="margin: 6px 0 0; font-size: 15px; line-height: 1.5; color: #9aa3b2">On écoute en marchant, les yeux sur le couloir.</p>
        </div>
        <div style="padding: 20px; border-radius: 18px; background: #121722; border: 1px solid #252c3a">
          <p style="margin: 0; font-size: 17px; font-weight: 700">Relié à la carte</p>
          <p style="margin: 6px 0 0; font-size: 15px; line-height: 1.5; color: #9aa3b2">Un bouton « Suivre sur le plan » démarre le guidage.</p>
        </div>
      </div>
      <div style="margin-top: 28px; display: flex; gap: 16px; align-items: flex-start; padding: 22px; border-radius: 18px; border: 1px dashed #3a4a43">
        <svg aria-hidden="true" style="flex: none; margin-top: 2px" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/></svg>
        <p style="margin: 0; font-size: 16px; line-height: 1.55; color: #b4bcc9"><strong style="color: #eef1f5">Côté gestionnaire aussi.</strong> Une photo ou un PDF de vos plans suffit : l'IA repère les pièces et les couloirs et prépare la carte numérique, que notre équipe vérifie avant la mise en ligne.</p>
      </div>
    </div>
  </div>
</section>

<!-- GESTIONNAIRES -->
<section id="gestion" style="background: #f4f6f3; color: #10141b">
  <div style="max-width: 1240px; margin: 0 auto; padding: 120px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #0f7a3a"><span style="width: 8px; height: 8px; background: #0f7a3a; transform: rotate(45deg); display: block"></span>Pour les gestionnaires</p>
    <h2 style="margin: 0; max-width: 860px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(34px, 3.8vw, 54px); line-height: 1.08; letter-spacing: -0.025em">Aucun capteur, aucun câble. Tout se pilote à distance.</h2>

    <ol style="list-style: none; margin: 56px 0 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 20px">
      <li style="padding: 30px; border-radius: 24px; background: #10141b; color: #eef1f5">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 44px; color: #4fffb0">01</p>
        <p style="margin: 14px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 21px">On cartographie</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.55; color: #b4bcc9">Une photo ou un PDF de vos plans suffit : l'IA repère pièces et couloirs, nous vérifions.</p>
      </li>
      <li style="padding: 30px; border-radius: 24px; background: #10141b; color: #eef1f5">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 44px; color: #4fffb0">02</p>
        <p style="margin: 14px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 21px">On pose les QR codes</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.55; color: #b4bcc9">Imprimés et placés aux entrées, halls et paliers. Aucun matériel spécifique.</p>
      </li>
      <li style="padding: 30px; border-radius: 24px; background: #10141b; color: #eef1f5">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 44px; color: #4fffb0">03</p>
        <p style="margin: 14px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 21px">Vos visiteurs s'orientent</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.55; color: #b4bcc9">Mise en service en quelques jours à quelques semaines selon la taille du site.</p>
      </li>
    </ol>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 36px 40px; margin-top: 72px">
      <div>
        <svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#0f7a3a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>
        <p style="margin: 14px 0 0; font-size: 19px; font-weight: 700">Plan modifié en un clic</p>
        <p style="margin: 8px 0 0; font-size: 16px; line-height: 1.55; color: #4a5260">Un service déménage ? On met à jour le plan. Les QR codes déjà collés restent valables.</p>
      </div>
      <div>
        <svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#0f7a3a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>
        <p style="margin: 14px 0 0; font-size: 19px; font-weight: 700">Statistiques de scans</p>
        <p style="margin: 8px 0 0; font-size: 16px; line-height: 1.55; color: #4a5260">Quels QR codes servent le plus, quelles destinations sont les plus cherchées.</p>
      </div>
      <div>
        <svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#0f7a3a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V8l6-4 6 4v13M15 21V11l6 3v7M3 21h18M8 12h2M8 16h2"/></svg>
        <p style="margin: 14px 0 0; font-size: 19px; font-weight: 700">Plusieurs bâtiments, un seul espace</p>
        <p style="margin: 8px 0 0; font-size: 16px; line-height: 1.55; color: #4a5260">Un hôpital, un campus ou un réseau d'agences, gérés au même endroit.</p>
      </div>
      <div>
        <svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#0f7a3a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v17M3 21h18M15 12h.01"/></svg>
        <p style="margin: 14px 0 0; font-size: 19px; font-weight: 700">L'itinéraire respecte le bâtiment</p>
        <p style="margin: 8px 0 0; font-size: 16px; line-height: 1.55; color: #4a5260">Il passe par les vraies portes, choisit la porte principale pour sortir et ne traverse jamais un mur.</p>
      </div>
    </div>

    <ul aria-label="Secteurs" style="list-style: none; margin: 72px 0 0; padding: 0; display: flex; flex-wrap: wrap; gap: 12px">
      <li style="padding: 12px 20px; border-radius: 999px; background: #ffffff; border: 1px solid #d6ddd3; font-size: 16px; font-weight: 600">Hôpitaux &amp; cliniques</li>
      <li style="padding: 12px 20px; border-radius: 999px; background: #ffffff; border: 1px solid #d6ddd3; font-size: 16px; font-weight: 600">Administrations</li>
      <li style="padding: 12px 20px; border-radius: 999px; background: #ffffff; border: 1px solid #d6ddd3; font-size: 16px; font-weight: 600">Banques</li>
      <li style="padding: 12px 20px; border-radius: 999px; background: #ffffff; border: 1px solid #d6ddd3; font-size: 16px; font-weight: 600">Universités</li>
      <li style="padding: 12px 20px; border-radius: 999px; background: #ffffff; border: 1px solid #d6ddd3; font-size: 16px; font-weight: 600">Centres commerciaux</li>
      <li style="padding: 12px 20px; border-radius: 999px; background: #ffffff; border: 1px solid #d6ddd3; font-size: 16px; font-weight: 600">Salons &amp; événements</li>
    </ul>
  </div>
</section>

<!-- SIMULATEUR -->
<section id="simulateur" style="background: #0d1016; border-top: 1px solid #1c212c">
  <div style="max-width: 1240px; margin: 0 auto; padding: 120px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0"><span style="width: 8px; height: 8px; background: #4fffb0; transform: rotate(45deg); display: block"></span>Simulateur</p>
    <h2 style="margin: 0; max-width: 820px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(34px, 3.8vw, 54px); line-height: 1.08; letter-spacing: -0.025em">Combien vous coûte l'orientation <span style="color: #4fffb0">aujourd'hui ?</span></h2>
    <p style="margin: 22px 0 0; max-width: 680px; font-size: 19px; line-height: 1.6; color: #b4bcc9">Décrivez votre bâtiment : le simulateur estime le temps que votre accueil passe à indiquer le chemin, la formule QRMap adaptée et le délai pour la rentabiliser. Toutes les hypothèses sont visibles et modifiables.</p>

    <div style="display: flex; flex-wrap: wrap; gap: 28px; margin-top: 56px; align-items: flex-start">
      <!-- Paramètres -->
      <div style="flex: 1 1 400px; min-width: 0; padding: 30px; border-radius: 28px; background: #121722; border: 1px solid #252c3a; display: flex; flex-direction: column; gap: 26px">
        <div>
          <label for="simType" style="display: block; font-size: 15px; font-weight: 600; color: #dfe4ec">Type de bâtiment</label>
          <select id="simType" data-k="type" style="margin-top: 10px; width: 100%; padding: 14px 16px; border-radius: 14px; border: 1px solid #343b49; background: #0b0d12; color: #eef1f5; font: inherit; font-size: 16px">
            <option value="hopital">Hôpital ou clinique</option>
            <option value="admin">Administration ou ministère</option>
            <option value="banque">Agence bancaire</option>
            <option value="campus">Université ou campus</option>
            <option value="mall">Centre commercial</option>
          </select>
        </div>
          <div>
            <label for="simFloors" style="display: flex; justify-content: space-between; gap: 12px; font-size: 15px; font-weight: 600; color: #dfe4ec"><span>Étages ou niveaux</span><span style="color: #4fffb0; font-weight: 700; white-space: nowrap"><span data-out="floorsLabel"></span></span></label>
            <input id="simFloors" type="range" min="1" max="12" step="1" value="3" data-k="floors" style="width: 100%; margin-top: 10px; accent-color: #4fffb0; cursor: pointer">
          </div>
          <div>
            <label for="simRooms" style="display: flex; justify-content: space-between; gap: 12px; font-size: 15px; font-weight: 600; color: #dfe4ec"><span>Destinations (services, bureaux, salles)</span><span style="color: #4fffb0; font-weight: 700; white-space: nowrap"><span data-out="roomsLabel"></span></span></label>
            <input id="simRooms" type="range" min="5" max="150" step="5" value="25" data-k="rooms" style="width: 100%; margin-top: 10px; accent-color: #4fffb0; cursor: pointer">
          </div>
          <div>
            <label for="simVisitors" style="display: flex; justify-content: space-between; gap: 12px; font-size: 15px; font-weight: 600; color: #dfe4ec"><span>Visiteurs par jour</span><span style="color: #4fffb0; font-weight: 700; white-space: nowrap"><span data-out="visitorsLabel"></span></span></label>
            <input id="simVisitors" type="range" min="50" max="5000" step="50" value="800" data-k="visitors" style="width: 100%; margin-top: 10px; accent-color: #4fffb0; cursor: pointer">
          </div>
          <div>
            <label for="simChanges" style="display: flex; justify-content: space-between; gap: 12px; font-size: 15px; font-weight: 600; color: #dfe4ec"><span>Changements de plan par an</span><span style="color: #4fffb0; font-weight: 700; white-space: nowrap"><span data-out="changesLabel"></span></span></label>
            <input id="simChanges" type="range" min="0" max="30" step="1" value="10" data-k="changes" style="width: 100%; margin-top: 10px; accent-color: #4fffb0; cursor: pointer"><p style="margin: 6px 0 0; font-size: 13px; color: #8f99a8">Déménagement de service, travaux, nouveau bureau…</p>
          </div>

        <div style="padding-top: 22px; border-top: 1px solid #252c3a; display: flex; flex-direction: column; gap: 22px">
          <p style="margin: 0; font-size: 13px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #8f99a8">Hypothèses — ajustez-les à votre réalité</p>
          <div>
            <label for="simPct" style="display: flex; justify-content: space-between; gap: 12px; font-size: 15px; font-weight: 600; color: #dfe4ec"><span>Visiteurs qui demandent leur chemin</span><span style="color: #4fffb0; font-weight: 700; white-space: nowrap"><span data-out="pctLabel"></span></span></label>
            <input id="simPct" type="range" min="5" max="60" step="5" value="30" data-k="pct" style="width: 100%; margin-top: 10px; accent-color: #4fffb0; cursor: pointer">
          </div>
          <div>
            <label for="simMin" style="display: flex; justify-content: space-between; gap: 12px; font-size: 15px; font-weight: 600; color: #dfe4ec"><span>Temps de l'accueil par demande</span><span style="color: #4fffb0; font-weight: 700; white-space: nowrap"><span data-out="minutesLabel"></span></span></label>
            <input id="simMin" type="range" min="0.5" max="5" step="0.5" value="1.5" data-k="minutes" style="width: 100%; margin-top: 10px; accent-color: #4fffb0; cursor: pointer">
          </div>
          <div>
            <label for="simCost" style="display: flex; justify-content: space-between; gap: 12px; font-size: 15px; font-weight: 600; color: #dfe4ec"><span>Coût horaire du personnel d'accueil</span><span style="color: #4fffb0; font-weight: 700; white-space: nowrap"><span data-out="hourlyLabel"></span></span></label>
            <input id="simCost" type="range" min="500" max="5000" step="250" value="1000" data-k="hourly" style="width: 100%; margin-top: 10px; accent-color: #4fffb0; cursor: pointer"><p style="margin: 6px 0 0; font-size: 13px; color: #8f99a8">Salaire chargé divisé par les heures travaillées.</p>
          </div>
        </div>
        <label for="simSign" style="display: flex; gap: 14px; align-items: flex-start; padding: 18px; border-radius: 16px; background: #0b0d12; border: 1px solid #343b49; cursor: pointer">
          <input id="simSign" type="checkbox" checked data-k="sign" style="width: 22px; height: 22px; margin: 0; accent-color: #4fffb0; flex: none">
          <span style="font-size: 15px; line-height: 1.5; color: #b4bcc9"><strong style="display: block; color: #eef1f5">Inclure la signalétique physique</strong>Supports de QR codes, plan d'accueil imprimé et fléchage essentiel, posés par notre équipe. <a href="/signaletique" style="color: #4fffb0; font-weight: 600">Découvrir le service →</a></span>
        </label>
      </div>

      <!-- Résultats -->
      <div style="flex: 1 1 440px; min-width: 0; display: flex; flex-direction: column; gap: 18px">
        <div style="padding: 30px; border-radius: 28px; background: radial-gradient(500px 260px at 100% 0%, rgba(79,255,176,.16), transparent 70%), #10141b; border: 1px solid #2a3a33">
          <p style="margin: 0; font-size: 14px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #4fffb0">Temps d'accueil libéré</p>
          <p style="margin: 10px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 56px; line-height: 1; letter-spacing: -0.03em"><span data-out="hoursMonth"></span> <span style="font-size: 24px; color: #b4bcc9">heures / mois</span></p>
          <p style="margin: 12px 0 0; font-size: 17px; color: #b4bcc9">soit <strong style="color: #eef1f5"><span data-out="valueYear"></span></strong> par an, plus <strong style="color: #eef1f5"><span data-out="reprintYear"></span></strong> de réimpressions évitées.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(200px, 100%), 1fr)); gap: 18px">
          <div style="padding: 24px; border-radius: 22px; background: #121722; border: 1px solid #252c3a">
            <p style="margin: 0; font-size: 14px; color: #9aa3b2">Formule recommandée</p>
            <p style="margin: 6px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 26px; color: #4fffb0"><span data-out="planName"></span></p>
            <p style="margin: 10px 0 0; font-size: 14px; line-height: 1.55; color: #b4bcc9"><span data-out="qrCount"></span> QR codes conseillés · <span data-out="planWhy"></span></p>
          </div>
          <div style="padding: 24px; border-radius: 22px; background: #121722; border: 1px solid #252c3a">
            <p style="margin: 0; font-size: 14px; color: #9aa3b2">Rentabilisé en</p>
            <p style="margin: 6px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 26px"><span data-out="payback"></span></p>
            <p style="margin: 10px 0 0; font-size: 14px; line-height: 1.55; color: #b4bcc9"><span data-out="paybackNote"></span></p>
          </div>
        </div>

        <div style="padding: 24px; border-radius: 22px; background: #121722; border: 1px solid #252c3a">
          <p style="margin: 0 0 14px; font-size: 14px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #8f99a8">Votre estimation</p>
          <div style="display: flex; justify-content: space-between; gap: 16px; padding: 10px 0; border-bottom: 1px solid #252c3a; font-size: 16px"><span style="color: #b4bcc9">Mise en place <span data-out="planName"></span></span><strong><span data-out="install"></span></strong></div>
          <div style="display: flex; justify-content: space-between; gap: 16px; padding: 10px 0; border-bottom: 1px solid #252c3a; font-size: 16px"><span style="color: #b4bcc9">Abonnement annuel</span><strong><span data-out="annual"></span></strong></div>
          <div data-show="sign">
            <div style="display: flex; justify-content: space-between; gap: 16px; padding: 10px 0; border-bottom: 1px solid #252c3a; font-size: 16px"><span style="color: #b4bcc9">Signalétique physique (<span data-out="qrCount"></span> supports + plan d'accueil)</span><strong>Sur devis</strong></div>
          </div>
          <div style="display: flex; justify-content: space-between; gap: 16px; padding: 14px 0 0; font-size: 17px"><span style="color: #eef1f5; font-weight: 600">Gain net estimé la 1re année</span><strong data-out="netYear1" data-color="netColor"></strong></div>
        </div>

        <a href="/contact?sujet=diagnostic" data-href="mailto" style="display: flex; justify-content: center; align-items: center; gap: 10px; padding: 20px 28px; border-radius: 999px; background: #4fffb0; color: #0b0d12; font-weight: 700; font-size: 17px; text-align: center">Recevoir mon diagnostic personnalisé
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #8f99a8">Estimation indicative, hors taxes. Calcul : visiteurs × part qui demande son chemin × temps par demande, sur 26 jours ouvrés, valorisé au coût horaire indiqué ; réimpressions évitées à 20 000 FCFA par changement. Le devis définitif est établi après visite du bâtiment.</p>
      </div>
    </div>
  </div>
</section>

<!-- DEMANDE DE DÉMO -->
<section id="demo" style="background: #0b0d12">
  <div style="max-width: 1240px; margin: 0 auto; padding: 120px 32px">
    <div style="position: relative; overflow: hidden; border-radius: 36px; border: 1px solid #2a3a33; background: radial-gradient(700px 400px at 90% 0%, rgba(79,255,176,.14), transparent 70%), #10141b; padding: 64px; display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start">
      <div style="flex: 999 1 460px; min-width: 0">
        <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0"><span style="width: 8px; height: 8px; background: #4fffb0; transform: rotate(45deg); display: block"></span>Démo gratuite</p>
        <h2 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(34px, 3.8vw, 54px); line-height: 1.08; letter-spacing: -0.025em">Voyez QRMap sur un bâtiment<br><span style="color: #4fffb0">comme le vôtre.</span></h2>
        <p style="margin: 24px 0 0; max-width: 520px; font-size: 19px; line-height: 1.6; color: #b4bcc9">En 30 minutes, nous vous montrons le parcours complet d'un visiteur, le guide IA et l'espace de gestion, puis nous regardons ensemble ce que demanderait votre site.</p>
        <div style="display: flex; flex-wrap: wrap; gap: 14px; margin-top: 36px">
          <a href="/contact?sujet=demo" style="padding: 18px 28px; border-radius: 999px; background: #4fffb0; color: #0b0d12; font-weight: 700; font-size: 17px">Demander une démo</a>
          <a href="https://wa.me/237695249549" style="display: inline-flex; align-items: center; gap: 10px; padding: 18px 26px; border-radius: 999px; border: 1px solid #343b49; color: #eef1f5; font-weight: 600; font-size: 17px">WhatsApp +237 695 249 549</a>
        </div>
      </div>
      <ul style="flex: 1 1 340px; min-width: 0; list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 14px">
        <li style="display: flex; gap: 14px; padding: 20px 22px; border-radius: 18px; background: #151a23; font-size: 17px"><svg aria-hidden="true" style="flex: none; margin-top: 2px" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>En visio ou sur place à Yaoundé</li>
        <li style="display: flex; gap: 14px; padding: 20px 22px; border-radius: 18px; background: #151a23; font-size: 17px"><svg aria-hidden="true" style="flex: none; margin-top: 2px" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Un vrai parcours : hôpital multi-étages, bureaux</li>
        <li style="display: flex; gap: 14px; padding: 20px 22px; border-radius: 18px; background: #151a23; font-size: 17px"><svg aria-hidden="true" style="flex: none; margin-top: 2px" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Le guide IA et l'espace de gestion en direct</li>
        <li style="display: flex; gap: 14px; padding: 20px 22px; border-radius: 18px; background: #151a23; font-size: 17px"><svg aria-hidden="true" style="flex: none; margin-top: 2px" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Une proposition adaptée à votre site</li>
      </ul>
    </div>
  </div>
</section>

<!-- ÉQUIPE -->
<section id="equipe" style="background: #0d1016; border-top: 1px solid #1c212c">
  <div style="max-width: 1240px; margin: 0 auto; padding: 120px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0"><span style="width: 8px; height: 8px; background: #4fffb0; transform: rotate(45deg); display: block"></span>L'équipe</p>
    <h2 style="margin: 0; max-width: 760px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(34px, 3.8vw, 54px); line-height: 1.08; letter-spacing: -0.025em">Conçu pour moderniser nos bâtiments.</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(420px, 100%), 1fr)); gap: 24px; margin-top: 56px">
      <div style="display: flex; flex-wrap: wrap; gap: 24px; align-items: center; padding: 20px; border-radius: 28px; background: #10141b; border: 1px solid #1f2633">
        <div data-picture-slot style="flex: 0 0 180px; width: 180px; aspect-ratio: 4 / 5; border-radius: 20px; background: #1a2029; color: #9aa3b2; display: grid; place-items: center; font-size: 14px">Photo</div>
        <div style="flex: 1 1 200px; min-width: 0">
          <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-size: 24px; font-weight: 700; line-height: 1.2">Yves Jourdan Fouda Ondoa</p>
          <p style="margin: 8px 0 0; font-size: 16px; color: #4fffb0; font-weight: 600">Fondateur · produit et technique</p>
        </div>
      </div>
      <div style="display: flex; flex-wrap: wrap; gap: 24px; align-items: center; padding: 20px; border-radius: 28px; background: #10141b; border: 1px solid #1f2633">
        <div data-picture-slot style="flex: 0 0 180px; width: 180px; aspect-ratio: 4 / 5; border-radius: 20px; background: #1a2029; color: #9aa3b2; display: grid; place-items: center; font-size: 14px">Photo</div>
        <div style="flex: 1 1 200px; min-width: 0">
          <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-size: 24px; font-weight: 700; line-height: 1.2">Parfait de Juan Angoua Messanga</p>
          <p style="margin: 8px 0 0; font-size: 16px; color: #4fffb0; font-weight: 600">Business developer · partenariats et déploiements</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section style="background: #f4f6f3; color: #10141b">
  <div style="max-width: 1240px; margin: 0 auto; padding: 110px 32px">
    <h2 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(32px, 3.4vw, 46px); line-height: 1.1">Questions fréquentes</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(420px, 100%), 1fr)); gap: 0 56px; margin-top: 40px">
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">Faut-il installer une application ?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">Non. QRMap s'ouvre dans le navigateur du téléphone dès le scan.</p>
      </div>
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">Et si le réseau est mauvais dans le bâtiment ?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">Une connexion suffit au premier chargement : l'itinéraire est calculé sur le téléphone ensuite.</p>
      </div>
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">Ça marche sur tous les téléphones ?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">Sur tout smartphone capable de scanner un QR code, pas besoin d'un modèle récent.</p>
      </div>
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">Et pour un événement temporaire ?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">Salons, foires, conférences : un plan dédié est déployé en quelques jours, puis retiré.</p>
      </div>
    </div>
  </div>
</section>

<!-- APPEL FINAL -->
<section style="position: relative; overflow: hidden; background: #0b0d12">
  <svg aria-hidden="true" viewBox="0 0 1440 420" preserveAspectRatio="none" style="position: absolute; inset: 0; width: 100%; height: 100%">
    <path class="flow" d="M-20 400 C 260 400, 420 330, 720 372 S 1160 320, 1460 360" fill="none" stroke="#4fffb0" stroke-opacity=".35" stroke-width="3"/>
  </svg>
  <div style="position: relative; max-width: 900px; margin: 0 auto; padding: 130px 32px; text-align: center">
    <h2 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(36px, 4vw, 58px); line-height: 1.06; letter-spacing: -0.03em">Plus personne ne se perd dans <span style="color: #4fffb0">votre bâtiment.</span></h2>
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 14px; margin-top: 44px">
      <a href="#demo" style="padding: 18px 28px; border-radius: 999px; background: #4fffb0; color: #0b0d12; font-weight: 700; font-size: 17px">Demander une démo</a>
      <a href="https://qrmap.app/demo" style="padding: 18px 26px; border-radius: 999px; border: 1px solid #343b49; color: #eef1f5; font-weight: 600; font-size: 17px">Essayer la démo</a>
    </div>
  </div>
</section>


@endsection

@push('scripts')
@verbatim
<script>
/* Simulateur QRMap — même calcul que la maquette.
   Grille tarifaire et hypothèses par défaut : à ajuster ici. */
(function () {
  const root = document.getElementById('simulateur');
  if (!root) return;
  const PRESETS = {
    hopital: { visitors: 800,  pct: 30, minutes: 1.5 },
    admin:   { visitors: 400,  pct: 35, minutes: 1.5 },
    banque:  { visitors: 250,  pct: 20, minutes: 1 },
    campus:  { visitors: 1500, pct: 10, minutes: 1 },
    mall:    { visitors: 3000, pct: 5,  minutes: 1 },
  };
  const PLANS = {
    Starter:    { install: 250000,  annual: 240000,  maxFloors: 3,  maxRooms: 20,  maxQr: 10 },
    Pro:        { install: 600000,  annual: 600000,  maxFloors: 8,  maxRooms: 60,  maxQr: 25 },
    Enterprise: { install: 1500000, annual: 1500000, maxFloors: 99, maxRooms: 9999, maxQr: 9999 },
  };
  const TYPES = { hopital: 'Hôpital ou clinique', admin: 'Administration', banque: 'Agence bancaire', campus: 'Université ou campus', mall: 'Centre commercial' };
  const num = n => Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '\u202f');
  const fmt = n => num(n) + ' FCFA';
  const field = k => root.querySelector('[data-k="' + k + '"]');

  function read() {
    const s = {};
    ['floors', 'rooms', 'visitors', 'changes', 'pct', 'minutes', 'hourly'].forEach(k => s[k] = parseFloat(field(k).value));
    s.type = field('type').value;
    s.sign = field('sign').checked;
    return s;
  }

  function compute(s) {
    const asksPerDay = s.visitors * s.pct / 100;
    const hoursMonth = asksPerDay * s.minutes * 26 / 60;
    const valueYear = hoursMonth * 12 * s.hourly;
    const reprintYear = s.changes * 20000;
    const gainYear = valueYear + reprintYear;
    const qrCount = Math.max(3, 1 + s.floors * 2 + Math.floor(s.rooms / 15));
    let planName = 'Enterprise';
    for (const k of ['Starter', 'Pro']) {
      const p = PLANS[k];
      if (s.floors <= p.maxFloors && s.rooms <= p.maxRooms && qrCount <= p.maxQr) { planName = k; break; }
    }
    const plan = PLANS[planName];
    const planWhy = planName === 'Starter' ? 'jusqu’à 3 étages et 20 destinations'
                  : planName === 'Pro' ? 'jusqu’à 60 destinations, statistiques et module d’urgence'
                  : 'sites multiples, destinations illimitées, accompagnement dédié';
    const year1Cost = plan.install + plan.annual;
    const net1 = gainYear - year1Cost;
    const months = gainYear > 0 ? year1Cost / (gainYear / 12) : Infinity;
    const ok = months <= 24;
    const body = [
      'Je souhaite un diagnostic QRMap pour mon bâtiment.', '',
      'Type : ' + TYPES[s.type] + ' · ' + s.floors + ' niveaux · ' + s.rooms + ' destinations',
      'Visiteurs par jour : ' + s.visitors + ' · Changements par an : ' + s.changes,
      'Formule estimée : ' + planName + (s.sign ? ' + signalétique physique' : ''), '',
      'Nom :', 'Établissement :', 'Téléphone / WhatsApp :'
    ].join('\n');
    return {
      floorsLabel: s.floors + (s.floors > 1 ? ' niveaux' : ' niveau'),
      roomsLabel: s.rooms + ' destinations',
      visitorsLabel: num(s.visitors) + ' / jour',
      changesLabel: s.changes + ' / an',
      pctLabel: s.pct + ' %',
      minutesLabel: String(s.minutes).replace('.', ',') + ' min',
      hourlyLabel: fmt(s.hourly) + ' / h',
      hoursMonth: num(hoursMonth), valueYear: fmt(valueYear), reprintYear: fmt(reprintYear),
      planName, planWhy, qrCount: String(qrCount),
      install: fmt(plan.install), annual: fmt(plan.annual),
      payback: ok ? '≈ ' + Math.max(1, Math.ceil(months)) + ' mois' : 'Plus de 2 ans',
      paybackNote: ok ? 'Mise en place et première année d’abonnement remboursées par le temps d’accueil libéré.'
                      : 'Avec ces hypothèses, le gain principal n’est pas financier : confort des visiteurs, image, accessibilité.',
      netYear1: (net1 >= 0 ? '+ ' : '− ') + fmt(Math.abs(net1)),
      netColor: net1 >= 0 ? '#4fffb0' : '#ffb4a8',
      mailto: '/contact?sujet=diagnostic&message=' + encodeURIComponent(body.replace(/\n\nNom :[\s\S]*$/, ''))
        + '&simulation=' + encodeURIComponent(JSON.stringify({ type: s.type, floors: s.floors, rooms: s.rooms, visitors: s.visitors, changes: s.changes, pct: s.pct, minutes: s.minutes, hourly: s.hourly, sign: s.sign, plan: planName })),
      _plan: planName,
    };
  }

  function render() {
    const s = read(), v = compute(s);
    root.querySelectorAll('[data-out]').forEach(el => { const k = el.dataset.out; if (k in v) el.textContent = v[k]; });
    root.querySelectorAll('[data-color]').forEach(el => { el.style.color = v[el.dataset.color]; });
    root.querySelectorAll('[data-href]').forEach(el => { el.href = v[el.dataset.href]; });
    root.querySelectorAll('[data-show]').forEach(el => { el.hidden = !s[el.dataset.show]; });
    return v;
  }

  field('type').addEventListener('change', e => {
    const p = PRESETS[e.target.value] || {};
    Object.keys(p).forEach(k => { field(k).value = p[k]; });
    render();
  });
  root.querySelectorAll('input[data-k]').forEach(el => el.addEventListener('input', render));
  root.querySelector('[data-href="mailto"]').addEventListener('click', () => {
    const v = render();
    if (window.trackEvent) trackEvent('simulator_lead', { plan: v._plan, type: field('type').value });
  });
  render();
})();
</script>
@endverbatim
@endpush
