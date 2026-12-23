{{-- resources/views/signaletique.blade.php — service de signalétique physique QRMap --}}
@extends('layouts.site')

@section('title', 'Signalétique physique — QRMap')
@section('og_title', 'Signalétique physique QRMap — du panneau à la bonne porte')
@section('description', "QRMap conçoit, fabrique et pose la signalétique qui accompagne la navigation : supports de QR codes, plan d'accueil, fléchage essentiel et plaques de portes.")

@section('content')

<!-- EN-TÊTE -->
<section style="position: relative; overflow: hidden; background: radial-gradient(900px 520px at 78% 30%, rgba(79,255,176,.10), transparent 70%), #0b0d12">
  <div aria-hidden="true" style="position: absolute; inset: 0; background-image: linear-gradient(#ffffff07 1px, transparent 1px), linear-gradient(90deg, #ffffff07 1px, transparent 1px); background-size: 56px 56px"></div>
  <div style="position: relative; max-width: 1240px; margin: 0 auto; padding: 90px 32px 100px; display: flex; flex-wrap: wrap; align-items: center; gap: 56px">
    <div style="flex: 999 1 520px; min-width: 0">
      <p style="margin: 0 0 26px; display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px; border: 1px solid #2a3a33; border-radius: 999px; font-size: 14px; font-weight: 600; color: #4fffb0; background: rgba(79,255,176,.06)"><span style="width: 7px; height: 7px; background: #4fffb0; transform: rotate(45deg); display: block"></span>Signalétique physique QRMap</p>
      <h1 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(40px, 4.6vw, 64px); line-height: 1.04; letter-spacing: -0.03em">Le panneau vous met sur la voie.<br><span style="color: #4fffb0">QRMap vous mène à la porte.</span></h1>
      <p style="margin: 26px 0 0; max-width: 580px; font-size: 20px; line-height: 1.55; color: #b4bcc9">Nous concevons, fabriquons et posons la signalétique qui accompagne la navigation QRMap : supports de QR codes, plan d'accueil, fléchage essentiel et plaques de portes. Les murs et l'écran disent enfin la même chose.</p>
      <div style="display: flex; flex-wrap: wrap; gap: 14px; margin-top: 38px">
        <a href="mailto:contact@qrmap.app?subject=Signal%C3%A9tique%20QRMap%20%E2%80%94%20demande%20de%20visite" style="padding: 18px 28px; border-radius: 999px; background: #4fffb0; color: #0b0d12; font-weight: 700; font-size: 17px; box-shadow: 0 12px 40px rgba(79,255,176,.25)">Demander une visite du bâtiment</a>
        <a href="/#simulateur" style="padding: 18px 26px; border-radius: 999px; border: 1px solid #343b49; color: #eef1f5; font-weight: 600; font-size: 17px">Estimer mon projet</a>
      </div>
    </div>

    <!-- Illustration : totem, plaque de porte, fléchage -->
    <div class="sig-illu" aria-hidden="true" style="flex: 0 0 440px; max-width: none; height: 540px; position: relative; margin: 0 auto">
      <div style="position: absolute; left: 30px; bottom: 14px; width: 210px; height: 500px; border-radius: 22px 22px 6px 6px; background: linear-gradient(180deg, #151b26, #10141b); border: 1px solid #2b3140; box-shadow: 0 40px 90px rgba(0,0,0,.55); padding: 26px 22px; display: flex; flex-direction: column; align-items: center; gap: 18px">
        <p style="margin: 0; display: flex; align-items: center; gap: 8px; font-family: Syne, sans-serif; font-weight: 800; font-size: 22px; color: #4fffb0"><span style="width: 10px; height: 10px; background: #4fffb0; transform: rotate(45deg); display: block"></span>QRMap</p>
        <p style="margin: 0; text-align: center; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 21px; line-height: 1.15">Trouvez votre<br>chemin</p>
        <div class="glow" style="padding: 12px; border-radius: 16px; background: #ffffff"><svg role="img" aria-label="QR code" viewBox="0 0 25 25" width="126" height="126" shape-rendering="crispEdges" style="display: block"><path fill="#0b0d12" d="M0 0h1v1h-1zM1 0h1v1h-1zM2 0h1v1h-1zM3 0h1v1h-1zM4 0h1v1h-1zM5 0h1v1h-1zM6 0h1v1h-1zM8 0h1v1h-1zM9 0h1v1h-1zM10 0h1v1h-1zM11 0h1v1h-1zM12 0h1v1h-1zM14 0h1v1h-1zM15 0h1v1h-1zM18 0h1v1h-1zM19 0h1v1h-1zM20 0h1v1h-1zM21 0h1v1h-1zM22 0h1v1h-1zM23 0h1v1h-1zM24 0h1v1h-1zM0 1h1v1h-1zM6 1h1v1h-1zM10 1h1v1h-1zM11 1h1v1h-1zM18 1h1v1h-1zM24 1h1v1h-1zM0 2h1v1h-1zM2 2h1v1h-1zM3 2h1v1h-1zM4 2h1v1h-1zM6 2h1v1h-1zM9 2h1v1h-1zM11 2h1v1h-1zM14 2h1v1h-1zM15 2h1v1h-1zM16 2h1v1h-1zM18 2h1v1h-1zM20 2h1v1h-1zM21 2h1v1h-1zM22 2h1v1h-1zM24 2h1v1h-1zM0 3h1v1h-1zM2 3h1v1h-1zM3 3h1v1h-1zM4 3h1v1h-1zM6 3h1v1h-1zM8 3h1v1h-1zM10 3h1v1h-1zM12 3h1v1h-1zM13 3h1v1h-1zM14 3h1v1h-1zM15 3h1v1h-1zM18 3h1v1h-1zM20 3h1v1h-1zM21 3h1v1h-1zM22 3h1v1h-1zM24 3h1v1h-1zM0 4h1v1h-1zM2 4h1v1h-1zM3 4h1v1h-1zM4 4h1v1h-1zM6 4h1v1h-1zM8 4h1v1h-1zM9 4h1v1h-1zM10 4h1v1h-1zM11 4h1v1h-1zM12 4h1v1h-1zM13 4h1v1h-1zM14 4h1v1h-1zM15 4h1v1h-1zM16 4h1v1h-1zM18 4h1v1h-1zM20 4h1v1h-1zM21 4h1v1h-1zM22 4h1v1h-1zM24 4h1v1h-1zM0 5h1v1h-1zM6 5h1v1h-1zM8 5h1v1h-1zM11 5h1v1h-1zM12 5h1v1h-1zM13 5h1v1h-1zM18 5h1v1h-1zM24 5h1v1h-1zM0 6h1v1h-1zM1 6h1v1h-1zM2 6h1v1h-1zM3 6h1v1h-1zM4 6h1v1h-1zM5 6h1v1h-1zM6 6h1v1h-1zM8 6h1v1h-1zM10 6h1v1h-1zM12 6h1v1h-1zM14 6h1v1h-1zM16 6h1v1h-1zM18 6h1v1h-1zM19 6h1v1h-1zM20 6h1v1h-1zM21 6h1v1h-1zM22 6h1v1h-1zM23 6h1v1h-1zM24 6h1v1h-1zM8 7h1v1h-1zM9 7h1v1h-1zM10 7h1v1h-1zM12 7h1v1h-1zM15 7h1v1h-1zM16 7h1v1h-1zM0 8h1v1h-1zM4 8h1v1h-1zM6 8h1v1h-1zM7 8h1v1h-1zM8 8h1v1h-1zM9 8h1v1h-1zM10 8h1v1h-1zM16 8h1v1h-1zM17 8h1v1h-1zM18 8h1v1h-1zM19 8h1v1h-1zM20 8h1v1h-1zM21 8h1v1h-1zM24 8h1v1h-1zM0 9h1v1h-1zM1 9h1v1h-1zM2 9h1v1h-1zM3 9h1v1h-1zM4 9h1v1h-1zM5 9h1v1h-1zM9 9h1v1h-1zM10 9h1v1h-1zM12 9h1v1h-1zM13 9h1v1h-1zM14 9h1v1h-1zM15 9h1v1h-1zM16 9h1v1h-1zM17 9h1v1h-1zM20 9h1v1h-1zM21 9h1v1h-1zM23 9h1v1h-1zM0 10h1v1h-1zM1 10h1v1h-1zM2 10h1v1h-1zM4 10h1v1h-1zM6 10h1v1h-1zM8 10h1v1h-1zM12 10h1v1h-1zM14 10h1v1h-1zM15 10h1v1h-1zM17 10h1v1h-1zM19 10h1v1h-1zM21 10h1v1h-1zM22 10h1v1h-1zM1 11h1v1h-1zM2 11h1v1h-1zM3 11h1v1h-1zM4 11h1v1h-1zM5 11h1v1h-1zM7 11h1v1h-1zM9 11h1v1h-1zM10 11h1v1h-1zM14 11h1v1h-1zM15 11h1v1h-1zM16 11h1v1h-1zM17 11h1v1h-1zM18 11h1v1h-1zM22 11h1v1h-1zM23 11h1v1h-1zM0 12h1v1h-1zM1 12h1v1h-1zM2 12h1v1h-1zM4 12h1v1h-1zM5 12h1v1h-1zM6 12h1v1h-1zM8 12h1v1h-1zM9 12h1v1h-1zM10 12h1v1h-1zM11 12h1v1h-1zM17 12h1v1h-1zM18 12h1v1h-1zM21 12h1v1h-1zM22 12h1v1h-1zM23 12h1v1h-1zM24 12h1v1h-1zM0 13h1v1h-1zM2 13h1v1h-1zM4 13h1v1h-1zM7 13h1v1h-1zM8 13h1v1h-1zM12 13h1v1h-1zM14 13h1v1h-1zM15 13h1v1h-1zM16 13h1v1h-1zM20 13h1v1h-1zM23 13h1v1h-1zM6 14h1v1h-1zM8 14h1v1h-1zM10 14h1v1h-1zM11 14h1v1h-1zM12 14h1v1h-1zM14 14h1v1h-1zM15 14h1v1h-1zM16 14h1v1h-1zM18 14h1v1h-1zM19 14h1v1h-1zM20 14h1v1h-1zM21 14h1v1h-1zM22 14h1v1h-1zM2 15h1v1h-1zM4 15h1v1h-1zM9 15h1v1h-1zM10 15h1v1h-1zM11 15h1v1h-1zM14 15h1v1h-1zM19 15h1v1h-1zM20 15h1v1h-1zM22 15h1v1h-1zM23 15h1v1h-1zM0 16h1v1h-1zM1 16h1v1h-1zM2 16h1v1h-1zM3 16h1v1h-1zM4 16h1v1h-1zM6 16h1v1h-1zM8 16h1v1h-1zM12 16h1v1h-1zM15 16h1v1h-1zM16 16h1v1h-1zM17 16h1v1h-1zM18 16h1v1h-1zM19 16h1v1h-1zM20 16h1v1h-1zM21 16h1v1h-1zM22 16h1v1h-1zM8 17h1v1h-1zM14 17h1v1h-1zM16 17h1v1h-1zM20 17h1v1h-1zM0 18h1v1h-1zM1 18h1v1h-1zM2 18h1v1h-1zM3 18h1v1h-1zM4 18h1v1h-1zM5 18h1v1h-1zM6 18h1v1h-1zM8 18h1v1h-1zM10 18h1v1h-1zM13 18h1v1h-1zM14 18h1v1h-1zM16 18h1v1h-1zM18 18h1v1h-1zM20 18h1v1h-1zM0 19h1v1h-1zM6 19h1v1h-1zM12 19h1v1h-1zM14 19h1v1h-1zM15 19h1v1h-1zM16 19h1v1h-1zM20 19h1v1h-1zM21 19h1v1h-1zM22 19h1v1h-1zM23 19h1v1h-1zM24 19h1v1h-1zM0 20h1v1h-1zM2 20h1v1h-1zM3 20h1v1h-1zM4 20h1v1h-1zM6 20h1v1h-1zM8 20h1v1h-1zM9 20h1v1h-1zM10 20h1v1h-1zM11 20h1v1h-1zM13 20h1v1h-1zM14 20h1v1h-1zM16 20h1v1h-1zM17 20h1v1h-1zM18 20h1v1h-1zM19 20h1v1h-1zM20 20h1v1h-1zM21 20h1v1h-1zM22 20h1v1h-1zM23 20h1v1h-1zM24 20h1v1h-1zM0 21h1v1h-1zM2 21h1v1h-1zM3 21h1v1h-1zM4 21h1v1h-1zM6 21h1v1h-1zM10 21h1v1h-1zM12 21h1v1h-1zM14 21h1v1h-1zM17 21h1v1h-1zM18 21h1v1h-1zM19 21h1v1h-1zM22 21h1v1h-1zM23 21h1v1h-1zM24 21h1v1h-1zM0 22h1v1h-1zM2 22h1v1h-1zM3 22h1v1h-1zM4 22h1v1h-1zM6 22h1v1h-1zM10 22h1v1h-1zM11 22h1v1h-1zM12 22h1v1h-1zM13 22h1v1h-1zM14 22h1v1h-1zM15 22h1v1h-1zM16 22h1v1h-1zM17 22h1v1h-1zM18 22h1v1h-1zM21 22h1v1h-1zM23 22h1v1h-1zM0 23h1v1h-1zM6 23h1v1h-1zM11 23h1v1h-1zM13 23h1v1h-1zM17 23h1v1h-1zM19 23h1v1h-1zM20 23h1v1h-1zM21 23h1v1h-1zM22 23h1v1h-1zM23 23h1v1h-1zM0 24h1v1h-1zM1 24h1v1h-1zM2 24h1v1h-1zM3 24h1v1h-1zM4 24h1v1h-1zM5 24h1v1h-1zM6 24h1v1h-1zM8 24h1v1h-1zM9 24h1v1h-1zM10 24h1v1h-1zM12 24h1v1h-1zM13 24h1v1h-1zM15 24h1v1h-1zM17 24h1v1h-1zM18 24h1v1h-1zM22 24h1v1h-1zM23 24h1v1h-1zM24 24h1v1h-1z"/></svg></div>
        <p style="margin: 0; text-align: center; font-size: 13px; line-height: 1.4; color: #b4bcc9">Scannez avec<br>l'appareil photo</p>
        <div style="margin-top: auto; width: 100%; display: flex; flex-direction: column; gap: 8px; font-size: 13px">
          <span style="display: flex; justify-content: space-between; padding: 8px 10px; border-radius: 8px; background: #0b0d12"><span>Urgences</span><span style="color: #4fffb0">→</span></span>
          <span style="display: flex; justify-content: space-between; padding: 8px 10px; border-radius: 8px; background: #0b0d12"><span>Ascenseurs</span><span style="color: #4fffb0">↑</span></span>
        </div>
      </div>
      <div style="position: absolute; left: 92px; bottom: 0; width: 86px; height: 14px; border-radius: 0 0 10px 10px; background: #1b1f29"></div>
      <div style="position: absolute; right: 0; top: 50px; width: 190px; padding: 18px; border-radius: 16px; background: #eef1f5; color: #0b0d12; box-shadow: 0 30px 70px rgba(0,0,0,.5); display: flex; flex-direction: column; gap: 10px">
        <p style="margin: 0; font-size: 12px; font-weight: 700; letter-spacing: .12em; color: #0f7a3a">NIVEAU 1 · PORTE 112</p>
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px; line-height: 1.1">Maternité</p>
        <div style="display: flex; align-items: center; gap: 10px; padding-top: 10px; border-top: 1px solid #d6ddd3">
          <div style="padding: 4px; background: #fff; border-radius: 6px; box-shadow: 0 0 0 1px #d6ddd3"><svg role="img" aria-label="QR code" viewBox="0 0 25 25" width="44" height="44" shape-rendering="crispEdges" style="display: block"><path fill="#0b0d12" d="M0 0h1v1h-1zM1 0h1v1h-1zM2 0h1v1h-1zM3 0h1v1h-1zM4 0h1v1h-1zM5 0h1v1h-1zM6 0h1v1h-1zM8 0h1v1h-1zM9 0h1v1h-1zM10 0h1v1h-1zM11 0h1v1h-1zM12 0h1v1h-1zM14 0h1v1h-1zM15 0h1v1h-1zM18 0h1v1h-1zM19 0h1v1h-1zM20 0h1v1h-1zM21 0h1v1h-1zM22 0h1v1h-1zM23 0h1v1h-1zM24 0h1v1h-1zM0 1h1v1h-1zM6 1h1v1h-1zM10 1h1v1h-1zM11 1h1v1h-1zM18 1h1v1h-1zM24 1h1v1h-1zM0 2h1v1h-1zM2 2h1v1h-1zM3 2h1v1h-1zM4 2h1v1h-1zM6 2h1v1h-1zM9 2h1v1h-1zM11 2h1v1h-1zM14 2h1v1h-1zM15 2h1v1h-1zM16 2h1v1h-1zM18 2h1v1h-1zM20 2h1v1h-1zM21 2h1v1h-1zM22 2h1v1h-1zM24 2h1v1h-1zM0 3h1v1h-1zM2 3h1v1h-1zM3 3h1v1h-1zM4 3h1v1h-1zM6 3h1v1h-1zM8 3h1v1h-1zM10 3h1v1h-1zM12 3h1v1h-1zM13 3h1v1h-1zM14 3h1v1h-1zM15 3h1v1h-1zM18 3h1v1h-1zM20 3h1v1h-1zM21 3h1v1h-1zM22 3h1v1h-1zM24 3h1v1h-1zM0 4h1v1h-1zM2 4h1v1h-1zM3 4h1v1h-1zM4 4h1v1h-1zM6 4h1v1h-1zM8 4h1v1h-1zM9 4h1v1h-1zM10 4h1v1h-1zM11 4h1v1h-1zM12 4h1v1h-1zM13 4h1v1h-1zM14 4h1v1h-1zM15 4h1v1h-1zM16 4h1v1h-1zM18 4h1v1h-1zM20 4h1v1h-1zM21 4h1v1h-1zM22 4h1v1h-1zM24 4h1v1h-1zM0 5h1v1h-1zM6 5h1v1h-1zM8 5h1v1h-1zM11 5h1v1h-1zM12 5h1v1h-1zM13 5h1v1h-1zM18 5h1v1h-1zM24 5h1v1h-1zM0 6h1v1h-1zM1 6h1v1h-1zM2 6h1v1h-1zM3 6h1v1h-1zM4 6h1v1h-1zM5 6h1v1h-1zM6 6h1v1h-1zM8 6h1v1h-1zM10 6h1v1h-1zM12 6h1v1h-1zM14 6h1v1h-1zM16 6h1v1h-1zM18 6h1v1h-1zM19 6h1v1h-1zM20 6h1v1h-1zM21 6h1v1h-1zM22 6h1v1h-1zM23 6h1v1h-1zM24 6h1v1h-1zM8 7h1v1h-1zM9 7h1v1h-1zM10 7h1v1h-1zM12 7h1v1h-1zM15 7h1v1h-1zM16 7h1v1h-1zM0 8h1v1h-1zM4 8h1v1h-1zM6 8h1v1h-1zM7 8h1v1h-1zM8 8h1v1h-1zM9 8h1v1h-1zM10 8h1v1h-1zM16 8h1v1h-1zM17 8h1v1h-1zM18 8h1v1h-1zM19 8h1v1h-1zM20 8h1v1h-1zM21 8h1v1h-1zM24 8h1v1h-1zM0 9h1v1h-1zM1 9h1v1h-1zM2 9h1v1h-1zM3 9h1v1h-1zM4 9h1v1h-1zM5 9h1v1h-1zM9 9h1v1h-1zM10 9h1v1h-1zM12 9h1v1h-1zM13 9h1v1h-1zM14 9h1v1h-1zM15 9h1v1h-1zM16 9h1v1h-1zM17 9h1v1h-1zM20 9h1v1h-1zM21 9h1v1h-1zM23 9h1v1h-1zM0 10h1v1h-1zM1 10h1v1h-1zM2 10h1v1h-1zM4 10h1v1h-1zM6 10h1v1h-1zM8 10h1v1h-1zM12 10h1v1h-1zM14 10h1v1h-1zM15 10h1v1h-1zM17 10h1v1h-1zM19 10h1v1h-1zM21 10h1v1h-1zM22 10h1v1h-1zM1 11h1v1h-1zM2 11h1v1h-1zM3 11h1v1h-1zM4 11h1v1h-1zM5 11h1v1h-1zM7 11h1v1h-1zM9 11h1v1h-1zM10 11h1v1h-1zM14 11h1v1h-1zM15 11h1v1h-1zM16 11h1v1h-1zM17 11h1v1h-1zM18 11h1v1h-1zM22 11h1v1h-1zM23 11h1v1h-1zM0 12h1v1h-1zM1 12h1v1h-1zM2 12h1v1h-1zM4 12h1v1h-1zM5 12h1v1h-1zM6 12h1v1h-1zM8 12h1v1h-1zM9 12h1v1h-1zM10 12h1v1h-1zM11 12h1v1h-1zM17 12h1v1h-1zM18 12h1v1h-1zM21 12h1v1h-1zM22 12h1v1h-1zM23 12h1v1h-1zM24 12h1v1h-1zM0 13h1v1h-1zM2 13h1v1h-1zM4 13h1v1h-1zM7 13h1v1h-1zM8 13h1v1h-1zM12 13h1v1h-1zM14 13h1v1h-1zM15 13h1v1h-1zM16 13h1v1h-1zM20 13h1v1h-1zM23 13h1v1h-1zM6 14h1v1h-1zM8 14h1v1h-1zM10 14h1v1h-1zM11 14h1v1h-1zM12 14h1v1h-1zM14 14h1v1h-1zM15 14h1v1h-1zM16 14h1v1h-1zM18 14h1v1h-1zM19 14h1v1h-1zM20 14h1v1h-1zM21 14h1v1h-1zM22 14h1v1h-1zM2 15h1v1h-1zM4 15h1v1h-1zM9 15h1v1h-1zM10 15h1v1h-1zM11 15h1v1h-1zM14 15h1v1h-1zM19 15h1v1h-1zM20 15h1v1h-1zM22 15h1v1h-1zM23 15h1v1h-1zM0 16h1v1h-1zM1 16h1v1h-1zM2 16h1v1h-1zM3 16h1v1h-1zM4 16h1v1h-1zM6 16h1v1h-1zM8 16h1v1h-1zM12 16h1v1h-1zM15 16h1v1h-1zM16 16h1v1h-1zM17 16h1v1h-1zM18 16h1v1h-1zM19 16h1v1h-1zM20 16h1v1h-1zM21 16h1v1h-1zM22 16h1v1h-1zM8 17h1v1h-1zM14 17h1v1h-1zM16 17h1v1h-1zM20 17h1v1h-1zM0 18h1v1h-1zM1 18h1v1h-1zM2 18h1v1h-1zM3 18h1v1h-1zM4 18h1v1h-1zM5 18h1v1h-1zM6 18h1v1h-1zM8 18h1v1h-1zM10 18h1v1h-1zM13 18h1v1h-1zM14 18h1v1h-1zM16 18h1v1h-1zM18 18h1v1h-1zM20 18h1v1h-1zM0 19h1v1h-1zM6 19h1v1h-1zM12 19h1v1h-1zM14 19h1v1h-1zM15 19h1v1h-1zM16 19h1v1h-1zM20 19h1v1h-1zM21 19h1v1h-1zM22 19h1v1h-1zM23 19h1v1h-1zM24 19h1v1h-1zM0 20h1v1h-1zM2 20h1v1h-1zM3 20h1v1h-1zM4 20h1v1h-1zM6 20h1v1h-1zM8 20h1v1h-1zM9 20h1v1h-1zM10 20h1v1h-1zM11 20h1v1h-1zM13 20h1v1h-1zM14 20h1v1h-1zM16 20h1v1h-1zM17 20h1v1h-1zM18 20h1v1h-1zM19 20h1v1h-1zM20 20h1v1h-1zM21 20h1v1h-1zM22 20h1v1h-1zM23 20h1v1h-1zM24 20h1v1h-1zM0 21h1v1h-1zM2 21h1v1h-1zM3 21h1v1h-1zM4 21h1v1h-1zM6 21h1v1h-1zM10 21h1v1h-1zM12 21h1v1h-1zM14 21h1v1h-1zM17 21h1v1h-1zM18 21h1v1h-1zM19 21h1v1h-1zM22 21h1v1h-1zM23 21h1v1h-1zM24 21h1v1h-1zM0 22h1v1h-1zM2 22h1v1h-1zM3 22h1v1h-1zM4 22h1v1h-1zM6 22h1v1h-1zM10 22h1v1h-1zM11 22h1v1h-1zM12 22h1v1h-1zM13 22h1v1h-1zM14 22h1v1h-1zM15 22h1v1h-1zM16 22h1v1h-1zM17 22h1v1h-1zM18 22h1v1h-1zM21 22h1v1h-1zM23 22h1v1h-1zM0 23h1v1h-1zM6 23h1v1h-1zM11 23h1v1h-1zM13 23h1v1h-1zM17 23h1v1h-1zM19 23h1v1h-1zM20 23h1v1h-1zM21 23h1v1h-1zM22 23h1v1h-1zM23 23h1v1h-1zM0 24h1v1h-1zM1 24h1v1h-1zM2 24h1v1h-1zM3 24h1v1h-1zM4 24h1v1h-1zM5 24h1v1h-1zM6 24h1v1h-1zM8 24h1v1h-1zM9 24h1v1h-1zM10 24h1v1h-1zM12 24h1v1h-1zM13 24h1v1h-1zM15 24h1v1h-1zM17 24h1v1h-1zM18 24h1v1h-1zM22 24h1v1h-1zM23 24h1v1h-1zM24 24h1v1h-1z"/></svg></div>
          <p style="margin: 0; font-size: 12px; line-height: 1.35; color: #4a5260">Vous êtes au bon endroit</p>
        </div>
      </div>
      <div style="position: absolute; right: 24px; top: 300px; width: 160px; padding: 14px 16px; border-radius: 14px; background: #4fffb0; color: #0b0d12; box-shadow: 0 24px 50px rgba(0,0,0,.4)">
        <p style="margin: 0; font-size: 12px; font-weight: 700; letter-spacing: .1em">FLÉCHAGE</p>
        <p style="margin: 6px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 18px; line-height: 1.25">Radiologie →<br>← Pharmacie</p>
      </div>
    </div>
  </div>
