{{-- resources/views/en/signaletique.blade.php — English version of signaletique.blade.php (keep both in sync) --}}
@extends('layouts.site')
@php
  $seoGraph = [\App\Support\Seo::service("Building signage", "Design, production and installation of signage: totems, floor plans, directional signs, door plates. On its own or with QRMap navigation. Quote after a visit.", '/en/signage'), \App\Support\Seo::breadcrumb([['Signage', '/en/signage']])];
@endphp

@section('title', "Building signage in Cameroon: design and installation | QRMap")
@section('og_title', "Building signage by QRMap — on its own or with QRMap navigation")
@section('description', "Design, production and installation of signage: totems, floor plans, directional signs, door plates. On its own or with QRMap navigation. Quote after a visit.")


@section('content')

<!-- EN-TÊTE -->
<section style="position: relative; overflow: hidden; background: radial-gradient(900px 520px at 78% 30%, rgba(79,255,176,.10), transparent 70%), #0b0d12">
  <div aria-hidden="true" style="position: absolute; inset: 0; background-image: linear-gradient(#ffffff07 1px, transparent 1px), linear-gradient(90deg, #ffffff07 1px, transparent 1px); background-size: 56px 56px"></div>
  <div style="position: relative; max-width: 1240px; margin: 0 auto; padding: 90px 32px 100px; display: flex; flex-wrap: wrap; align-items: center; gap: 56px">
    <div style="flex: 999 1 520px; min-width: 0">
      <p style="margin: 0 0 26px; display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px; border: 1px solid #2a3a33; border-radius: 999px; font-size: 14px; font-weight: 600; color: #4fffb0; background: rgba(79,255,176,.06)"><span style="width: 7px; height: 7px; background: #4fffb0; transform: rotate(45deg); display: block"></span>Building signage · with or without QRMap</p>
      <h1 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(40px, 4.6vw, 64px); line-height: 1.04; letter-spacing: -0.03em">Clear signage,<br><span style="color: #4fffb0">from the lobby to every door.</span></h1>
      <p style="margin: 26px 0 0; max-width: 580px; font-size: 20px; line-height: 1.55; color: #b4bcc9">We design, produce and install your signage: entrance totems, maps, directional signs, door and department plates. Order it on its own, or pair it with QRMap to guide visitors to the right door from their phone.</p>
      <div style="display: flex; flex-wrap: wrap; gap: 14px; margin-top: 38px">
        <a href="mailto:contact@qrmap.app?subject=QRMap%20signage%20%E2%80%94%20site%20visit%20request" style="padding: 18px 28px; border-radius: 999px; background: #4fffb0; color: #0b0d12; font-weight: 700; font-size: 17px; box-shadow: 0 12px 40px rgba(79,255,176,.25)">Request a site visit</a>
        <a href="https://wa.me/237695249549?text=Hello%20QRMap%2C%20I%20would%20like%20a%20signage%20quote%20for%20my%20building." style="padding: 18px 26px; border-radius: 999px; border: 1px solid #343b49; color: #eef1f5; font-weight: 600; font-size: 17px">Quote on WhatsApp</a>
      </div>
    </div>

    <!-- Illustration : totem, plaque de porte, fléchage -->
    <div aria-hidden="true" style="flex: 0 0 440px; max-width: 100%; height: 540px; position: relative; margin: 0 auto">
      <div style="position: absolute; left: 30px; bottom: 14px; width: 210px; height: 500px; border-radius: 22px 22px 6px 6px; background: linear-gradient(180deg, #151b26, #10141b); border: 1px solid #2b3140; box-shadow: 0 40px 90px rgba(0,0,0,.55); padding: 26px 22px; display: flex; flex-direction: column; align-items: center; gap: 18px">
        <p style="margin: 0; display: flex; align-items: center; gap: 8px; font-family: Syne, sans-serif; font-weight: 800; font-size: 22px; color: #4fffb0"><span style="width: 10px; height: 10px; background: #4fffb0; transform: rotate(45deg); display: block"></span>QRMap</p>
        <p style="margin: 0; text-align: center; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 21px; line-height: 1.15">Find your<br>way</p>
        <div class="glow" style="padding: 12px; border-radius: 16px; background: #ffffff"><svg role="img" aria-label="QR code" viewBox="0 0 25 25" width="126" height="126" shape-rendering="crispEdges" style="display: block"><path fill="#0b0d12" d="M0 0h1v1h-1zM1 0h1v1h-1zM2 0h1v1h-1zM3 0h1v1h-1zM4 0h1v1h-1zM5 0h1v1h-1zM6 0h1v1h-1zM8 0h1v1h-1zM9 0h1v1h-1zM10 0h1v1h-1zM11 0h1v1h-1zM12 0h1v1h-1zM14 0h1v1h-1zM15 0h1v1h-1zM18 0h1v1h-1zM19 0h1v1h-1zM20 0h1v1h-1zM21 0h1v1h-1zM22 0h1v1h-1zM23 0h1v1h-1zM24 0h1v1h-1zM0 1h1v1h-1zM6 1h1v1h-1zM10 1h1v1h-1zM11 1h1v1h-1zM18 1h1v1h-1zM24 1h1v1h-1zM0 2h1v1h-1zM2 2h1v1h-1zM3 2h1v1h-1zM4 2h1v1h-1zM6 2h1v1h-1zM9 2h1v1h-1zM11 2h1v1h-1zM14 2h1v1h-1zM15 2h1v1h-1zM16 2h1v1h-1zM18 2h1v1h-1zM20 2h1v1h-1zM21 2h1v1h-1zM22 2h1v1h-1zM24 2h1v1h-1zM0 3h1v1h-1zM2 3h1v1h-1zM3 3h1v1h-1zM4 3h1v1h-1zM6 3h1v1h-1zM8 3h1v1h-1zM10 3h1v1h-1zM12 3h1v1h-1zM13 3h1v1h-1zM14 3h1v1h-1zM15 3h1v1h-1zM18 3h1v1h-1zM20 3h1v1h-1zM21 3h1v1h-1zM22 3h1v1h-1zM24 3h1v1h-1zM0 4h1v1h-1zM2 4h1v1h-1zM3 4h1v1h-1zM4 4h1v1h-1zM6 4h1v1h-1zM8 4h1v1h-1zM9 4h1v1h-1zM10 4h1v1h-1zM11 4h1v1h-1zM12 4h1v1h-1zM13 4h1v1h-1zM14 4h1v1h-1zM15 4h1v1h-1zM16 4h1v1h-1zM18 4h1v1h-1zM20 4h1v1h-1zM21 4h1v1h-1zM22 4h1v1h-1zM24 4h1v1h-1zM0 5h1v1h-1zM6 5h1v1h-1zM8 5h1v1h-1zM11 5h1v1h-1zM12 5h1v1h-1zM13 5h1v1h-1zM18 5h1v1h-1zM24 5h1v1h-1zM0 6h1v1h-1zM1 6h1v1h-1zM2 6h1v1h-1zM3 6h1v1h-1zM4 6h1v1h-1zM5 6h1v1h-1zM6 6h1v1h-1zM8 6h1v1h-1zM10 6h1v1h-1zM12 6h1v1h-1zM14 6h1v1h-1zM16 6h1v1h-1zM18 6h1v1h-1zM19 6h1v1h-1zM20 6h1v1h-1zM21 6h1v1h-1zM22 6h1v1h-1zM23 6h1v1h-1zM24 6h1v1h-1zM8 7h1v1h-1zM9 7h1v1h-1zM10 7h1v1h-1zM12 7h1v1h-1zM15 7h1v1h-1zM16 7h1v1h-1zM0 8h1v1h-1zM4 8h1v1h-1zM6 8h1v1h-1zM7 8h1v1h-1zM8 8h1v1h-1zM9 8h1v1h-1zM10 8h1v1h-1zM16 8h1v1h-1zM17 8h1v1h-1zM18 8h1v1h-1zM19 8h1v1h-1zM20 8h1v1h-1zM21 8h1v1h-1zM24 8h1v1h-1zM0 9h1v1h-1zM1 9h1v1h-1zM2 9h1v1h-1zM3 9h1v1h-1zM4 9h1v1h-1zM5 9h1v1h-1zM9 9h1v1h-1zM10 9h1v1h-1zM12 9h1v1h-1zM13 9h1v1h-1zM14 9h1v1h-1zM15 9h1v1h-1zM16 9h1v1h-1zM17 9h1v1h-1zM20 9h1v1h-1zM21 9h1v1h-1zM23 9h1v1h-1zM0 10h1v1h-1zM1 10h1v1h-1zM2 10h1v1h-1zM4 10h1v1h-1zM6 10h1v1h-1zM8 10h1v1h-1zM12 10h1v1h-1zM14 10h1v1h-1zM15 10h1v1h-1zM17 10h1v1h-1zM19 10h1v1h-1zM21 10h1v1h-1zM22 10h1v1h-1zM1 11h1v1h-1zM2 11h1v1h-1zM3 11h1v1h-1zM4 11h1v1h-1zM5 11h1v1h-1zM7 11h1v1h-1zM9 11h1v1h-1zM10 11h1v1h-1zM14 11h1v1h-1zM15 11h1v1h-1zM16 11h1v1h-1zM17 11h1v1h-1zM18 11h1v1h-1zM22 11h1v1h-1zM23 11h1v1h-1zM0 12h1v1h-1zM1 12h1v1h-1zM2 12h1v1h-1zM4 12h1v1h-1zM5 12h1v1h-1zM6 12h1v1h-1zM8 12h1v1h-1zM9 12h1v1h-1zM10 12h1v1h-1zM11 12h1v1h-1zM17 12h1v1h-1zM18 12h1v1h-1zM21 12h1v1h-1zM22 12h1v1h-1zM23 12h1v1h-1zM24 12h1v1h-1zM0 13h1v1h-1zM2 13h1v1h-1zM4 13h1v1h-1zM7 13h1v1h-1zM8 13h1v1h-1zM12 13h1v1h-1zM14 13h1v1h-1zM15 13h1v1h-1zM16 13h1v1h-1zM20 13h1v1h-1zM23 13h1v1h-1zM6 14h1v1h-1zM8 14h1v1h-1zM10 14h1v1h-1zM11 14h1v1h-1zM12 14h1v1h-1zM14 14h1v1h-1zM15 14h1v1h-1zM16 14h1v1h-1zM18 14h1v1h-1zM19 14h1v1h-1zM20 14h1v1h-1zM21 14h1v1h-1zM22 14h1v1h-1zM2 15h1v1h-1zM4 15h1v1h-1zM9 15h1v1h-1zM10 15h1v1h-1zM11 15h1v1h-1zM14 15h1v1h-1zM19 15h1v1h-1zM20 15h1v1h-1zM22 15h1v1h-1zM23 15h1v1h-1zM0 16h1v1h-1zM1 16h1v1h-1zM2 16h1v1h-1zM3 16h1v1h-1zM4 16h1v1h-1zM6 16h1v1h-1zM8 16h1v1h-1zM12 16h1v1h-1zM15 16h1v1h-1zM16 16h1v1h-1zM17 16h1v1h-1zM18 16h1v1h-1zM19 16h1v1h-1zM20 16h1v1h-1zM21 16h1v1h-1zM22 16h1v1h-1zM8 17h1v1h-1zM14 17h1v1h-1zM16 17h1v1h-1zM20 17h1v1h-1zM0 18h1v1h-1zM1 18h1v1h-1zM2 18h1v1h-1zM3 18h1v1h-1zM4 18h1v1h-1zM5 18h1v1h-1zM6 18h1v1h-1zM8 18h1v1h-1zM10 18h1v1h-1zM13 18h1v1h-1zM14 18h1v1h-1zM16 18h1v1h-1zM18 18h1v1h-1zM20 18h1v1h-1zM0 19h1v1h-1zM6 19h1v1h-1zM12 19h1v1h-1zM14 19h1v1h-1zM15 19h1v1h-1zM16 19h1v1h-1zM20 19h1v1h-1zM21 19h1v1h-1zM22 19h1v1h-1zM23 19h1v1h-1zM24 19h1v1h-1zM0 20h1v1h-1zM2 20h1v1h-1zM3 20h1v1h-1zM4 20h1v1h-1zM6 20h1v1h-1zM8 20h1v1h-1zM9 20h1v1h-1zM10 20h1v1h-1zM11 20h1v1h-1zM13 20h1v1h-1zM14 20h1v1h-1zM16 20h1v1h-1zM17 20h1v1h-1zM18 20h1v1h-1zM19 20h1v1h-1zM20 20h1v1h-1zM21 20h1v1h-1zM22 20h1v1h-1zM23 20h1v1h-1zM24 20h1v1h-1zM0 21h1v1h-1zM2 21h1v1h-1zM3 21h1v1h-1zM4 21h1v1h-1zM6 21h1v1h-1zM10 21h1v1h-1zM12 21h1v1h-1zM14 21h1v1h-1zM17 21h1v1h-1zM18 21h1v1h-1zM19 21h1v1h-1zM22 21h1v1h-1zM23 21h1v1h-1zM24 21h1v1h-1zM0 22h1v1h-1zM2 22h1v1h-1zM3 22h1v1h-1zM4 22h1v1h-1zM6 22h1v1h-1zM10 22h1v1h-1zM11 22h1v1h-1zM12 22h1v1h-1zM13 22h1v1h-1zM14 22h1v1h-1zM15 22h1v1h-1zM16 22h1v1h-1zM17 22h1v1h-1zM18 22h1v1h-1zM21 22h1v1h-1zM23 22h1v1h-1zM0 23h1v1h-1zM6 23h1v1h-1zM11 23h1v1h-1zM13 23h1v1h-1zM17 23h1v1h-1zM19 23h1v1h-1zM20 23h1v1h-1zM21 23h1v1h-1zM22 23h1v1h-1zM23 23h1v1h-1zM0 24h1v1h-1zM1 24h1v1h-1zM2 24h1v1h-1zM3 24h1v1h-1zM4 24h1v1h-1zM5 24h1v1h-1zM6 24h1v1h-1zM8 24h1v1h-1zM9 24h1v1h-1zM10 24h1v1h-1zM12 24h1v1h-1zM13 24h1v1h-1zM15 24h1v1h-1zM17 24h1v1h-1zM18 24h1v1h-1zM22 24h1v1h-1zM23 24h1v1h-1zM24 24h1v1h-1z"/></svg></div>
        <p style="margin: 0; text-align: center; font-size: 13px; line-height: 1.4; color: #b4bcc9">Scan with<br>your camera</p>
        <div style="margin-top: auto; width: 100%; display: flex; flex-direction: column; gap: 8px; font-size: 13px">
          <span style="display: flex; justify-content: space-between; padding: 8px 10px; border-radius: 8px; background: #0b0d12"><span>Emergency</span><span style="color: #4fffb0">→</span></span>
          <span style="display: flex; justify-content: space-between; padding: 8px 10px; border-radius: 8px; background: #0b0d12"><span>Elevators</span><span style="color: #4fffb0">↑</span></span>
        </div>
      </div>
      <div style="position: absolute; left: 92px; bottom: 0; width: 86px; height: 14px; border-radius: 0 0 10px 10px; background: #1b1f29"></div>
      <div style="position: absolute; right: 0; top: 50px; width: 190px; padding: 18px; border-radius: 16px; background: #eef1f5; color: #0b0d12; box-shadow: 0 30px 70px rgba(0,0,0,.5); display: flex; flex-direction: column; gap: 10px">
        <p style="margin: 0; font-size: 12px; font-weight: 700; letter-spacing: .12em; color: #0f7a3a">LEVEL 1 · DOOR 112</p>
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px; line-height: 1.1">Maternity</p>
        <div style="display: flex; align-items: center; gap: 10px; padding-top: 10px; border-top: 1px solid #d6ddd3">
          <div style="padding: 4px; background: #fff; border-radius: 6px; box-shadow: 0 0 0 1px #d6ddd3"><svg role="img" aria-label="QR code" viewBox="0 0 25 25" width="44" height="44" shape-rendering="crispEdges" style="display: block"><path fill="#0b0d12" d="M0 0h1v1h-1zM1 0h1v1h-1zM2 0h1v1h-1zM3 0h1v1h-1zM4 0h1v1h-1zM5 0h1v1h-1zM6 0h1v1h-1zM8 0h1v1h-1zM9 0h1v1h-1zM10 0h1v1h-1zM11 0h1v1h-1zM12 0h1v1h-1zM14 0h1v1h-1zM15 0h1v1h-1zM18 0h1v1h-1zM19 0h1v1h-1zM20 0h1v1h-1zM21 0h1v1h-1zM22 0h1v1h-1zM23 0h1v1h-1zM24 0h1v1h-1zM0 1h1v1h-1zM6 1h1v1h-1zM10 1h1v1h-1zM11 1h1v1h-1zM18 1h1v1h-1zM24 1h1v1h-1zM0 2h1v1h-1zM2 2h1v1h-1zM3 2h1v1h-1zM4 2h1v1h-1zM6 2h1v1h-1zM9 2h1v1h-1zM11 2h1v1h-1zM14 2h1v1h-1zM15 2h1v1h-1zM16 2h1v1h-1zM18 2h1v1h-1zM20 2h1v1h-1zM21 2h1v1h-1zM22 2h1v1h-1zM24 2h1v1h-1zM0 3h1v1h-1zM2 3h1v1h-1zM3 3h1v1h-1zM4 3h1v1h-1zM6 3h1v1h-1zM8 3h1v1h-1zM10 3h1v1h-1zM12 3h1v1h-1zM13 3h1v1h-1zM14 3h1v1h-1zM15 3h1v1h-1zM18 3h1v1h-1zM20 3h1v1h-1zM21 3h1v1h-1zM22 3h1v1h-1zM24 3h1v1h-1zM0 4h1v1h-1zM2 4h1v1h-1zM3 4h1v1h-1zM4 4h1v1h-1zM6 4h1v1h-1zM8 4h1v1h-1zM9 4h1v1h-1zM10 4h1v1h-1zM11 4h1v1h-1zM12 4h1v1h-1zM13 4h1v1h-1zM14 4h1v1h-1zM15 4h1v1h-1zM16 4h1v1h-1zM18 4h1v1h-1zM20 4h1v1h-1zM21 4h1v1h-1zM22 4h1v1h-1zM24 4h1v1h-1zM0 5h1v1h-1zM6 5h1v1h-1zM8 5h1v1h-1zM11 5h1v1h-1zM12 5h1v1h-1zM13 5h1v1h-1zM18 5h1v1h-1zM24 5h1v1h-1zM0 6h1v1h-1zM1 6h1v1h-1zM2 6h1v1h-1zM3 6h1v1h-1zM4 6h1v1h-1zM5 6h1v1h-1zM6 6h1v1h-1zM8 6h1v1h-1zM10 6h1v1h-1zM12 6h1v1h-1zM14 6h1v1h-1zM16 6h1v1h-1zM18 6h1v1h-1zM19 6h1v1h-1zM20 6h1v1h-1zM21 6h1v1h-1zM22 6h1v1h-1zM23 6h1v1h-1zM24 6h1v1h-1zM8 7h1v1h-1zM9 7h1v1h-1zM10 7h1v1h-1zM12 7h1v1h-1zM15 7h1v1h-1zM16 7h1v1h-1zM0 8h1v1h-1zM4 8h1v1h-1zM6 8h1v1h-1zM7 8h1v1h-1zM8 8h1v1h-1zM9 8h1v1h-1zM10 8h1v1h-1zM16 8h1v1h-1zM17 8h1v1h-1zM18 8h1v1h-1zM19 8h1v1h-1zM20 8h1v1h-1zM21 8h1v1h-1zM24 8h1v1h-1zM0 9h1v1h-1zM1 9h1v1h-1zM2 9h1v1h-1zM3 9h1v1h-1zM4 9h1v1h-1zM5 9h1v1h-1zM9 9h1v1h-1zM10 9h1v1h-1zM12 9h1v1h-1zM13 9h1v1h-1zM14 9h1v1h-1zM15 9h1v1h-1zM16 9h1v1h-1zM17 9h1v1h-1zM20 9h1v1h-1zM21 9h1v1h-1zM23 9h1v1h-1zM0 10h1v1h-1zM1 10h1v1h-1zM2 10h1v1h-1zM4 10h1v1h-1zM6 10h1v1h-1zM8 10h1v1h-1zM12 10h1v1h-1zM14 10h1v1h-1zM15 10h1v1h-1zM17 10h1v1h-1zM19 10h1v1h-1zM21 10h1v1h-1zM22 10h1v1h-1zM1 11h1v1h-1zM2 11h1v1h-1zM3 11h1v1h-1zM4 11h1v1h-1zM5 11h1v1h-1zM7 11h1v1h-1zM9 11h1v1h-1zM10 11h1v1h-1zM14 11h1v1h-1zM15 11h1v1h-1zM16 11h1v1h-1zM17 11h1v1h-1zM18 11h1v1h-1zM22 11h1v1h-1zM23 11h1v1h-1zM0 12h1v1h-1zM1 12h1v1h-1zM2 12h1v1h-1zM4 12h1v1h-1zM5 12h1v1h-1zM6 12h1v1h-1zM8 12h1v1h-1zM9 12h1v1h-1zM10 12h1v1h-1zM11 12h1v1h-1zM17 12h1v1h-1zM18 12h1v1h-1zM21 12h1v1h-1zM22 12h1v1h-1zM23 12h1v1h-1zM24 12h1v1h-1zM0 13h1v1h-1zM2 13h1v1h-1zM4 13h1v1h-1zM7 13h1v1h-1zM8 13h1v1h-1zM12 13h1v1h-1zM14 13h1v1h-1zM15 13h1v1h-1zM16 13h1v1h-1zM20 13h1v1h-1zM23 13h1v1h-1zM6 14h1v1h-1zM8 14h1v1h-1zM10 14h1v1h-1zM11 14h1v1h-1zM12 14h1v1h-1zM14 14h1v1h-1zM15 14h1v1h-1zM16 14h1v1h-1zM18 14h1v1h-1zM19 14h1v1h-1zM20 14h1v1h-1zM21 14h1v1h-1zM22 14h1v1h-1zM2 15h1v1h-1zM4 15h1v1h-1zM9 15h1v1h-1zM10 15h1v1h-1zM11 15h1v1h-1zM14 15h1v1h-1zM19 15h1v1h-1zM20 15h1v1h-1zM22 15h1v1h-1zM23 15h1v1h-1zM0 16h1v1h-1zM1 16h1v1h-1zM2 16h1v1h-1zM3 16h1v1h-1zM4 16h1v1h-1zM6 16h1v1h-1zM8 16h1v1h-1zM12 16h1v1h-1zM15 16h1v1h-1zM16 16h1v1h-1zM17 16h1v1h-1zM18 16h1v1h-1zM19 16h1v1h-1zM20 16h1v1h-1zM21 16h1v1h-1zM22 16h1v1h-1zM8 17h1v1h-1zM14 17h1v1h-1zM16 17h1v1h-1zM20 17h1v1h-1zM0 18h1v1h-1zM1 18h1v1h-1zM2 18h1v1h-1zM3 18h1v1h-1zM4 18h1v1h-1zM5 18h1v1h-1zM6 18h1v1h-1zM8 18h1v1h-1zM10 18h1v1h-1zM13 18h1v1h-1zM14 18h1v1h-1zM16 18h1v1h-1zM18 18h1v1h-1zM20 18h1v1h-1zM0 19h1v1h-1zM6 19h1v1h-1zM12 19h1v1h-1zM14 19h1v1h-1zM15 19h1v1h-1zM16 19h1v1h-1zM20 19h1v1h-1zM21 19h1v1h-1zM22 19h1v1h-1zM23 19h1v1h-1zM24 19h1v1h-1zM0 20h1v1h-1zM2 20h1v1h-1zM3 20h1v1h-1zM4 20h1v1h-1zM6 20h1v1h-1zM8 20h1v1h-1zM9 20h1v1h-1zM10 20h1v1h-1zM11 20h1v1h-1zM13 20h1v1h-1zM14 20h1v1h-1zM16 20h1v1h-1zM17 20h1v1h-1zM18 20h1v1h-1zM19 20h1v1h-1zM20 20h1v1h-1zM21 20h1v1h-1zM22 20h1v1h-1zM23 20h1v1h-1zM24 20h1v1h-1zM0 21h1v1h-1zM2 21h1v1h-1zM3 21h1v1h-1zM4 21h1v1h-1zM6 21h1v1h-1zM10 21h1v1h-1zM12 21h1v1h-1zM14 21h1v1h-1zM17 21h1v1h-1zM18 21h1v1h-1zM19 21h1v1h-1zM22 21h1v1h-1zM23 21h1v1h-1zM24 21h1v1h-1zM0 22h1v1h-1zM2 22h1v1h-1zM3 22h1v1h-1zM4 22h1v1h-1zM6 22h1v1h-1zM10 22h1v1h-1zM11 22h1v1h-1zM12 22h1v1h-1zM13 22h1v1h-1zM14 22h1v1h-1zM15 22h1v1h-1zM16 22h1v1h-1zM17 22h1v1h-1zM18 22h1v1h-1zM21 22h1v1h-1zM23 22h1v1h-1zM0 23h1v1h-1zM6 23h1v1h-1zM11 23h1v1h-1zM13 23h1v1h-1zM17 23h1v1h-1zM19 23h1v1h-1zM20 23h1v1h-1zM21 23h1v1h-1zM22 23h1v1h-1zM23 23h1v1h-1zM0 24h1v1h-1zM1 24h1v1h-1zM2 24h1v1h-1zM3 24h1v1h-1zM4 24h1v1h-1zM5 24h1v1h-1zM6 24h1v1h-1zM8 24h1v1h-1zM9 24h1v1h-1zM10 24h1v1h-1zM12 24h1v1h-1zM13 24h1v1h-1zM15 24h1v1h-1zM17 24h1v1h-1zM18 24h1v1h-1zM22 24h1v1h-1zM23 24h1v1h-1zM24 24h1v1h-1z"/></svg></div>
          <p style="margin: 0; font-size: 12px; line-height: 1.35; color: #4a5260">You are in the right place</p>
        </div>
      </div>
      <div style="position: absolute; right: 24px; top: 300px; width: 160px; padding: 14px 16px; border-radius: 14px; background: #4fffb0; color: #0b0d12; box-shadow: 0 24px 50px rgba(0,0,0,.4)">
        <p style="margin: 0; font-size: 12px; font-weight: 700; letter-spacing: .1em">DIRECTIONS</p>
        <p style="margin: 6px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 18px; line-height: 1.25">Radiology →<br>← Pharmacy</p>
      </div>
    </div>
  </div>
