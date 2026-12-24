<?php
// app/Support/Seo.php — adresses officielles et données structurées du site public.
//
// Utilisé par partials/seo.blade.php (balises de chaque page) et par le sitemap.

namespace App\Support;

use App\Http\Middleware\SiteLocale;
use App\Models\Post;
use Illuminate\Pagination\Paginator;

class Seo
{
    /** Adresse officielle : en production, toujours https://qrmap.app, même si la page est ouverte avec www. */
    public static function abs(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH) ?: '/';
        $query = parse_url($url, PHP_URL_QUERY);
        $root = app()->environment('production') ? rtrim(config('qrmap.site_url'), '/') : url('/');

        return $root . '/' . ltrim($path, '/') . ($query ? '?' . $query : '');
    }

    /** Adresse officielle de la page en cours (les pages 2, 3… du blog ont la leur, les autres paramètres sont ignorés). */
    public static function canonical(): string
    {
        $page = request()->routeIs('blog', 'en.blog') ? Paginator::resolveCurrentPage() : 1;

        return self::abs(url()->current() . ($page > 1 ? '?page=' . $page : ''));
    }

    /** Versions fr / en de la page en cours, si la page existe vraiment dans les deux langues. */
    public static function alternates(): ?array
    {
        $alt = SiteLocale::alternates();
        if (!$alt['same'] || (request()->routeIs('blog', 'en.blog') && Paginator::resolveCurrentPage() > 1)) {
            return null;
        }

        return ['fr' => self::abs($alt['fr']), 'en' => self::abs($alt['en'])];
    }

    /** Données structurées (schema.org) : l'entreprise et le site, puis ce que contient la page. */
    public static function graph(array $extra = []): string
    {
        $en   = SiteLocale::isEn();
        $home = self::abs('/');
        $org  = ['@id' => $home . '#organization'];

        $graph = [
            $org + [
                '@type'       => 'Organization',
                'name'        => 'QRMap',
                'url'         => $home,
                'logo'        => ['@type' => 'ImageObject', 'url' => self::abs('/images/logo/icon-512.png'), 'width' => 512, 'height' => 512],
                'description' => $en
                    ? 'Indoor navigation by QR code and building signage: visitors scan, then follow step-by-step directions to the right door.'
                    : "Navigation intérieure par QR code et signalétique de bâtiment : le visiteur scanne, puis suit l'itinéraire jusqu'à la bonne porte.",
                'email'       => config('qrmap.contact'),
                'telephone'   => '+237695249549',
                'address'     => ['@type' => 'PostalAddress', 'addressLocality' => 'Yaoundé', 'addressCountry' => 'CM'],
                'contactPoint' => ['@type' => 'ContactPoint', 'contactType' => 'sales', 'email' => config('qrmap.contact'), 'telephone' => '+237695249549', 'availableLanguage' => ['fr', 'en']],
            ],
            [
                '@type'      => 'WebSite',
                '@id'        => $home . '#website',
                'name'       => 'QRMap',
                'alternateName' => 'qrmap.app',
                'url'        => $home,
                'inLanguage' => ['fr', 'en'],
                'publisher'  => $org,
            ],
        ];

        return json_encode(['@context' => 'https://schema.org', '@graph' => array_merge($graph, $extra)],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
    }

    /** Fil d'Ariane : [[nom, adresse], …], l'accueil est ajouté. */
    public static function breadcrumb(array $items): array
    {
        array_unshift($items, [SiteLocale::isEn() ? 'Home' : 'Accueil', SiteLocale::isEn() ? '/en' : '/']);

        return ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn ($i, $n) => [
            '@type' => 'ListItem', 'position' => $n + 1, 'name' => $i[0], 'item' => self::abs($i[1]),
        ], $items, array_keys($items))];
    }

    public static function article(Post $post): array
    {
        $url = self::abs($post->url);

        return array_filter([
            '@type'            => 'BlogPosting',
            '@id'              => $url . '#article',
            'headline'         => $post->title,
            'description'      => $post->meta_description ?: $post->summary,
            'image'            => $post->cover ? [str_starts_with($post->cover, 'http') ? $post->cover : self::abs($post->cover)] : null,
            'datePublished'    => $post->published_at?->toAtomString(),
            'dateModified'     => ($post->published_at && $post->updated_at?->lt($post->published_at) ? $post->published_at : $post->updated_at)?->toAtomString(),
            'inLanguage'       => $post->locale,
            'author'           => ['@type' => 'Organization', 'name' => $post->author, 'url' => self::abs('/')],
            'publisher'        => ['@id' => self::abs('/') . '#organization'],
            'mainEntityOfPage' => $url,
        ]);
    }

    /** Page de service (accueil : navigation intérieure ; signalétique). */
    public static function service(string $name, string $description, string $url): array
    {
        return ['@type' => 'Service', 'name' => $name, 'description' => $description, 'url' => self::abs($url),
            'provider' => ['@id' => self::abs('/') . '#organization']];
    }
}