</section>

<!-- POURQUOI LES DEUX -->
<section style="background: #f4f6f3; color: #10141b">
  <div style="max-width: 1240px; margin: 0 auto; padding: 110px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #0f7a3a"><span style="width: 8px; height: 8px; background: #0f7a3a; transform: rotate(45deg); display: block"></span>Pourquoi les deux</p>
    <h2 style="margin: 0; max-width: 860px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(32px, 3.6vw, 50px); line-height: 1.08; letter-spacing: -0.025em">Un panneau ne se met pas à jour.<br>Une application ne se voit pas de loin.</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr)); gap: 20px; margin-top: 52px">
      <div style="padding: 32px; border-radius: 24px; background: #ffffff; border: 1px solid #e1e6df">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-size: 22px; font-weight: 700">Le physique attire</p>
        <p style="margin: 12px 0 0; font-size: 17px; line-height: 1.55; color: #4a5260">Un support bien placé est vu par tous, même par ceux qui n'auraient jamais pensé à sortir leur téléphone. C'est lui qui déclenche le scan.</p>
      </div>
      <div style="padding: 32px; border-radius: 24px; background: #ffffff; border: 1px solid #e1e6df">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-size: 22px; font-weight: 700">Le numérique guide</p>
        <p style="margin: 12px 0 0; font-size: 17px; line-height: 1.55; color: #4a5260">L'itinéraire détaillé, les changements d'étage et le guide IA sont sur le téléphone. Inutile de multiplier les flèches dans les couloirs.</p>
      </div>
      <div style="padding: 32px; border-radius: 24px; background: #ffffff; border: 1px solid #e1e6df">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-size: 22px; font-weight: 700">Les deux disent la même chose</p>
        <p style="margin: 12px 0 0; font-size: 17px; line-height: 1.55; color: #4a5260">Mêmes noms, même numérotation, même plan : le visiteur n'a jamais à choisir entre ce que dit le mur et ce que dit l'écran.</p>
      </div>
    </div>
  </div>