</section>

<!-- DEUX FAÇONS -->
<section style="background: #f4f6f3; color: #10141b">
  <div style="max-width: 1240px; margin: 0 auto; padding: 110px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #0f7a3a"><span style="width: 8px; height: 8px; background: #0f7a3a; transform: rotate(45deg); display: block"></span>Two ways to work with us</p>
    <h2 style="margin: 0; max-width: 860px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(32px, 3.6vw, 50px); line-height: 1.08; letter-spacing: -0.025em">On its own or with QRMap:<br>you choose.</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(380px, 100%), 1fr)); gap: 20px; margin-top: 52px">
      <div style="padding: 36px; border-radius: 26px; background: #ffffff; border: 1px solid #e1e6df">
        <p style="margin: 0; font-size: 13px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4a5260">Option 1</p>
        <p style="margin: 10px 0 0; font-family: 'Space Grotesk', sans-serif; font-size: 26px; font-weight: 700">Classic signage</p>
        <p style="margin: 14px 0 0; font-size: 17px; line-height: 1.6; color: #4a5260">Totems, maps, directional signs and door plates, designed for your building and installed by our team. Complete signage, with no app and no QR code.</p>
        <p style="margin: 18px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260"><strong style="color: #10141b">Ideal if</strong> you are renewing your signage or opening a new building.</p>
      </div>
      <div style="padding: 36px; border-radius: 26px; background: #10141b; color: #eef1f5; border: 1px solid #2f5a45">
        <p style="margin: 0; font-size: 13px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0">Option 2</p>
        <p style="margin: 10px 0 0; font-family: 'Space Grotesk', sans-serif; font-size: 26px; font-weight: 700">Signage + QRMap navigation</p>
        <p style="margin: 14px 0 0; font-size: 17px; line-height: 1.6; color: #b4bcc9">The same signage, with a QR code on key signs: visitors scan it and follow step-by-step directions on their phone. Same names and numbering on the walls and in the app.</p>
        <p style="margin: 18px 0 0; font-size: 16px; line-height: 1.6; color: #b4bcc9"><strong style="color: #eef1f5">Ideal if</strong> your building is large, spread over several floors, or changes often.</p>
      </div>
    </div>
    <p style="margin: 26px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">Starting with signage only? Our signs are designed to take a QR code, so QRMap can be added later without redoing everything.</p>
  </div>
