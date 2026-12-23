{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
@php($en = \App\Http\Middleware\SiteLocale::isEn())
  <title>{{ $en ? 'QRMap Blog' : 'Blog QRMap' }}</title>
  <link>{{ route($en ? 'en.blog' : 'blog') }}</link>
  <atom:link href="{{ route($en ? 'en.blog.rss' : 'blog.rss') }}" rel="self" type="application/rss+xml"/>
  <description>{{ $en ? 'QRMap news and wayfinding advice for large buildings.' : "Nouveautés de QRMap et conseils d'orientation dans les grands bâtiments." }}</description>
  <language>{{ $en ? 'en' : 'fr' }}</language>
  @foreach ($posts as $post)
  <item>
    <title>{{ $post->title }}</title>
    <link>{{ $post->url }}</link>
    <guid>{{ $post->url }}</guid>
    <pubDate>{{ $post->published_at->toRfc2822String() }}</pubDate>
    <description>{{ $post->summary }}</description>
  </item>
  @endforeach
</channel>
</rss>
