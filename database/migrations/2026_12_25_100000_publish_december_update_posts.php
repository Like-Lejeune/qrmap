<?php
// Publie les articles sur les mises à jour de fin décembre 2026 (français et anglais).
// Source : database/blog-import/2026-12-24/{fr,en}/. Un article déjà présent (même adresse)
// n'est pas réimporté : les modifications faites dans l'administration sont conservées.
// Remplace aussi deux images de couverture retirées du site.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    private const COVERS = [
        '/images/vitrine/hero.jpg'    => '/images/vitrine/trajet-virage-%s.jpg',
        '/images/vitrine/arrivee.jpg' => '/images/vitrine/trajet-arrivee-%s.jpg',
    ];

    public function up(): void
    {
        foreach (['fr' => 'Équipe QRMap', 'en' => 'QRMap team'] as $locale => $author) {
            foreach (File::glob(database_path("blog-import/2026-12-24/$locale/*.md")) as $file) {
                $raw = str_replace("\r\n", "\n", File::get($file));
                if (!preg_match('/^---\n(.*?)\n---\n(.*)$/s', $raw, $m)) continue;

                $meta = [];
                foreach (explode("\n", $m[1]) as $line) {
                    if (preg_match('/^([a-z_]+):\s*(.*)$/i', $line, $kv)) $meta[strtolower($kv[1])] = trim($kv[2], " \"");
                }

                DB::table('posts')->insertOrIgnore([
                    'title'        => $meta['title'],
                    'slug'         => pathinfo($file, PATHINFO_FILENAME),
                    'locale'       => $locale,
                    'excerpt'      => $meta['excerpt'] ?? null,
                    'body'         => trim($m[2]),
                    'cover'        => $meta['cover'] ?? null,
                    'author'       => $author,
                    'status'       => 'published',
                    'published_at' => $meta['published_at'],
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }

            foreach (self::COVERS as $old => $new) {
                DB::table('posts')->where('locale', $locale)->where('cover', $old)->update(['cover' => sprintf($new, $locale)]);
            }
        }
    }

    public function down(): void
    {
        foreach (['fr', 'en'] as $locale) {
            $slugs = array_map(fn ($f) => pathinfo($f, PATHINFO_FILENAME), File::glob(database_path("blog-import/2026-12-24/$locale/*.md")));
            DB::table('posts')->whereIn('slug', $slugs)->delete();
        }
    }
};
