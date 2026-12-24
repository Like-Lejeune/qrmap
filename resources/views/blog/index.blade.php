{{-- resources/views/blog/index.blade.php --}}
@extends('layouts.site')
@php($en = \App\Http\Middleware\SiteLocale::isEn())

@php($pg = $posts->currentPage())
@section('title', ($en ? 'Wayfinding and indoor navigation blog' : 'Blog : orientation et navigation dans les bâtiments') . ($pg > 1 ? ' — page ' . $pg : '') . ' | QRMap')
@section('description', $en ? 'Practical advice on helping visitors find their way in hospitals, offices and campuses, plus what is new in QRMap.' : "Conseils pour aider les visiteurs à s'orienter dans un hôpital, une administration ou un campus, et nouveautés de QRMap.")
@php($seoGraph = [\App\Support\Seo::breadcrumb([['Blog', $en ? '/en/blog' : '/blog']])])
@push('head')
<link rel="alternate" type="application/rss+xml" title="{{ $en ? 'QRMap Blog' : 'Blog QRMap' }}" href="{{ route($en ? 'en.blog.rss' : 'blog.rss') }}">
@endpush

@section('content')
@include('partials.page-hero', $en
  ? ['kicker' => 'Blog', 'title' => 'News and wayfinding insights', 'lead' => "What's new in QRMap, and what we learn about how visitors find their way in large buildings.", 'width' => '1240px']
  : ['kicker' => 'Blog', 'title' => "Nouveautés et conseils d'orientation", 'lead' => "Ce qui change dans QRMap, et ce que nous apprenons sur la façon dont les visiteurs se repèrent dans les grands bâtiments.", 'width' => '1240px'])

<section style="background: #f4f6f3; color: #10141b">
  <div style="max-width: 1240px; margin: 0 auto; padding: 56px 32px 110px">
    @if ($posts->isEmpty())
      @if ($en)
        <p style="font-size: 18px; color: #4a5260">Our first English articles are on their way. In the meantime, you can read <a href="/blog" hreflang="fr" style="color: #0f7a3a; font-weight: 600">our blog in French</a>.</p>
      @else
        <p style="font-size: 18px; color: #4a5260">Les premiers articles arrivent bientôt.</p>
      @endif
    @else
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(340px, 100%), 1fr)); gap: 24px">
        @foreach ($posts as $post)
          <a href="{{ $post->url }}" style="display: flex; flex-direction: column; border-radius: 26px; overflow: hidden; background: #ffffff; border: 1px solid #e1e6df; color: #10141b">
            @if ($post->cover)
              <div style="aspect-ratio: 16 / 9; background: #0b0d12 url('{{ $post->cover }}') center 30% / cover"></div>
            @else
              <div style="aspect-ratio: 16 / 9; background: radial-gradient(400px 200px at 80% 0%, rgba(79,255,176,.25), transparent 70%), #0b0d12; display: grid; place-items: center">
                <span style="width: 34px; height: 34px; background: #4fffb0; transform: rotate(45deg); display: block"></span>
              </div>
            @endif
            <div style="padding: 26px 28px 30px; display: flex; flex-direction: column; gap: 12px; flex: 1">
              <p style="margin: 0; font-size: 14px; color: #4a5260">{{ $post->published_at->translatedFormat($en ? 'F j, Y' : 'j F Y') }} · {{ $post->reading_minutes }} {{ $en ? 'min read' : 'min de lecture' }}</p>
              <h2 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 24px; line-height: 1.2">{{ $post->title }}</h2>
              <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #4a5260">{{ $post->summary }}</p>
              <p style="margin: auto 0 0; padding-top: 8px; font-weight: 700; color: #0f7a3a">{{ $en ? 'Read the article →' : "Lire l'article →" }}</p>
            </div>
          </a>
        @endforeach
      </div>
      <div style="margin-top: 40px">{{ $posts->links() }}</div>
    @endif
  </div>
</section>
@endsection
