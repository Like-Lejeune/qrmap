<?php
// app/Http/Controllers/BlogController.php — pages publiques du blog
// Les articles se gèrent dans l'administration : /admin/blog

namespace App\Http\Controllers;

use App\Models\Post;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::published()->orderByDesc('published_at')->paginate(12);
        return view('blog.index', compact('posts'));
    }

    public function show(string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        // Brouillons et articles programmés : visibles seulement par l'équipe (aperçu)
        if (!$post->is_live && !(auth()->check() && auth()->user()->isSuperAdmin())) {
            abort(404);
        }

        $others = Post::published()->where('id', '!=', $post->id)->orderByDesc('published_at')->take(2)->get();
        return view('blog.show', compact('post', 'others'));
    }

    /** Flux RSS des articles. */
    public function rss()
    {
        $posts = Post::published()->orderByDesc('published_at')->take(20)->get();
        return response()->view('blog.rss', compact('posts'))->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    /** Plan du site pour les moteurs de recherche. */
    public function sitemap()
    {
        $pages = ['/', '/demo', '/signaletique', '/blog', '/contact', '/mentions-legales', '/confidentialite'];
        $posts = Post::published()->orderByDesc('published_at')->get(['slug', 'updated_at']);
        return response()->view('sitemap', compact('pages', 'posts'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
