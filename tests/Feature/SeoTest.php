<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function graph($res): array
{
    preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $res->getContent(), $m);
    return json_decode($m[1], true, 512, JSON_THROW_ON_ERROR)['@graph'];
}

it('donne à chaque page publique un titre, une description, une adresse officielle et ses langues', function () {
    $seen = [];
    foreach (['/', '/demo', '/signaletique', '/blog', '/contact', '/en', '/en/demo', '/en/signage', '/en/blog', '/en/contact', '/blog/des-trajets-plus-naturels', '/en/blog/more-natural-routes'] as $p) {
        $res = $this->get($p)->assertOk(); $h = $res->getContent();
        foreach (['<title>', 'name="description"', 'rel="canonical"', '<h1', 'property="og:image"'] as $tag) expect(substr_count($h, $tag))->toBe(1, "$p : $tag");
        expect(substr_count($h, 'rel="alternate" hreflang='))->toBe(3, $p);
        preg_match('~<title>(.*?)</title>~s', $h, $t); preg_match('~name="description" content="(.*?)"~s', $h, $d);
        $t = html_entity_decode($t[1], ENT_QUOTES); $d = html_entity_decode($d[1], ENT_QUOTES);
        expect(mb_strlen($t))->toBeLessThanOrEqual(66, $t)->and(mb_strlen($d))->toBeBetween(90, 165, $d)->and($t . $d)->not->toContain('&#');
        expect($seen)->not->toContain($t); $seen[] = $t;
        expect(array_column(graph($res), '@type'))->toContain('Organization', 'WebSite');
        expect($h)->toContain('index, follow')->not->toContain('googletagmanager');
    }
});

it('relie un article à sa traduction, dans la page, le sélecteur et le sitemap', function () {
    $this->get('/blog/pourquoi-on-se-perd')->assertSee('hreflang="en" href="' . url('/en/blog/why-people-get-lost') . '"', false);
    $res = $this->get('/en/blog/why-people-get-lost')->assertSee('hreflang="fr" href="' . url('/blog/pourquoi-on-se-perd') . '"', false);
    $post = collect(graph($res))->firstWhere('@type', 'BlogPosting');
    expect($post['headline'])->toBe('Why people get lost in large buildings, and how to prevent it')->and($post['datePublished'])->not->toBeEmpty();

    $xml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
    expect(count($xml->url))->toBe(14 + Post::published()->count());
    foreach ($xml->url as $u) expect(count($u->children('http://www.w3.org/1999/xhtml')->link))->toBe(3, (string) $u->loc);

    // Traduction dépubliée : plus de lien
    Post::where('slug', 'why-people-get-lost')->update(['status' => 'draft']);
    $this->get('/blog/pourquoi-on-se-perd')->assertDontSee('why-people-get-lost')->assertDontSee('rel="alternate" hreflang', false);
});

it('annonce toujours qrmap.app en production', function () {
    app()['env'] = 'production';
    $this->get('http://www.qrmap.app/demo?plan=campus')->assertSee('rel="canonical" href="https://qrmap.app/demo"', false);
    $this->get('http://www.qrmap.app/')->assertSee('rel="canonical" href="https://qrmap.app/"', false);
});

it('garde les plans des clients et les brouillons hors de Google', function () {
    $this->get('/demo/hopital')->assertOk()->assertSee('name="robots" content="noindex"', false);
    $this->actingAs(User::factory()->create(['role' => 'super_admin']));
    $post = Post::where('slug', 'pourquoi-on-se-perd')->first(); $post->update(['status' => 'draft']);
    $this->get('/blog/pourquoi-on-se-perd')->assertOk()->assertSee('name="robots" content="noindex"', false);
});

it('permet de choisir la traduction dans l\'administration', function () {
    $this->actingAs(User::factory()->create(['role' => 'super_admin']));
    $fr = Post::where('slug', 'portes-multiples')->first(); $en = Post::where('slug', 'full-screen-map')->first();
    $this->get(route('admin.blog.edit', $fr))->assertOk()->assertSee('dans l\'autre langue', false)->assertSee($en->title);
    $save = fn ($t) => $this->put(route('admin.blog.update', $fr), ['title' => $fr->title, 'locale' => 'fr', 'slug' => $fr->slug, 'body' => 'x', 'action' => 'publish', 'translation' => $t])->assertRedirect();
    $save($en->public_id);
    expect($fr->fresh()->translation()->id)->toBe($en->id)->and(Post::where('slug', 'carte-plein-ecran')->first()->translation_key)->toBeNull();
    $save('');
    expect($fr->fresh()->translation())->toBeNull()->and($en->fresh()->translation_key)->toBeNull();
});
