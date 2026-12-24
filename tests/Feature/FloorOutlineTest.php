<?php

use App\Models\Floor;
use App\Models\QrCode;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function outlinePayload(?array $outline, array $qrs = [['floor_level' => 0, 'label' => 'E', 'pos_x' => 20, 'pos_y' => 90]]): array
{
    return [
        'site' => ['name' => 'S', 'latitude' => null, 'longitude' => null], 'building' => ['name' => 'B', 'model_3d' => ['width_m' => 40, 'depth_m' => 20]],
        'floors' => [
            ['level' => 0, 'label' => 'RDC', 'outline' => $outline, 'rooms' => [['id' => 'r1', 'name' => 'A', 'x' => 5, 'y' => 5, 'w' => 20, 'h' => 20, 'shape' => 'poly', 'points' => [[5, 5], [25, 5], [5, 25]]]]],
            ['level' => 1, 'label' => 'N1', 'rooms' => []],
        ],
        'destinations' => [['floor_level' => 0, 'room_id' => 'r1', 'label' => 'A']], 'qrcodes' => $qrs,
    ];
}

const L_SHAPE = [['x' => 0, 'y' => 0], ['x' => 40, 'y' => 0], ['x' => 40, 'y' => 60, 'cx' => 70, 'cy' => 50], ['x' => 100, 'y' => 60], ['x' => 100, 'y' => 100], ['x' => 0, 'y' => 100]];

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
});

it('enregistre le contour de chaque étage et le rend partout', function () {
    $this->postJson('/plan-editor', outlinePayload(L_SHAPE))->assertCreated();
    [$f0, $f1] = Floor::orderBy('level')->get();
    expect($f0->outline)->toEqual(L_SHAPE)->and($f1->outline)->toBeNull()->and($f0->rooms[0]['points'])->toHaveCount(3);

    $site = Site::first();
    $this->get(route('plan-editor.edit', $site))->assertOk()->assertSee('"outline":[{"x":0', false);
    $this->get(route('paths.editor', $site))->assertOk();
    $qr = QrCode::first();
    $this->getJson("/api/v1/scan/{$qr->uuid}/bundle")->assertOk()->assertJsonPath("floors.{$f0->id}.outline.2.cx", 70)->assertJsonPath("floors.{$f1->id}.outline", null);
    $this->getJson(route('paths.compute', ['qr_code_id' => $qr->public_id, 'destination_id' => $f0->destinations()->first()->public_id]))->assertOk()->assertJsonPath('segments.0.outline.0.x', 0);

    $this->postJson(route('plan-editor.duplicate', $site))->assertCreated();
    expect(Floor::where('level', 0)->latest('id')->first()->outline)->toEqual(L_SHAPE);
    $this->postJson(route('plan-editor.import'), ['json' => json_encode(outlinePayload(L_SHAPE))])->assertCreated();
    expect(Floor::where('level', 0)->latest('id')->first()->outline)->toEqual(L_SHAPE);

    // Revenir au rectangle
    $this->putJson(route('plan-editor.update', $site), outlinePayload(null, []))->assertOk();
    expect($f0->fresh()->outline)->toBeNull();
});

it('refuse un contour invalide', function (array $o) {
    $this->postJson('/plan-editor', outlinePayload($o))->assertStatus(422);
})->with([
    'deux coins' => [[['x' => 0, 'y' => 0], ['x' => 1, 'y' => 1]]],
    'texte' => [[['x' => 'a"><script>', 'y' => 0], ['x' => 1, 'y' => 1], ['x' => 1, 'y' => 5]]],
    'courbe incomplète' => [[['x' => 0, 'y' => 0, 'cx' => 4], ['x' => 50, 'y' => 1], ['x' => 1, 'y' => 50]]],
    'hors du bâtiment' => [[['x' => 0, 'y' => 0], ['x' => 900, 'y' => 1], ['x' => 1, 'y' => 50]]],
]);
