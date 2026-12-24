<?php
// app/Http/Controllers/BlogController.php — pages publiques du blog
// Les articles se gèrent dans l'administration : /admin/blog
// Deux blogs : français (/blog) et anglais (/en/blog), selon la langue de l'article.

namespace App\Http\Controllers;

use App\Http\Middleware\SiteLocale;
use App\Models\Post;

class BlogController extends Controller
{
    private function locale(): string
    {
        return SiteLocale::isEn() ? 'en' : 'fr';
    }

    public function index()
    {
        $posts = Post::published()->locale($this->locale())->orderByDesc('published_at')->paginate(12);
        return view('blog.index', compact('posts'));
    }

    public function show(string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        // Article de l'autre langue : renvoyer vers sa bonne adresse
        if ($post->locale !== $this->locale()) {
            return redirect($post->url, 301);
        }

        // Brouillons et articles programmés : visibles seulement par l'équipe (aperçu)
        if (!$post->is_live && !(auth()->check() && auth()->user()->isSuperAdmin())) {
            abort(404);
        }

        $others = Post::published()->locale($this->locale())->where('id', '!=', $post->id)
            ->orderByDesc('published_at')->take(2)->get();
        return view('blog.show', compact('post', 'others'));
    }

    /** Flux RSS des articles de la langue. */
    public function rss()
    {
        $posts = Post::published()->locale($this->locale())->orderByDesc('published_at')->take(20)->get();
        return response()->view('blog.rss', compact('posts'))->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    /** Plan du site pour les moteurs de recherche (les deux langues). */
    public function sitemap()
    {
        $abs = fn (string $u) => \App\Support\Seo::abs($u);
        $pair = fn (string $fr, string $en) => ['fr' => $abs($fr), 'en' => $abs($en), 'x-default' => $abs($fr)];
        $entries = [];

        foreach (['home', 'demo', 'signaletique', 'blog', 'contact', 'legal', 'privacy'] as $name) {
            $alt = $pair(route($name), route('en.' . $name));
            foreach (['fr', 'en'] as $l) $entries[] = ['loc' => $alt[$l], 'alt' => $alt];
        }

        $posts = Post::published()->orderByDesc('published_at')->get(['id', 'slug', 'locale', 'translation_key', 'published_at', 'updated_at']);
        foreach ($posts as $post) {
            $other = $post->translation_key ? $posts->first(fn ($p) => $p->translation_key === $post->translation_key && $p->locale !== $post->locale) : null;
            $entries[] = [
                'loc'     => $abs($post->url),
                'lastmod' => max($post->updated_at, $post->published_at)->toAtomString(),
                'alt'     => $other ? ($post->locale === 'fr' ? $pair($post->url, $other->url) : $pair($other->url, $post->url)) : [],
            ];
        }

        return response()->view('sitemap', compact('entries'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