</section>

<!-- CE QUE NOUS FOURNISSONS -->
<section style="background: #0b0d12">
  <div style="max-width: 1240px; margin: 0 auto; padding: 120px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0"><span style="width: 8px; height: 8px; background: #4fffb0; transform: rotate(45deg); display: block"></span>Ce que nous fournissons</p>
    <h2 style="margin: 0; max-width: 820px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(32px, 3.6vw, 50px); line-height: 1.08; letter-spacing: -0.025em">Tout ce qu'il faut sur les murs,<br><span style="color: #4fffb0">et rien de plus.</span></h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 20px; margin-top: 56px">
      <article style="padding: 30px; border-radius: 26px; background: #121722; border: 1px solid #252c3a; display: flex; flex-direction: column; gap: 14px">
        <span style="width: 48px; height: 48px; border-radius: 14px; background: rgba(79,255,176,.12); display: grid; place-items: center"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h3v3H8zM13 7h3v3h-3zM8 14h3v3H8zM14 14h2v2h-2z"/></svg></span>
        <h3 style="margin: 4px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">Supports de QR codes</h3>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">Le point de départ de chaque trajet : visibles, à hauteur de regard, là où vos visiteurs se posent la question.</p>
        <ul style="list-style: none; margin: 4px 0 0; padding: 0; display: flex; flex-direction: column; gap: 8px"><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Plaques murales, chevalets d'accueil ou totems</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Message clair : « Scannez pour trouver votre chemin »</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Un code unique par emplacement, relié à sa position sur le plan</span></li></ul>
      </article>
      <article style="padding: 30px; border-radius: 26px; background: #121722; border: 1px solid #252c3a; display: flex; flex-direction: column; gap: 14px">
        <span style="width: 48px; height: 48px; border-radius: 14px; background: rgba(79,255,176,.12); display: grid; place-items: center"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3z"/><path d="M9 3v15M15 6v15"/></svg></span>
        <h3 style="margin: 4px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">Plan d'accueil « Vous êtes ici »</h3>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">Un grand plan imprimé à l'entrée, généré à partir de votre carte QRMap : il est identique à ce que le visiteur voit sur son téléphone.</p>
        <ul style="list-style: none; margin: 4px 0 0; padding: 0; display: flex; flex-direction: column; gap: 8px"><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Étages, services et points de repère</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Position « Vous êtes ici » exacte</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>QR code intégré pour continuer sur le téléphone</span></li></ul>
      </article>
      <article style="padding: 30px; border-radius: 26px; background: #121722; border: 1px solid #252c3a; display: flex; flex-direction: column; gap: 14px">
        <span style="width: 48px; height: 48px; border-radius: 14px; background: rgba(79,255,176,.12); display: grid; place-items: center"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/><path d="M5 5v14"/></svg></span>
        <h3 style="margin: 4px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">Fléchage essentiel</h3>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">Quelques panneaux bien placés aux carrefours importants plutôt qu'une forêt de flèches : le détail du trajet est sur le téléphone.</p>
        <ul style="list-style: none; margin: 4px 0 0; padding: 0; display: flex; flex-direction: column; gap: 8px"><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Ascenseurs, escaliers, sorties, grands services</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Mêmes noms que dans l'application</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Placés aux décisions clés du parcours</span></li></ul>
      </article>
      <article style="padding: 30px; border-radius: 26px; background: #121722; border: 1px solid #252c3a; display: flex; flex-direction: column; gap: 14px">
        <span style="width: 48px; height: 48px; border-radius: 14px; background: rgba(79,255,176,.12); display: grid; place-items: center"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v17M3 21h18"/><path d="M9 9h6M9 13h6"/></svg></span>
        <h3 style="margin: 4px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">Plaques de portes et de services</h3>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">Le dernier mètre : le visiteur arrive devant la porte que QRMap lui indique, et la plaque confirme qu'il est au bon endroit.</p>
        <ul style="list-style: none; margin: 4px 0 0; padding: 0; display: flex; flex-direction: column; gap: 8px"><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Numérotation cohérente avec la carte</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Nom du service et, si besoin, horaires</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Remplacement d'une plaque seule lors d'un changement</span></li></ul>
      </article>
    </div>
    <p style="margin: 30px 0 0; font-size: 16px; line-height: 1.6; color: #9aa3b2">Tout est réalisé à vos couleurs, avec votre logo, en français et en anglais si vous accueillez un public international.</p>
  </div>
