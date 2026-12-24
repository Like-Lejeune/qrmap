<?php

use App\Models\Building;
use App\Models\Destination;
use App\Models\Floor;
use App\Models\NavigationPath;
use App\Models\QrCode;
use App\Models\ScanLog;
use App\Models\Site;
use App\Models\User;
use App\Support\PublicId;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function tenant(string $name): object
{
    $user = User::factory()->create(['name' => $name]);
    $rooms = [
        ['id' => 'r1', 'name' => "Accueil $name", 'type' => 'room', 'x' => 5, 'y' => 5, 'w' => 20, 'h' => 20],
        ['id' => 'c1', 'name' => 'Couloir', 'type' => 'corridor', 'x' => 0, 'y' => 30, 'w' => 100, 'h' => 10],
    ];
    $site     = Site::create(['user_id' => $user->id, 'name' => "Site $name"]);
    $building = $site->buildings()->create(['name' => "Batiment $name", 'floors_count' => 1]);
    $floor    = $building->floors()->create(['level' => 0, 'label' => "RDC $name", 'rooms' => $rooms]);
    $dest     = $floor->destinations()->create(['room_id' => 'r1', 'label' => "Accueil $name", 'category' => 'service']);
    $qr       = QrCode::create(['user_id' => $user->id, 'uuid' => (string) Str::uuid(), 'site_id' => $site->id,
        'building_id' => $building->id, 'floor_id' => $floor->id, 'location_label' => "Entree $name", 'pos_x' => 50, 'pos_y' => 35]);
    ScanLog::create(['qr_code_id' => $qr->id, 'scanned_at' => now(), 'device_type' => 'mobile', 'ip_address' => '10.0.0.1']);

    return (object) compact('user', 'site', 'building', 'floor', 'dest', 'qr');
}

/** Contenu enregistré tel que l'éditeur l'envoie. */
function planPayload(object $t, array $qrcodes): array
{
    return [
        'site' => ['name' => $t->site->name, 'latitude' => null, 'longitude' => null],
        'building' => ['name' => $t->building->name],
        'floors' => [['level' => 0, 'label' => 'RDC', 'rooms' => $t->floor->rooms]],
        'destinations' => [['floor_level' => 0, 'room_id' => 'r1', 'label' => 'Accueil', 'category' => 'service']],
        'qrcodes' => $qrcodes,
    ];
}

beforeEach(function () {
    Storage::fake('public');
    $this->a = tenant('Alpha');
    $this->b = tenant('Beta');
});

it('ouvre toutes les pages de son propre compte', function () {
    $a = $this->a;
    $this->actingAs($a->user);
    $nested = [$a->building, $a->floor];
    foreach ([
        route('dashboard'), route('plan-editor.index'), route('plan-editor.edit', $a->site), route('paths.editor', $a->site),
        route('buildings.show', $a->building), route('sites.buildings.create', $a->site), route('sites.buildings.edit', [$a->site, $a->building]),
        route('buildings.floors.create', $a->building), route('buildings.floors.import', $a->building), route('buildings.floors.edit', $nested),
        route('buildings.floors.destinations.index', $nested), route('buildings.floors.destinations.create', $nested),
        route('buildings.floors.destinations.edit', [...$nested, $a->dest]),
        route('qrcodes.index'), route('qrcodes.show', $a->qr), route('qrcodes.print'), route('stats.index'), route('stats.qrcode', $a->qr),
        route('export.site', $a->site), route('search', ['q' => 'Alpha']),
    ] as $url) {
        $res = $this->get($url);
        expect([$url, $res->status()])->toBe([$url, 200]);
        // Aucun lien ne contient de numéro en clair
        preg_match_all('~(?:href|action|data-[a-z]+)="[^"]*/(?:plan-editor|paths|buildings|floors|destinations|sites|qrcodes|qr|blog)/\d+(?=[/"?])~', (string) $res->getContent(), $m);
        expect([$url, $m[0]])->toBe([$url, []]);
    }
    $this->get(route('qrcodes.create', ['building_id' => $a->building->public_id]))->assertRedirect(route('plan-editor.edit', $a->site));
});