</section>

<!-- CE QUE NOUS FOURNISSONS -->
<section style="background: #0b0d12">
  <div style="max-width: 1240px; margin: 0 auto; padding: 120px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0"><span style="width: 8px; height: 8px; background: #4fffb0; transform: rotate(45deg); display: block"></span>What we provide</p>
    <h2 style="margin: 0; max-width: 820px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(32px, 3.6vw, 50px); line-height: 1.08; letter-spacing: -0.025em">Everything you need<br><span style="color: #4fffb0">on your walls.</span></h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 20px; margin-top: 56px">
      <article style="padding: 30px; border-radius: 26px; background: #121722; border: 1px solid #252c3a; display: flex; flex-direction: column; gap: 14px">
        <span style="width: 48px; height: 48px; border-radius: 14px; background: rgba(79,255,176,.12); display: grid; place-items: center"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="17" rx="2"/><path d="M10 22h4M12 19v3M10 7h4M10 11h4"/></svg></span>
        <h3 style="margin: 4px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">Entrance totems and welcome signs</h3>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">The visitor's first landmark: department names and main directions, at the entrance and in lobbies.</p>
        <ul style="list-style: none; margin: 4px 0 0; padding: 0; display: flex; flex-direction: column; gap: 8px"><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Totems, wall panels, roll-up banners</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Readable from a distance, in your organisation's colours</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>With QRMap: a QR code to continue on the phone</span></li></ul>
      </article>
      <article style="padding: 30px; border-radius: 26px; background: #121722; border: 1px solid #252c3a; display: flex; flex-direction: column; gap: 14px">
        <span style="width: 48px; height: 48px; border-radius: 14px; background: rgba(79,255,176,.12); display: grid; place-items: center"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3z"/><path d="M9 3v15M15 6v15"/></svg></span>
        <h3 style="margin: 4px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">“You are here” map</h3>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">A large map at the entrance and on landings to understand the building at a glance.</p>
        <ul style="list-style: none; margin: 4px 0 0; padding: 0; display: flex; flex-direction: column; gap: 8px"><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Floors, departments and landmarks</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Exact “you are here” position</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>With QRMap: identical to the map on the phone</span></li></ul>
      </article>
      <article style="padding: 30px; border-radius: 26px; background: #121722; border: 1px solid #252c3a; display: flex; flex-direction: column; gap: 14px">
        <span style="width: 48px; height: 48px; border-radius: 14px; background: rgba(79,255,176,.12); display: grid; place-items: center"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/><path d="M5 5v14"/></svg></span>
        <h3 style="margin: 4px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">Directional signs</h3>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">Readable signs at junctions, in corridors and on landings, so nobody hesitates.</p>
        <ul style="list-style: none; margin: 4px 0 0; padding: 0; display: flex; flex-direction: column; gap: 8px"><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Elevators, stairs, exits, departments</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Placed at the key decision points of the route</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>With QRMap: fewer signs, the details are on the phone</span></li></ul>
      </article>
      <article style="padding: 30px; border-radius: 26px; background: #121722; border: 1px solid #252c3a; display: flex; flex-direction: column; gap: 14px">
        <span style="width: 48px; height: 48px; border-radius: 14px; background: rgba(79,255,176,.12); display: grid; place-items: center"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v17M3 21h18"/><path d="M9 9h6M9 13h6"/></svg></span>
        <h3 style="margin: 4px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">Door and department plates</h3>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">The last metre: visitors reach the door QRMap points to, and the plate confirms they are in the right place.</p>
        <ul style="list-style: none; margin: 4px 0 0; padding: 0; display: flex; flex-direction: column; gap: 8px"><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Clear, consistent numbering</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Department name and, if needed, opening hours</span></li><li style="display: flex; gap: 10px; font-size: 15px; line-height: 1.5; color: #b4bcc9"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg><span>Replace a single plate when something changes</span></li></ul>
      </article>
    </div>
    <p style="margin: 30px 0 0; font-size: 16px; line-height: 1.6; color: #9aa3b2">Everything is made in your colours, with your logo, in English and French if you welcome an international audience.</p>
  </div>
