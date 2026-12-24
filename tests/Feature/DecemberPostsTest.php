<?php

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

it('publie les articles de décembre dans les deux langues', function () {
    Carbon::setTestNow('2026-12-24 12:00:00');
    foreach (['fr' => '/blog', 'en' => '/en/blog'] as $locale => $url) {
        $files = glob(database_path("blog-import/2026-12-24/$locale/*.md"));
        expect(count($files))->toBe(4);
        $list = $this->get($url)->assertOk();
        foreach ($files as $f) {
            $post = Post::where('slug', basename($f, '.md'))->firstOrFail();
            expect($post->locale)->toBe($locale)->and($post->is_live)->toBeTrue()->and($post->title)->not->toContain('"');
            $list->assertSee($post->title);
            $this->get("$url/{$post->slug}")->assertOk()->assertSee($post->title);
        }
    }
    // Toutes les images citées existent
    Post::all()->each(function ($p) {
        preg_match_all('~/images/[\w./-]+~', $p->cover . ' ' . $p->body, $m);
        foreach ($m[0] as $img) expect(file_exists(base_path('public' . $img)))->toBeTrue("$p->slug : $img");
    });
});

it('ne touche pas à un article déjà modifié', function () {
    Post::where('slug', 'des-trajets-plus-naturels')->update(['title' => 'Mon titre']);
    (require database_path('migrations/2026_12_25_100000_publish_december_update_posts.php'))->up();
    expect(Post::where('slug', 'des-trajets-plus-naturels')->pluck('title')->all())->toBe(['Mon titre']);
});
