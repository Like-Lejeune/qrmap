{{-- resources/views/en/confidentialite.blade.php — English version of confidentialite.blade.php (keep both in sync) --}}
@extends('layouts.site')

@section('title', 'Privacy policy — QRMap')
@section('description', "What data QRMap collects, why, how long it is kept and how to exercise your rights.")

@section('content')
@include('partials.page-hero', ['kicker' => 'Personal data', 'title' => 'Privacy policy', 'lead' => "In short: to guide you, QRMap needs neither your name, nor your GPS location, nor an account. Last updated: December 23, 2026. This is a translation; the French version prevails in case of discrepancy."])

<section style="background: #f4f6f3">
  <div class="prose" style="max-width: 860px; margin: 0 auto; padding: 40px 32px 110px">

    <h2>Who is responsible for your data?</h2>
    <p><strong>QRMap</strong>, Yaoundé, Cameroon, is the controller for the processing described here. For any question: <a href="mailto:contact@qrmap.app">contact@qrmap.app</a>.</p>
    <p>Organisations that use QRMap (hospitals, government offices, companies…) remain responsible for the information they publish on their floor plans.</p>

    <h2>What data, and what for?</h2>

    <h3>1. When you scan a QR code and navigate a building</h3>
    <p>No account, no name, no GPS location. To measure use of the service and protect it against abuse, we record for each scan:</p>
    <ul>
      <li>the date and time of the scan, and the QR code scanned;</li>
      <li>the type of device (mobile, tablet, computer) and the browser used;</li>
      <li>the IP address of the connection.</li>
    </ul>
    <p>This data is used to produce visitor statistics for the organisation (number of scans, most searched destinations) and to keep the service secure. It is <strong>automatically deleted after 12 months</strong>.</p>
    <p>Your route is calculated on your phone or on our servers from the building's floor plan; your journey is not linked to your identity.</p>

    <h3>2. When you use the AI guide</h3>
    <p>The question you type or dictate (for example “Where is radiology?”) is sent, together with the building's floor plan, to an artificial intelligence model provider to generate the answer. QRMap does not keep a history of your conversations.</p>
    <p><strong>Do not include personal or medical information</strong> in your questions: it is not needed to guide you.</p>

    <h3>3. When you contact us or use the calculator</h3>
    <p>If you fill in the contact form, we receive the information you enter: name, organisation, phone, email, building type and message, and, where applicable, the parameters of your simulation.</p>
    <p>It is used only to reply to you and prepare a proposal. It is kept <strong>for 3 years after our last exchange</strong>, then deleted. It is never sold or transferred.</p>
    <p>If you message us on WhatsApp, your message goes through that service, which has its own terms.</p>

    <h3>4. Website analytics</h3>
    <p>The qrmap.app website uses Google Analytics to count visits and understand which pages are useful. Google may set cookies for this purpose. You can refuse them at any time in your browser settings.</p>

    <h2>Who is this data shared with?</h2>
    <ul>
      <li><strong>The organisation</strong> whose QR code you scanned only receives aggregate statistics, never your IP address.</li>
      <li><strong>Our technical providers</strong>, only as far as necessary: hosting (Hostinger), the AI model provider for the guide, and Google for analytics.</li>
    </ul>
    <p>Some of these providers are located outside Cameroon. These transfers comply with applicable law.</p>

    <h2>Security</h2>
    <p>Exchanges with the website are encrypted (HTTPS). Access to data is limited to the team members who need it.</p>

    <h2>Your rights</h2>
    <p>Under <strong>Law No. 2024/017 of December 23, 2024 on the protection of personal data in Cameroon</strong>, you can request access to your data, its correction or deletion, or object to its processing.</p>
    <p>Write to us at <a href="mailto:contact@qrmap.app">contact@qrmap.app</a>; we reply within one month. You can also contact the Cameroonian personal data protection authority.</p>

    <h2>Changes</h2>
    <p>This policy may change as the service evolves. The date of the last update is shown at the top of the page.</p>
  </div>
</section>
@endsection