</section>

<!-- DÉROULEMENT -->
<section style="background: #f4f6f3; color: #10141b">
  <div style="max-width: 1240px; margin: 0 auto; padding: 110px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #0f7a3a"><span style="width: 8px; height: 8px; background: #0f7a3a; transform: rotate(45deg); display: block"></span>How it works</p>
    <h2 style="margin: 0; max-width: 760px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(32px, 3.6vw, 50px); line-height: 1.08; letter-spacing: -0.025em">From site visit to installation,<br>one single team.</h2>
    <ol style="list-style: none; margin: 52px 0 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(240px, 100%), 1fr)); gap: 20px">
        <li style="padding: 28px; border-radius: 24px; background: #10141b; color: #eef1f5">
          <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 40px; color: #4fffb0">01</p>
          <p style="margin: 12px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 20px">Site visit</p>
          <p style="margin: 8px 0 0; font-size: 15px; line-height: 1.55; color: #b4bcc9">We walk the site with you: entrances, junctions, elevators, the most visited departments.</p>
        </li>
        <li style="padding: 28px; border-radius: 24px; background: #10141b; color: #eef1f5">
          <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 40px; color: #4fffb0">02</p>
          <p style="margin: 12px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 20px">Signage plan</p>
          <p style="margin: 8px 0 0; font-size: 15px; line-height: 1.55; color: #b4bcc9">We define the location, content and format of every sign. You approve the mock-ups before production.</p>
        </li>
        <li style="padding: 28px; border-radius: 24px; background: #10141b; color: #eef1f5">
          <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 40px; color: #4fffb0">03</p>
          <p style="margin: 12px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 20px">Production</p>
          <p style="margin: 8px 0 0; font-size: 15px; line-height: 1.55; color: #b4bcc9">Holders, maps and signs are produced in your organisation's colours, in English and, if needed, French.</p>
        </li>
        <li style="padding: 28px; border-radius: 24px; background: #10141b; color: #eef1f5">
          <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 40px; color: #4fffb0">04</p>
          <p style="margin: 12px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 20px">Installation and checks</p>
          <p style="margin: 8px 0 0; font-size: 15px; line-height: 1.55; color: #b4bcc9">We install everything and check every sign on site, and every QR code if you chose QRMap.</p>
        </li>
    </ol>
  </div>