it('refuse à un autre compte de voir, modifier ou supprimer', function () {
    ['b' => $b] = ['b' => $this->b];
    $this->actingAs($this->a->user);
    $n = [$b->building, $b->floor];
    foreach ([
        ['get', route('plan-editor.edit', $b->site)], ['put', route('plan-editor.update', $b->site)], ['delete', route('plan-editor.destroy', $b->site)],
        ['post', route('plan-editor.duplicate', $b->site)], ['get', route('paths.editor', $b->site)],
        ['get', route('buildings.show', $b->building)], ['put', route('sites.buildings.update', [$b->site, $b->building])],
        ['delete', route('sites.buildings.destroy', [$b->site, $b->building])], ['delete', route('sites.buildings.destroy', [$this->a->site, $b->building])],
        ['post', route('sites.buildings.store', $b->site)], ['post', route('buildings.floors.store', $b->building)],
        ['get', route('buildings.floors.edit', $n)], ['put', route('buildings.floors.update', $n)], ['delete', route('buildings.floors.destroy', $n)],
        ['delete', route('buildings.floors.destroy', [$this->a->building, $b->floor])],
        ['get', route('buildings.floors.destinations.index', $n)], ['delete', route('buildings.floors.destinations.destroy', [...$n, $b->dest])],
        ['delete', route('buildings.floors.destinations.destroy', [$this->a->building, $this->a->floor, $b->dest])],
        ['get', route('qrcodes.show', $b->qr)], ['delete', route('qrcodes.destroy', $b->qr)], ['get', route('stats.qrcode', $b->qr)], ['get', route('export.site', $b->site)],
    ] as [$verb, $url]) {
        expect([$verb, $url, $this->json($verb, $url)->status()])->toBe([$verb, $url, 404]);
    }
    auth()->logout();
    expect([Site::count(), Building::count(), Floor::count(), Destination::count(), QrCode::count()])->toBe([2, 2, 2, 2, 2]);
});

it('refuse un étage de son compte rangé sous le mauvais bâtiment', function () {
    $this->actingAs($this->a->user);
    $other = $this->a->site->buildings()->create(['name' => 'Annexe', 'floors_count' => 1]);
    $this->delete(route('buildings.floors.destroy', [$other, $this->a->floor]))->assertNotFound();
    $own = $this->a;
    $this->delete(route('buildings.floors.destroy', [$own->building, $own->floor]))->assertRedirect(route('buildings.show', $this->a->building));
    expect(Floor::find($this->a->floor->id))->toBeNull();
});

it('refuse les numéros en clair et les identifiants falsifiés ou d\'un autre type', function () {
    $this->actingAs($this->a->user);
    $id = $this->a->site->id;
    $this->get("/plan-editor/$id/edit")->assertNotFound();
    $this->get("/buildings/{$this->a->building->id}")->assertNotFound();
    $this->get('/plan-editor/' . PublicId::encode('buildings', $id) . '/edit')->assertNotFound();
    $good = $this->a->site->public_id;
    $this->get('/plan-editor/' . ($good[0] === 'A' ? 'B' : 'A') . substr($good, 1) . '/edit')->assertNotFound();
    foreach ([1, 2, 999999, PHP_INT_MAX] as $n) {
        expect(PublicId::decode('sites', PublicId::encode('sites', $n)))->toBe($n);
    }
    expect(PublicId::decode('sites', '1'))->toBeNull()->and(PublicId::decode('sites', null))->toBeNull()->and(PublicId::decode('sites', ['x']))->toBeNull();
});

it('ne mélange pas les comptes dans les compteurs, la recherche et les exports', function () {
    $this->actingAs($this->a->user);
    expect([Building::count(), Floor::count(), Destination::count()])->toBe([1, 1, 1]);
    $this->get(route('search', ['q' => 'Beta']))->assertOk()->assertDontSee('Batiment Beta')->assertDontSee('Site Beta');
    $csv = $this->get(route('export.scanlogs'))->assertOk()->getContent();
    expect($csv)->toContain('Alpha')->not->toContain('Beta');
});

it('protège les tracés et la création de QR', function () {
    ['a' => $a, 'b' => $b] = ['a' => $this->a, 'b' => $this->b];
    $this->actingAs($a->user);
    $mine  = ['qr_code_id' => $a->qr->public_id, 'destination_id' => $a->dest->public_id];
    $wp    = ['segments' => [['waypoints' => [['x' => 50, 'y' => 35], ['x' => 15, 'y' => 15]]]]];

    $this->getJson(route('paths.compute', $mine))->assertOk();
    $this->postJson(route('paths.store'), $mine + $wp)->assertOk();
    expect(NavigationPath::count())->toBe(1);
    foreach ([['destination_id' => $b->dest->public_id], ['qr_code_id' => $b->qr->public_id], ['qr_code_id' => (string) $a->qr->id]] as $bad) {
        $this->getJson(route('paths.compute', $bad + $mine))->assertNotFound();
        $this->postJson(route('paths.store'), $bad + $mine + $wp)->assertNotFound();
        $this->deleteJson(route('paths.destroy'), $bad + $mine)->assertNotFound();
    }
    $this->deleteJson(route('paths.destroy'), $mine)->assertOk();
    expect(NavigationPath::count())->toBe(0);

    $new = ['site_id' => $a->site->public_id, 'building_id' => $a->building->public_id, 'floor_id' => $a->floor->public_id, 'location_label' => 'Porte'];
    $this->post(route('qrcodes.store'), $new)->assertSessionHasNoErrors()->assertRedirect();
    $this->post(route('qrcodes.store'), ['floor_id' => $b->floor->public_id] + $new)->assertSessionHasErrors('floor_id');
    $this->post(route('qrcodes.store'), ['site_id' => $b->site->public_id] + $new)->assertSessionHasErrors('site_id');
});

