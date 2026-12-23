<?php
// app/Http/Controllers/BlogController.php
//
// Blog sans base de données : un article = un fichier Markdown dans resources/blog/
//   resources/blog/2026-12-18-carte-plein-ecran.md
// avec un en-tête :
//   ---
//   title: La carte passe en plein écran
//   date: 2026-12-18
//   excerpt: Une phrase de résumé.
//   author: Équipe QRMap
//   cover: /images/vitrine/hero.jpg      (facultatif)
//   ---
// Le slug de l'URL est le nom du fichier sans la date : /blog/carte-plein-ecran
// Un article avec « draft: true » n'est pas publié.

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        return view('blog.index', ['posts' => $this->posts()]);
    }

    public function show(string $slug)
    {
        $posts = $this->posts();
        $post = $posts->firstWhere('slug', $slug);
        abort_if($post === null, 404);

        $post['html'] = Str::markdown($post['body'], ['html_input' => 'strip', 'allow_unsafe_links' => false]);
        $others = $posts->where('slug', '!=', $slug)->take(2)->values();

        return view('blog.show', compact('post', 'others'));
    }

    /** Tous les articles publiés, du plus récent au plus ancien. */
    private function posts()
    {
        $dir = resource_path('blog');
        if (!File::isDirectory($dir)) {
            return collect();
        }

        return collect(File::files($dir))
            ->filter(fn ($f) => $f->getExtension() === 'md')
            ->map(fn ($f) => $this->parse($f->getFilename(), File::get($f->getPathname())))
            ->filter(fn ($p) => $p && empty($p['draft']))
            ->sortByDesc('date')
            ->values();
    }

    private function parse(string $filename, string $raw): ?array
    {
        $raw = str_replace("\r\n", "\n", $raw);
        if (!preg_match('/^---\n(.*?)\n---\n(.*)$/s', $raw, $m)) {
            return null;
        }

        $meta = [];
        foreach (explode("\n", $m[1]) as $line) {
            if (preg_match('/^([a-z_]+):\s*(.*)$/i', $line, $kv)) {
                $meta[strtolower($kv[1])] = trim($kv[2], " \"'");
            }
        }

        $slug = preg_replace('/^\d{4}-\d{2}-\d{2}-/', '', pathinfo($filename, PATHINFO_FILENAME));
        $date = Carbon::parse($meta['date'] ?? substr($filename, 0, 10))->locale('fr');
        $body = trim($m[2]);

        return [
            'slug'     => $slug,
            'title'    => $meta['title'] ?? $slug,
            'date'     => $date,
            'excerpt'  => $meta['excerpt'] ?? Str::limit(strip_tags(Str::markdown($body)), 180),
            'author'   => $meta['author'] ?? 'Équipe QRMap',
            'cover'    => $meta['cover'] ?? null,
            'draft'    => in_array(strtolower($meta['draft'] ?? ''), ['true', '1', 'oui'], true),
            'minutes'  => max(1, (int) round(count(preg_split('/\s+/u', strip_tags($body))) / 200)),
            'body'     => $body,
        ];
    }
}