</section>

<!-- DÉROULEMENT -->
<section style="background: #f4f6f3; color: #10141b">
  <div style="max-width: 1240px; margin: 0 auto; padding: 110px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #0f7a3a"><span style="width: 8px; height: 8px; background: #0f7a3a; transform: rotate(45deg); display: block"></span>Comment ça se passe</p>
    <h2 style="margin: 0; max-width: 760px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(32px, 3.6vw, 50px); line-height: 1.08; letter-spacing: -0.025em">De la visite à la pose,<br>une seule équipe.</h2>
    <ol style="list-style: none; margin: 52px 0 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(240px, 100%), 1fr)); gap: 20px">
        <li style="padding: 28px; border-radius: 24px; background: #10141b; color: #eef1f5">
          <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 40px; color: #4fffb0">01</p>
          <p style="margin: 12px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 20px">Visite du bâtiment</p>
          <p style="margin: 8px 0 0; font-size: 15px; line-height: 1.55; color: #b4bcc9">Nous parcourons le site avec vous : entrées, carrefours, ascenseurs, services les plus demandés.</p>
        </li>
        <li style="padding: 28px; border-radius: 24px; background: #10141b; color: #eef1f5">
          <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 40px; color: #4fffb0">02</p>
          <p style="margin: 12px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 20px">Plan de signalétique</p>
          <p style="margin: 8px 0 0; font-size: 15px; line-height: 1.55; color: #b4bcc9">Chaque support est placé sur la carte QRMap. Vous validez les emplacements et les maquettes avant fabrication.</p>
        </li>
        <li style="padding: 28px; border-radius: 24px; background: #10141b; color: #eef1f5">
          <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 40px; color: #4fffb0">03</p>
          <p style="margin: 12px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 20px">Fabrication</p>
          <p style="margin: 8px 0 0; font-size: 15px; line-height: 1.55; color: #b4bcc9">Supports, plans et panneaux sont produits aux couleurs de votre établissement, en français et, si besoin, en anglais.</p>
        </li>
        <li style="padding: 28px; border-radius: 24px; background: #10141b; color: #eef1f5">
          <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 40px; color: #4fffb0">04</p>
          <p style="margin: 12px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 20px">Pose et test</p>
          <p style="margin: 8px 0 0; font-size: 15px; line-height: 1.55; color: #b4bcc9">Nous posons tout et scannons chaque QR code sur place pour vérifier qu'il ouvre le bon point de départ.</p>
        </li>
    </ol>
  </div>