it('enregistre et importe un plan sans prendre les QR d\'un autre plan', function () {
    $a = $this->a;
    $this->actingAs($a->user);
    $qr = ['db_id' => $a->qr->id, 'floor_level' => 0, 'label' => 'Entree', 'pos_x' => 40, 'pos_y' => 35];

    $res = $this->putJson(route('plan-editor.update', $a->site), planPayload($a, [$qr]))->assertOk();
    expect($res->json('site_id'))->toBe($a->site->public_id)->and($res->json('qrcodes.0.uuid'))->toBe($a->qr->uuid);

    // Même fichier importé comme nouveau site : le QR imprimé reste sur le plan d'origine
    $this->postJson(route('plan-editor.import'), ['json' => json_encode(planPayload($a, [$qr]))])->assertCreated();
    expect($a->qr->fresh()->floor_id)->toBe($a->floor->id)->and(QrCode::count())->toBe(2);

    // Import dans un site : le sien, pas celui d'un autre compte
    $this->postJson(route('plan-editor.import'), ['json' => json_encode(planPayload($a, [$qr])), 'target_site_id' => $a->site->public_id])->assertOk();
    $this->postJson(route('plan-editor.import'), ['json' => json_encode(planPayload($a, [])), 'target_site_id' => $this->b->site->public_id])->assertStatus(422);
    expect(QrCode::withoutTenant()->whereKey($this->b->qr->id)->exists())->toBeTrue();
});

it('ferme les listes publiques de l\'API et la lecture de plan par IA', function () {
    $this->getJson('/api/v1/sites')->assertUnauthorized();
    $this->getJson('/api/v1/sites/' . $this->a->site->public_id . '/buildings')->assertUnauthorized();
    $this->getJson('/api/v1/buildings/' . $this->a->building->public_id . '/floors')->assertUnauthorized();
    $this->postJson('/plan-editor/vision')->assertUnauthorized();

    $this->actingAs($this->a->user, 'sanctum');
    $this->getJson('/api/v1/sites')->assertOk()->assertJsonCount(1)->assertJsonPath('0.id', $this->a->site->public_id);
    $this->getJson('/api/v1/sites/' . $this->b->site->public_id . '/buildings')->assertNotFound();
    $this->getJson('/api/v1/stats')->assertOk()->assertJson(['buildings' => 1, 'floors' => 1, 'today_scans' => 1]);
});

it('garde les QR imprimés ouverts à tous, même connecté à un autre compte', function () {
    $uuid = $this->b->qr->uuid;
    $check = function () use ($uuid) {
        $this->get("/scan/$uuid")->assertOk()->assertSee('Entree Beta')->assertSee('Accueil Beta');
        $this->getJson("/api/v1/scan/$uuid/bundle")->assertOk()->assertJsonPath('destinations.0.destinations.0.label', 'Accueil Beta');
        $this->getJson("/api/v1/scan/$uuid")->assertOk()->assertJsonPath('building.name', 'Batiment Beta');
        $this->postJson('/api/v1/navigate', ['uuid' => $uuid, 'destination_id' => $this->b->dest->id])->assertOk();
        $this->postJson('/api/v1/navigate', ['uuid' => $uuid, 'destination_id' => $this->a->dest->id])->assertNotFound();
    };
    $check();
    $this->actingAs($this->a->user);
    $this->get("/scan/$uuid")->assertOk()->assertSee('Entree Beta')->assertSee('Accueil Beta');
    expect(Site::count())->toBe(1);   // le filtre est bien rétabli après la page publique
    expect(QrCode::withoutTenant()->find($this->b->qr->id)->scan_count)->toBe(2);
});

it('montre tout en mode dédié', function () {
    config(['tenancy.mode' => 'single']);
    $this->actingAs($this->a->user);
    expect(Building::count())->toBe(2);
    $this->get(route('buildings.show', $this->b->building))->assertOk();
});
