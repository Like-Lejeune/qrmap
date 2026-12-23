<?php
// Importe les articles anglais de database/blog-import/en/ (blog /en/blog).
// Même format que les articles français : en-tête YAML simple + corps Markdown.
// Un article déjà présent (même adresse) n'est pas réimporté : les modifications
// faites ensuite dans l'administration sont conservées.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    public function up(): void
    {
        $dir = database_path('blog-import/en');
        if (!File::isDirectory($dir)) return;

        foreach (File::files($dir) as $file) {
            if ($file->getExtension() !== 'md') continue;
            $raw = str_replace("\r\n", "\n", File::get($file->getPathname()));
            if (!preg_match('/^---\n(.*?)\n---\n(.*)$/s', $raw, $m)) continue;

            $meta = [];
            foreach (explode("\n", $m[1]) as $line) {
                if (preg_match('/^([a-z_]+):\s*(.*)$/i', $line, $kv)) {
                    $meta[strtolower($kv[1])] = trim($kv[2], " \"'");
                }
            }
            $slug = preg_replace('/^\d{4}-\d{2}-\d{2}-/', '', pathinfo($file->getFilename(), PATHINFO_FILENAME));
            $date = $meta['date'] ?? substr($file->getFilename(), 0, 10);

            DB::table('posts')->insertOrIgnore([
                'title'        => $meta['title'] ?? $slug,
                'slug'         => $slug,
                'locale'       => 'en',
                'excerpt'      => $meta['excerpt'] ?? null,
                'body'         => trim($m[2]),
                'cover'        => $meta['cover'] ?? null,
                'author'       => $meta['author'] ?? 'QRMap team',
                'status'       => 'published',
                'published_at' => $date . ' 09:00:00',
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('posts')->where('locale', 'en')
            ->whereIn('slug', ['full-screen-map', 'routes-through-real-doors', 'why-people-get-lost'])
            ->delete();
    }
};
