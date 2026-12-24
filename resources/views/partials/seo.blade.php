{{-- resources/views/partials/seo.blade.php
     Balises pour Google et les partages, communes à toutes les pages publiques.
     @include('partials.seo', ['title', 'description', 'ogTitle' => null, 'image' => null, 'type' => 'website', 'graph' => [], 'noindex' => false]) --}}
@php
  $seoEn    = \App\Http\Middleware\SiteLocale::isEn();
  $seoUrl   = \App\Support\Seo::canonical();
  $seoAlt   = \App\Support\Seo::alternates();
  $seoImage = !empty($image) ? (str_starts_with($image, 'http') ? $image : \App\Support\Seo::abs($image)) : \App\Support\Seo::abs('/images/seo/partage-' . ($seoEn ? 'en' : 'fr') . '.jpg');
  $seoOg    = !empty($ogTitle) ? $ogTitle : $title;
@endphp
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ !empty($noindex) ? 'noindex' : 'index, follow, max-image-preview:large' }}">
<link rel="canonical" href="{{ $seoUrl }}">
@if ($seoAlt)
<link rel="alternate" hreflang="fr" href="{{ $seoAlt['fr'] }}">
<link rel="alternate" hreflang="en" href="{{ $seoAlt['en'] }}">
<link rel="alternate" hreflang="x-default" href="{{ $seoAlt['fr'] }}">
@endif
<meta property="og:type" content="{{ $type ?? 'website' }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:site_name" content="QRMap">
<meta property="og:title" content="{{ $seoOg }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:locale" content="{{ $seoEn ? 'en_US' : 'fr_FR' }}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" sizes="192x192" href="/images/seo/qrmap-192.png">
@if (config('qrmap.google_verification'))
<meta name="google-site-verification" content="{{ config('qrmap.google_verification') }}">
@endif
<script type="application/ld+json">{!! \App\Support\Seo::graph($graph ?? []) !!}</script>