</section>

<!-- NIVEAUX D'ACCOMPAGNEMENT -->
<section style="background: #0d1016; border-top: 1px solid #1c212c">
  <div style="max-width: 1240px; margin: 0 auto; padding: 120px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0"><span style="width: 8px; height: 8px; background: #4fffb0; transform: rotate(45deg); display: block"></span>Deux niveaux d'accompagnement</p>
    <h2 style="margin: 0; max-width: 760px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(32px, 3.6vw, 50px); line-height: 1.08; letter-spacing: -0.025em">Choisissez ce que nous posons pour vous.</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(320px, 100%), 1fr)); gap: 22px; margin-top: 52px">
      <div style="padding: 36px; border-radius: 28px; background: #121722; border: 1px solid #252c3a; display: flex; flex-direction: column; gap: 18px">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 28px">Essentiel</p>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">Pour démarrer : de quoi déclencher le scan partout où vos visiteurs en ont besoin.</p>
        <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 12px; font-size: 16px">
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Supports de QR codes à chaque point de départ</li>
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Plan d'accueil « Vous êtes ici » à l'entrée</li>
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Pose et test de chaque QR code</li>
        </ul>
        <p style="margin: auto 0 0; padding-top: 18px; border-top: 1px solid #252c3a; font-size: 16px; color: #9aa3b2">Sur devis après visite</p>
      </div>
      <div style="padding: 36px; border-radius: 28px; background: radial-gradient(500px 260px at 100% 0%, rgba(79,255,176,.14), transparent 70%), #121722; border: 1px solid #2f5a45; display: flex; flex-direction: column; gap: 18px">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 28px; color: #4fffb0">Complète</p>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">Pour une signalétique entièrement refaite, cohérente du hall d'entrée à chaque porte.</p>
        <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 12px; font-size: 16px">
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Tout le niveau Essentiel</li>
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Fléchage aux carrefours importants</li>
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Plaques de portes et de services, numérotées comme la carte</li>
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Remplacement des plaques lors des réaménagements</li>
        </ul>
        <p style="margin: auto 0 0; padding-top: 18px; border-top: 1px solid #2f5a45; font-size: 16px; color: #9aa3b2">Sur devis après visite</p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section style="background: #f4f6f3; color: #10141b">
  <div style="max-width: 1240px; margin: 0 auto; padding: 110px 32px">
    <h2 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(30px, 3.2vw, 44px); line-height: 1.1">Questions fréquentes</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(420px, 100%), 1fr)); gap: 0 56px; margin-top: 36px">
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">Peut-on utiliser QRMap sans la signalétique physique ?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">Oui. Vous pouvez imprimer vous-même les QR codes que nous vous fournissons. Le service de signalétique s'adresse à ceux qui veulent une installation complète, durable et cohérente, sans s'en occuper.</p>
      </div>
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">Que se passe-t-il quand un service déménage ?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">La carte QRMap est mise à jour à distance et les QR codes déjà posés restent valables. Seule la plaque de la porte concernée est à changer.</p>
      </div>
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">Travaillez-vous avec notre imprimeur ou notre charte graphique ?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">Oui. Nous pouvons fournir des fichiers prêts à imprimer à votre prestataire, et nous respectons votre logo et vos couleurs.</p>
      </div>
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">Et la signalisation de sécurité ?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">Les panneaux réglementaires (issues de secours, extincteurs) restent du ressort de votre établissement. Nous en tenons compte dans le plan pour ne jamais les masquer ni les contredire.</p>
      </div>
    </div>
  </div>
