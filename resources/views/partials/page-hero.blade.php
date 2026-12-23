{{-- resources/views/partials/page-hero.blade.php
     Bandeau de titre des pages secondaires.
     @include('partials.page-hero', ['kicker' => '…', 'title' => '…', 'lead' => '…']) --}}
<section style="position: relative; overflow: hidden; background: radial-gradient(800px 420px at 80% 0%, rgba(79,255,176,.10), transparent 70%), #0b0d12; border-bottom: 1px solid #1c212c">
  <div aria-hidden="true" style="position: absolute; inset: 0; background-image: linear-gradient(#ffffff07 1px, transparent 1px), linear-gradient(90deg, #ffffff07 1px, transparent 1px); background-size: 56px 56px"></div>
  <div style="position: relative; max-width: {{ $width ?? '860px' }}; margin: 0 auto; padding: 80px 32px 70px">
    @isset($kicker)
      <p style="margin: 0 0 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #4fffb0"><span style="width: 8px; height: 8px; background: #4fffb0; transform: rotate(45deg); display: block"></span>{{ $kicker }}</p>
    @endisset
    <h1 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(36px, 4.4vw, 56px); line-height: 1.06; letter-spacing: -0.03em">{{ $title }}</h1>
    @isset($lead)
      <p style="margin: 20px 0 0; max-width: 640px; font-size: 19px; line-height: 1.6; color: #b4bcc9">{{ $lead }}</p>
    @endisset
  </div>
</section>