</section>

<!-- NIVEAUX D'ACCOMPAGNEMENT -->
<section style="background: #0d1016; border-top: 1px solid #1c212c">
  <div style="max-width: 1240px; margin: 0 auto; padding: 120px 32px">
    <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0"><span style="width: 8px; height: 8px; background: #4fffb0; transform: rotate(45deg); display: block"></span>Our packages</p>
    <h2 style="margin: 0; max-width: 760px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(32px, 3.6vw, 50px); line-height: 1.08; letter-spacing: -0.025em">A package that fits your building.</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(320px, 100%), 1fr)); gap: 22px; margin-top: 52px">
      <div style="padding: 36px; border-radius: 28px; background: #121722; border: 1px solid #252c3a; display: flex; flex-direction: column; gap: 18px">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 28px">Signage</p>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">Complete classic signage, designed, produced and installed for your building.</p>
        <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 12px; font-size: 16px">
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Site visit and signage plan</li>
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Totems, “you are here” maps and directional signs</li>
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Door and department plates</li>
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>On-site installation and checks</li>
        </ul>
        <p style="margin: auto 0 0; padding-top: 18px; border-top: 1px solid #252c3a; font-size: 16px; color: #9aa3b2">Quote after site visit</p>
      </div>
      <div style="padding: 36px; border-radius: 28px; background: radial-gradient(500px 260px at 100% 0%, rgba(79,255,176,.14), transparent 70%), #121722; border: 1px solid #2f5a45; display: flex; flex-direction: column; gap: 18px">
        <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 28px; color: #4fffb0">Signage + QRMap</p>
        <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #b4bcc9">Signage and indoor navigation, designed together.</p>
        <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 12px; font-size: 16px">
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Everything in the Signage package</li>
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>QR codes on key signs</li>
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>QRMap map, AI guide and step-by-step directions</li>
          <li style="display: flex; gap: 10px"><svg aria-hidden="true" style="flex: none; margin-top: 3px" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4fffb0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>Same names and numbering everywhere</li>
        </ul>
        <p style="margin: auto 0 0; padding-top: 18px; border-top: 1px solid #2f5a45; font-size: 16px; color: #9aa3b2">Quote after site visit · <a href="/en#simulateur" style="color: #4fffb0">try the QRMap calculator</a></p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section style="background: #f4f6f3; color: #10141b">
  <div style="max-width: 1240px; margin: 0 auto; padding: 110px 32px">
    <h2 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(30px, 3.2vw, 44px); line-height: 1.1">Frequently asked questions</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(420px, 100%), 1fr)); gap: 0 56px; margin-top: 36px">
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">Do I need QRMap to order signage?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">No. Signage can be ordered on its own. If you want to add QRMap navigation later, our signs are designed to take a QR code.</p>
      </div>
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">And the other way round, QRMap without your signage?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">That works too: you can print the QR codes we provide and put them on your existing signage.</p>
      </div>
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">What happens when a department moves?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">We only replace the plates and signs concerned. With QRMap, the map is also updated remotely and the QR codes already in place keep working.</p>
      </div>
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">Can you work with our printer or brand guidelines?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">Yes. We can supply print-ready files to your provider, and we follow your logo and colours.</p>
      </div>
      <div style="padding: 26px 0; border-top: 1px solid #d6ddd3">
        <p style="margin: 0; font-size: 19px; font-weight: 700">What about safety signage?</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #4a5260">Regulatory signs (emergency exits, fire extinguishers) remain your organisation's responsibility. We take them into account in the plan so we never hide or contradict them.</p>
      </div>
    </div>
  </div>
</section>

<!-- APPEL FINAL -->
<section style="background: #0b0d12">
  <div style="max-width: 900px; margin: 0 auto; padding: 120px 32px; text-align: center">
    <h2 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(34px, 4vw, 56px); line-height: 1.06; letter-spacing: -0.03em">Let's talk about your walls<br><span style="color: #4fffb0">and your corridors.</span></h2>
    <p style="margin: 22px auto 0; max-width: 560px; font-size: 18px; line-height: 1.6; color: #b4bcc9">We come and see your building, then propose a signage plan and a quote.</p>
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 14px; margin-top: 38px">
      <a href="mailto:contact@qrmap.app?subject=QRMap%20signage%20%E2%80%94%20site%20visit%20request" style="padding: 18px 28px; border-radius: 999px; background: #4fffb0; color: #0b0d12; font-weight: 700; font-size: 17px">Request a visit</a>
      <a href="https://wa.me/237695249549?text=Hello%20QRMap%2C%20I%20would%20like%20a%20signage%20quote%20for%20my%20building." style="padding: 18px 26px; border-radius: 999px; border: 1px solid #343b49; color: #eef1f5; font-weight: 600; font-size: 17px">WhatsApp +237 695 249 549</a>
    </div>
  </div>
</section>

@endsection
