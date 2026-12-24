{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($entries as $e)
  <url>
    <loc>{{ $e['loc'] }}</loc>
@if (!empty($e['lastmod']))
    <lastmod>{{ $e['lastmod'] }}</lastmod>
@endif
@foreach ($e['alt'] ?? [] as $lang => $href)
    <xhtml:link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}"/>
@endforeach
  </url>
@endforeach
</urlset>
