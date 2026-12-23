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
        $pages = [
            '/', '/demo', '/signaletique', '/blog', '/contact', '/mentions-legales', '/confidentialite',
            '/en', '/en/demo', '/en/signage', '/en/blog', '/en/contact', '/en/legal-notice', '/en/privacy',
        ];
        $posts = Post::published()->orderByDesc('published_at')->get(['slug', 'locale', 'updated_at']);
        return response()->view('sitemap', compact('pages', 'posts'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
