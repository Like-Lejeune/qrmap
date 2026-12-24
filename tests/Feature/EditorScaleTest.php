<?php

use App\Models\NavigationPath;
use App\Models\QrCode;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
    $this->site = Site::create(['user_id' => $this->user->id, 'name' => 'S']);
    $this->b = $this->site->buildings()->create(['name' => 'B', 'floors_count' => 1, 'model_3d' => ['width_m' => 40, 'depth_m' => 20, 'floor_height_m' => 3]]);
    $f = $this->b->floors()->create(['level' => 0, 'label' => 'RDC', 'rooms' => [['id' => 'r1', 'name' => 'A', 'x' => 10, 'y' => 10, 'w' => 20, 'h' => 20]]]);
    $d = $f->destinations()->create(['room_id' => 'r1', 'label' => 'A', 'category' => 'service']);
    $this->qr = QrCode::create(['user_id' => $this->user->id, 'uuid' => (string) Str::uuid(), 'site_id' => $this->site->id, 'building_id' => $this->b->id, 'floor_id' => $f->id, 'location_label' => 'E', 'pos_x' => 50, 'pos_y' => 50]);
    $this->path = NavigationPath::create(['qr_code_id' => $this->qr->id, 'destination_id' => $d->id, 'smooth' => false,
        'waypoints' => [['x' => 50, 'y' => 50], ['x' => 20, 'y' => 30]], 'end_point' => ['x' => 20, 'y' => 30],
        'segments' => [['floor_id' => $f->id, 'role' => 'direct', 'smooth' => true, 'end_point' => null, 'waypoints' => [['x' => 50, 'y' => 50], ['x' => 20, 'y' => 30]]]]]);
    $this->save = fn (array $m, ?array $t) => $this->putJson(route('plan-editor.update', $this->site), array_filter([
        'site' => ['name' => 'S', 'latitude' => null, 'longitude' => null], 'building' => ['name' => 'B', 'model_3d' => $m + ['floor_height_m' => 3]],
        'floors' => [['level' => 0, 'label' => 'RDC', 'rooms' => [['id' => 'r1', 'name' => 'A', 'x' => 10, 'y' => 10, 'w' => 10, 'h' => 20]]]],
        'destinations' => [['floor_level' => 0, 'room_id' => 'r1', 'label' => 'A', 'category' => 'service']],
        'qrcodes' => [['db_id' => $this->qr->id, 'floor_level' => 0, 'label' => 'E', 'pos_x' => 30, 'pos_y' => 50]],
        'paths_transform' => $t,
    ], fn ($v) => $v !== null));
});

it('garde les tracés au même endroit réel quand le bâtiment s\'agrandit', function () {
    // 40 → 80 m de large, dont 4 m ajoutés à gauche : x' = x/2 + 5
    $t = ['ax' => 0.5, 'bx' => 5, 'ay' => 1, 'by' => 0, 'from' => ['width_m' => 40, 'depth_m' => 20]];
    ($this->save)(['width_m' => 80, 'depth_m' => 20], $t)->assertOk();
    $p = $this->path->fresh();
    expect($p->waypoints)->toEqual([['x' => 30, 'y' => 50], ['x' => 15, 'y' => 30]])
        ->and($p->end_point)->toEqual(['x' => 15, 'y' => 30])
        ->and($p->segments[0]['waypoints'][1])->toEqual(['x' => 15, 'y' => 30])
        ->and($p->segments[0]['role'])->toBe('direct')->and($p->segments[0]['smooth'])->toBeTrue()->and($p->segments[0]['end_point'])->toBeNull();
    // Même enregistrement renvoyé (réseau coupé) : pas de second décalage
    ($this->save)(['width_m' => 80, 'depth_m' => 20], $t)->assertOk();
    expect($this->path->fresh()->waypoints)->toEqual([['x' => 30, 'y' => 50], ['x' => 15, 'y' => 30]]);
});

it('ne touche pas aux tracés sans changement de taille', function () {
    ($this->save)(['width_m' => 63.2, 'depth_m' => 31.6], null)->assertOk();
    expect($this->path->fresh()->waypoints)->toEqual([['x' => 50, 'y' => 50], ['x' => 20, 'y' => 30]]);
});

it('refuse des dimensions ou une conversion absurdes', function () {
    ($this->save)(['width_m' => 0, 'depth_m' => 20], null)->assertStatus(422);
    ($this->save)(['width_m' => 80, 'depth_m' => 20], ['ax' => 0, 'bx' => 0, 'ay' => 1, 'by' => 0, 'from' => ['width_m' => 40, 'depth_m' => 20]])->assertStatus(422);
    ($this->save)(['width_m' => 80, 'depth_m' => 20], ['ax' => 1])->assertStatus(422);
});
