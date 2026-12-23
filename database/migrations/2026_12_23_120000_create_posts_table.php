<?php
// database/migrations/2026_12_23_120000_create_posts_table.php
// Articles du blog, gérés depuis l'administration (/admin/blog).
// Importe les articles Markdown existants de database/blog-import/.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 200)->unique();
            $table->string('excerpt', 400)->nullable();
            $table->longText('body')->nullable();
            $table->string('cover', 255)->nullable();
            $table->string('author', 120)->default('Équipe QRMap');
            $table->string('status', 20)->default('draft');        // draft, published
            $table->timestamp('published_at')->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->timestamps();
            $table->index(['status', 'published_at']);
        });

        // Import des premiers articles
        $dir = database_path('blog-import');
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
                'excerpt'      => $meta['excerpt'] ?? null,
                'body'         => trim($m[2]),
                'cover'        => $meta['cover'] ?? null,
                'author'       => $meta['author'] ?? 'Équipe QRMap',
                'status'       => 'published',
                'published_at' => $date . ' 09:00:00',
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
