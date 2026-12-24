{{-- resources/views/blog/show.blade.php --}}
@extends('layouts.site')
@php
  $en = \App\Http\Middleware\SiteLocale::isEn();
@endphp

@section('title', $post->title . ' | QRMap')
@section('og_title', $post->title)
@section('description', $post->meta_description ?: $post->summary)
@if ($post->cover)
@section('og_image', $post->cover)
@endif

@php
  $seoType    = 'article';
  $seoNoindex = !$post->is_live;
  $seoGraph   = [\App\Support\Seo::article($post), \App\Support\Seo::breadcrumb([['Blog', $en ? '/en/blog' : '/blog'], [$post->title, $post->url]])];
@endphp

@section('content')
<section style="position: relative; overflow: hidden; background: radial-gradient(800px 420px at 80% 0%, rgba(79,255,176,.10), transparent 70%), #0b0d12; border-bottom: 1px solid #1c212c">
  <div style="position: relative; max-width: 860px; margin: 0 auto; padding: 70px 32px 60px">
    <p style="margin: 0 0 22px"><a href="{{ route($en ? 'en.blog' : 'blog') }}" style="color: #9aa3b2; font-size: 15px">{{ $en ? '← All articles' : '← Tous les articles' }}</a></p>
    <h1 style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: clamp(34px, 4.2vw, 52px); line-height: 1.08; letter-spacing: -0.03em">{{ $post->title }}</h1>
    <p style="margin: 22px 0 0; font-size: 16px; color: #9aa3b2">{{ $post->author }} · <time datetime="{{ ($post->published_at ?? $post->created_at)->toDateString() }}">{{ ($post->published_at ?? $post->created_at)->translatedFormat($en ? 'F j, Y' : 'j F Y') }}</time> · {{ $post->reading_minutes }} {{ $en ? 'min read' : 'min de lecture' }}</p>
  </div>
</section>

@unless ($post->is_live)
<div style="background: #fff4d6; color: #6b4e00; text-align: center; padding: 12px 20px; font-size: 15px; font-weight: 600">{{ $en ? 'Preview — this article is not public yet' : "Aperçu — cet article n'est pas encore visible du public" }} ({{ $post->state }}).</div>
@endunless
<article style="background: #f4f6f3">
  <div class="prose" style="max-width: 760px; margin: 0 auto; padding: 30px 32px 80px">
    @if ($post->cover)
      <img src="{{ $post->cover }}" alt="{{ $post->title }}" fetchpriority="high" style="display: block; width: 100%; max-height: 460px; object-fit: cover; object-position: center 30%; border-radius: 22px; margin: 26px 0 10px">
    @endif
    {!! $post->html !!}

    <div style="margin-top: 56px; padding: 30px; border-radius: 24px; background: #0b0d12; color: #eef1f5">
      <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 24px; color: #eef1f5">{{ $en ? 'Want to see QRMap in your building?' : 'Envie de voir QRMap dans votre bâtiment ?' }}</p>
      <p style="margin: 10px 0 0; color: #b4bcc9; font-size: 16px">{{ $en ? 'Try the live demo or ask for a walkthrough on your own floor plan.' : 'Essayez la démo en ligne ou demandez une présentation sur votre propre plan.' }}</p>
      <p style="margin: 20px 0 0; display: flex; flex-wrap: wrap; gap: 12px">
        <a href="{{ $en ? '/en/demo' : '/demo' }}" style="padding: 14px 22px; border-radius: 999px; background: #4fffb0; color: #0b0d12; font-weight: 700; text-decoration: none">{{ $en ? 'Try the demo' : 'Essayer la démo' }}</a>
        <a href="{{ $en ? '/en/contact' : '/contact' }}?sujet=demo" style="padding: 14px 22px; border-radius: 999px; border: 1px solid #343b49; color: #eef1f5; font-weight: 600; text-decoration: none">{{ $en ? 'Book a demo' : 'Demander une démo' }}</a>
      </p>
    </div>
  </div>
</article>

@if ($others->isNotEmpty())
<section style="background: #f4f6f3; border-top: 1px solid #e1e6df">
  <div style="max-width: 1240px; margin: 0 auto; padding: 60px 32px 100px">
    <h2 style="margin: 0 0 26px; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 28px; color: #10141b">{{ $en ? 'Read next' : 'À lire aussi' }}</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(340px, 100%), 1fr)); gap: 22px">
      @foreach ($others as $o)
        <a href="{{ $o->url }}" style="display: block; padding: 26px 28px; border-radius: 22px; background: #ffffff; border: 1px solid #e1e6df; color: #10141b">
          <p style="margin: 0; font-size: 14px; color: #4a5260">{{ $o->published_at->translatedFormat($en ? 'F j, Y' : 'j F Y') }}</p>
          <p style="margin: 8px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 21px; line-height: 1.25">{{ $o->title }}</p>
          <p style="margin: 10px 0 0; font-size: 15px; line-height: 1.55; color: #4a5260">{{ $o->summary }}</p>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif
@endsection
