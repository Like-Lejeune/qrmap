{{-- resources/views/en/mentions-legales.blade.php — English version of mentions-legales.blade.php (keep both in sync) --}}
@extends('layouts.site')

@section('title', 'Legal notice — QRMap')
@section('description', "Legal notice for qrmap.app: publisher, hosting provider, intellectual property and governing law.")

@section('content')
@include('partials.page-hero', ['kicker' => 'Legal information', 'title' => 'Legal notice', 'lead' => 'Last updated: December 23, 2026. This is a translation; the French version prevails in case of discrepancy.'])

<section style="background: #f4f6f3">
  <div class="prose" style="max-width: 860px; margin: 0 auto; padding: 40px 32px 110px">

    <h2>Publisher</h2>
    <p>The <strong>qrmap.app</strong> website and the QRMap service are published by <strong>QRMap</strong>, Yaoundé, Cameroon.</p>
    <ul>
      <li>Legal form and registration: [to be completed — legal form, RCCM and NIU numbers]</li>
      <li>Address: [to be completed — postal address], Yaoundé, Cameroon</li>
      <li>Email: <a href="mailto:contact@qrmap.app">contact@qrmap.app</a></li>
      <li>Phone / WhatsApp: <a href="https://wa.me/237695249549">+237 695 249 549</a></li>
    </ul>
    <p><strong>Publication director:</strong> Yves Jourdan Fouda Ondoa, founder.</p>

    <h2>Hosting</h2>
    <p>The website is hosted by <strong>Hostinger International Ltd.</strong>, 61 Lordou Vironos Street, 6023 Larnaca, Cyprus — <a href="https://www.hostinger.com" rel="noopener">www.hostinger.com</a>.</p>

    <h2>Intellectual property</h2>
    <p>The QRMap name, logo, texts, illustrations, screenshots, videos and software available on this website are the property of QRMap unless stated otherwise. Any full or partial reproduction or reuse without prior written permission is prohibited.</p>
    <p>The building floor plans shown in the service belong to the organisations that entrusted them to QRMap; they are used only to provide navigation inside those buildings.</p>

    <h2>Liability</h2>
    <p>QRMap strives to provide accurate information and reliable routes. Routes are offered as a wayfinding aid: they are based on the plans supplied by each organisation and do not replace regulatory signage or the safety and evacuation instructions displayed on site.</p>
    <p>Calculator estimates are indicative and depend on the assumptions entered; only a signed quote is binding on QRMap.</p>

    <h2>Links</h2>
    <p>This website may contain links to third-party websites. QRMap has no control over their content and accepts no responsibility for it.</p>

    <h2>Personal data</h2>
    <p>How we process your data is described in our <a href="/en/privacy">privacy policy</a>.</p>

    <h2>Governing law</h2>
    <p>This legal notice is governed by Cameroonian law. Failing an amicable settlement, any dispute falls within the jurisdiction of the competent courts of Yaoundé.</p>
  </div>
</section>
@endsection