</section>

<!-- APPEL FINAL -->
<section style="background: #0b0d12">
  <div style="max-width: 900px; margin: 0 auto; padding: 120px 32px; text-align: center">
    <h2 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(34px, 4vw, 56px); line-height: 1.06; letter-spacing: -0.03em">Parlons de vos murs<br><span style="color: #4fffb0">et de vos couloirs.</span></h2>
    <p style="margin: 22px auto 0; max-width: 560px; font-size: 18px; line-height: 1.6; color: #b4bcc9">Nous venons voir votre bâtiment, puis nous vous proposons un plan de signalétique et un devis.</p>
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 14px; margin-top: 38px">
      <a href="mailto:contact@qrmap.app?subject=Signal%C3%A9tique%20QRMap%20%E2%80%94%20demande%20de%20visite" style="padding: 18px 28px; border-radius: 999px; background: #4fffb0; color: #0b0d12; font-weight: 700; font-size: 17px">Demander une visite</a>
      <a href="https://wa.me/237695249549?text=Bonjour%20QRMap%2C%20je%20souhaite%20un%20devis%20de%20signal%C3%A9tique%20pour%20mon%20b%C3%A2timent." style="padding: 18px 26px; border-radius: 999px; border: 1px solid #343b49; color: #eef1f5; font-weight: 600; font-size: 17px">WhatsApp +237 695 249 549</a>
    </div>
  </div>
</section>

@endsection
