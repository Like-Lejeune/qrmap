<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('montre le losange QRMap dans l\'onglet de chaque page', function () {
    $check = function (string $url) {
        $h = $this->get($url)->assertOk()->getContent();
        preg_match_all('~<link rel="(?:icon|apple-touch-icon)"[^>]*href="([^"?]+)~', $h, $m);
        expect($m[1])->toHaveCount(4, $url);
        foreach ($m[1] as $f) expect(file_exists(base_path('public' . $f)))->toBeTrue($f);
    };
    foreach (['/', '/en', '/demo', '/en/demo', '/blog', '/contact', '/demo/hopital', '/offline', '/login', '/register', '/mot-de-passe-oublie'] as $u) $check($u);
    $this->actingAs(User::factory()->create());
    foreach (['/dashboard', '/plan-editor', '/plan-editor/create'] as $u) $check($u);
});
