<?php

use App\Models\Destination;
use App\Models\NavigationPath;
use App\Models\QrCode;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function hospital(): array
{
    $d = json_decode(file_get_contents(resource_path('demo/hopital.json')), true);
    $floors = array_values($d['bundle']['floors']);
    $level  = array_column($floors, 'level', 'id');
    test()->postJson('/plan-editor', [
        'site' => ['name' => 'Hopital', 'latitude' => null, 'longitude' => null], 'building' => ['name' => 'H', 'model_3d' => ['width_m' => $d['width_m'], 'depth_m' => $d['depth_m']]],
        'floors' => array_map(fn ($f) => ['level' => $f['level'], 'label' => $f['label'], 'rooms' => array_values($f['rooms'])], $floors),
        'destinations' => collect($d['bundle']['destinations'])->flatMap(fn ($g) => $g['destinations'])->map(fn ($x) => ['floor_level' => $level[$x['floor_id']], 'room_id' => $x['room_id'], 'label' => $x['label']])->all(),
        'qrcodes' => [['floor_level' => 0, 'label' => 'Entree', 'pos_x' => 50, 'pos_y' => 94]],
    ])->assertCreated();

    return [Site::latest('id')->first(), QrCode::latest('id')->first()];
}

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs($this->user = User::factory()->create());
    [$this->site, $this->qr] = hospital();
    $this->wp = [['x' => 50, 'y' => 94], ['x' => 50, 'y' => 69], ['x' => 18, 'y' => 74]];
});

it('ouvre la page et donne tous les tracés d\'un QR', function () {
    $this->get(route('paths.overview', $this->site))->assertOk()->assertSee('Entree')->assertDontSee('/paths/' . $this->site->id);
    $j = $this->getJson(route('paths.all', ['qr_code_id' => $this->qr->public_id]))->assertOk()->json();
    expect(count($j['public_ids']))->toBe(Destination::count())->and(count($j['floors']))->toBe(2)->and($j['building']['width_m'])->toEqual(80);
    // La page de scan reçoit toujours les mêmes données, sans les identifiants de l'administration
    $b = $this->getJson("/api/v1/scan/{$this->qr->uuid}/bundle")->assertOk()->json();
    unset($j['public_ids']);
    expect($b)->toEqual($j);
});

it('enregistre plusieurs tracés, garde l\'automatique pour le reste et revient en arrière', function () {
    $down = Destination::where('room_id', 'F0URG')->first();
    $up   = Destination::where('room_id', 'F1MAT')->first();
    $lift = [['x' => 50, 'y' => 94], ['x' => 50, 'y' => 35], ['x' => 20, 'y' => 35], ['x' => 20, 'y' => 19]];
    $this->postJson(route('paths.batch'), ['qr_code_id' => $this->qr->public_id, 'items' => [
        ['destination_id' => $down->public_id, 'segments' => [['floor_id' => $down->floor_id, 'role' => 'direct', 'smooth' => false, 'waypoints' => $this->wp]]],
        ['destination_id' => $up->public_id, 'segments' => [
            ['floor_id' => $this->qr->floor_id, 'role' => 'vers_connecteur', 'smooth' => false, 'waypoints' => $lift],
            ['floor_id' => $up->floor_id, 'role' => 'depuis_connecteur', 'smooth' => false, 'waypoints' => null],
        ]],
    ]])->assertOk()->assertJsonPath('saved', 2);
    expect(NavigationPath::count())->toBe(2);

    // Le visiteur reçoit le tronçon ajusté ; l'autre reste calculé
    $nav = $this->postJson('/api/v1/navigate', ['uuid' => $this->qr->uuid, 'destination_id' => $up->id])->assertOk()->json('segments');
    expect($nav[0]['path'])->toEqual($lift)->and(count($nav[1]['path']))->toBeGreaterThan(2);
    $this->getJson(route('paths.compute', ['qr_code_id' => $this->qr->public_id, 'destination_id' => $up->public_id]))->assertOk()->assertJsonPath('exists', true);

    $this->postJson(route('paths.batch'), ['qr_code_id' => $this->qr->public_id, 'items' => [['destination_id' => $down->public_id, 'segments' => null]]])->assertOk();
    expect(NavigationPath::count())->toBe(1);
});

it('refuse tout le lot si une destination n\'est pas au compte', function () {
    $mine = Destination::where('room_id', 'F0URG')->first();
    $seg  = [['floor_id' => $mine->floor_id, 'role' => 'direct', 'waypoints' => $this->wp]];
    $myQr = $this->qr->public_id; $mySite = $this->site;

    $this->actingAs(User::factory()->create());
    [, $otherQr] = hospital();
    $theirs = Destination::where('room_id', 'F0URG')->first();
    // Le second compte ne voit rien du premier
    $this->get(route('paths.overview', $mySite))->assertNotFound();
    $this->getJson(route('paths.all', ['qr_code_id' => $myQr]))->assertNotFound();
    $this->postJson(route('paths.batch'), ['qr_code_id' => $otherQr->public_id, 'items' => [
        ['destination_id' => $theirs->public_id, 'segments' => $seg], ['destination_id' => $mine->public_id, 'segments' => $seg]]])->assertNotFound();
    $this->postJson(route('paths.batch'), ['qr_code_id' => $otherQr->public_id, 'items' => [['destination_id' => $theirs->public_id, 'segments' => [['waypoints' => [['x' => 5, 'y' => 5], ['x' => 500, 'y' => 5]]]]]]])->assertStatus(422);
    expect(NavigationPath::count())->toBe(0);
    auth()->logout();
    $this->getJson(route('paths.all', ['qr_code_id' => $myQr]))->assertUnauthorized();
});
