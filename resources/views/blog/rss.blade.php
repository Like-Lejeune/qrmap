{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
  <title>Blog QRMap</title>
  <link>{{ route('blog') }}</link>
  <atom:link href="{{ route('blog.rss') }}" rel="self" type="application/rss+xml"/>
  <description>Nouveautés de QRMap et conseils d'orientation dans les grands bâtiments.</description>
  <language>fr</language>
  @foreach ($posts as $post)
  <item>
    <title>{{ $post->title }}</title>
    <link>{{ route('blog.show', $post->slug) }}</link>
    <guid>{{ route('blog.show', $post->slug) }}</guid>
    <pubDate>{{ $post->published_at->toRfc2822String() }}</pubDate>
    <description>{{ $post->summary }}</description>
  </item>
  @endforeach
</channel>
</rss>
