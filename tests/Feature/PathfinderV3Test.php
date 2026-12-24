<?php

use App\Models\QrCode;
use App\Models\Site;
use App\Models\User;
use App\Services\AStarPathfinder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

const PLAN = ['outline' => null, 'w' => 50.0, 'd' => 40.0];
const L_PLAN = ['outline' => [['x' => 0, 'y' => 0], ['x' => 40, 'y' => 0], ['x' => 40, 'y' => 60], ['x' => 100, 'y' => 60], ['x' => 100, 'y' => 100], ['x' => 0, 'y' => 100]], 'w' => 50.0, 'd' => 40.0];
const L_PLAN_FULL = ['outline' => [['x' => 0, 'y' => 0], ['x' => 100, 'y' => 0], ['x' => 100, 'y' => 100], ['x' => 0, 'y' => 100]], 'w' => 50.0, 'd' => 40.0];

function piece(string $name, $x, $y, $w, $h, array $more = []): array
{
    return ['id' => $name, 'name' => $name, 'x' => $x, 'y' => $y, 'w' => $w, 'h' => $h] + $more;
}
/** Le tracé passe-t-il dans ce rectangle (en %) ? Points pris tous les ~10 cm. */
function traverse(array $path, $x, $y, $w, $h): bool
{
    for ($i = 1; $i < count($path); $i++) for ($t = 0; $t <= 400; $t++) {
        $px = $path[$i - 1]['x'] + ($path[$i]['x'] - $path[$i - 1]['x']) * $t / 400;
        $py = $path[$i - 1]['y'] + ($path[$i]['y'] - $path[$i - 1]['y']) * $t / 400;
        if ($px > $x && $px < $x + $w && $py > $y && $py < $y + $h) return true;
    }
    return false;
}
function trajet(array $rooms, array $from, array $to, array $plan, bool $solid = false): array
{
    return (new AStarPathfinder)->find($rooms, $from, $to, $solid, $plan);
}

it('donne le même trajet que le téléphone', function () {
    foreach (json_decode(file_get_contents(base_path('tests/fixtures/pathfinder-cases.json')), true) as $i => $c) {
        $path = trajet($c['rooms'], $c['from'], $c['to'], $c['plan'], $c['solid']);
        expect(count($path))->toBe(count($c['expected']), "plan $i");
        foreach ($path as $k => $p) {
            expect(abs($p['x'] - $c['expected'][$k]['x']) + abs($p['y'] - $c['expected'][$k]['y']))->toBeLessThan(0.03, "plan $i, point $k");
        }
    }
});

it('ne sort jamais du contour', function () {
    $path = trajet([], ['x' => 20, 'y' => 5], ['x' => 90, 'y' => 70], L_PLAN);
    expect(traverse($path, 40.5, 0, 60, 59))->toBeFalse();
    // Sans contour, la ligne directe coupe l'angle
    expect(traverse(trajet([], ['x' => 20, 'y' => 5], ['x' => 90, 'y' => 70], PLAN), 40.5, 0, 60, 59))->toBeTrue();
});

it('ne passe pas par une petite fente, mais bien par un vrai passage', function () {
    // Deux pièces barrent la largeur : 0,5 m entre elles, 2 m de passage à droite
    $rooms = [piece('A', 0, 40, 40, 20), piece('B', 41, 40, 55, 20)];
    $path = trajet($rooms, ['x' => 40.5, 'y' => 20], ['x' => 40.5, 'y' => 80], PLAN);
    expect(traverse($path, 40, 41, 1, 18))->toBeFalse()->and(traverse($path, 96, 41, 4, 18))->toBeTrue();
});

it('respecte le type choisi, pas seulement le nom', function () {
    $from = ['x' => 10, 'y' => 50]; $to = ['x' => 90, 'y' => 50];
    $go = fn (array $more, string $name = 'Zone') => traverse(trajet([piece($name, 40, 20, 20, 60, $more)], $from, $to, L_PLAN_FULL), 41, 21, 18, 58);
    expect($go(['zone' => 'circ']))->toBeTrue()
        ->and($go(['zone' => 'block'], 'Couloir'))->toBeFalse()
        ->and($go(['zone' => 'room'], 'Hall'))->toBeFalse()
        ->and($go([], 'Couloir'))->toBeTrue()->and($go([], 'Salle'))->toBeFalse();
});


it('traverse une pelouse seulement si le détour est trop long', function () {
    $from = ['x' => 10, 'y' => 50]; $to = ['x' => 90, 'y' => 50];
    expect(traverse(trajet([piece('Pelouse', 40, 40, 20, 20)], $from, $to, L_PLAN_FULL), 41, 41, 18, 18))->toBeFalse()    // petit détour : on contourne
        ->and(traverse(trajet([piece('Pelouse', 45, 0, 10, 100)], $from, $to, L_PLAN_FULL), 46, 1, 8, 98))->toBeTrue();    // elle barre tout : on traverse
});

it('entre par la porte d\'une pièce en L et marche au milieu du couloir', function () {
    $l = piece('Salle en L', 60, 60, 40, 40, ['shape' => 'poly', 'points' => [[60, 60], [100, 60], [100, 100], [85, 100], [85, 75], [60, 75]], 'doors' => [['x' => 72, 'y' => 75]]]);
    $f = new AStarPathfinder;
    [$to, $solid] = $f->arrival($l);
    $path = $f->find([$l], ['x' => 10, 'y' => 90], $to, $solid, L_PLAN_FULL);
    expect(end($path))->toEqual(['x' => 72, 'y' => 75])->and(traverse($path, 60.5, 60.5, 39, 14))->toBeFalse();

    // Couloir de 4 m entre deux rangées de pièces : le trajet reste près de l'axe (y = 50 %)
    $path = trajet([piece('Haut', 10, 0, 80, 45), piece('Bas', 10, 55, 80, 45)], ['x' => 2, 'y' => 50], ['x' => 98, 'y' => 50], L_PLAN_FULL);
    foreach ($path as $p) expect(abs($p['y'] - 50))->toBeLessThan(2);
});

it('atteint quand même une pièce dont la porte est murée', function () {
    $rooms = [piece('Salle', 40, 40, 20, 20, ['doors' => [['x' => 50, 'y' => 40]]]), piece('Mur', 30, 10, 40, 30)];
    $f = new AStarPathfinder;
    [$to, $solid] = $f->arrival($rooms[0]);
    expect(count($f->find($rooms, ['x' => 5, 'y' => 90], $to, $solid, L_PLAN_FULL)))->toBeGreaterThan(1);
});

it('enregistre le type et l\'applique partout', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
    $this->postJson('/plan-editor', [
        'site' => ['name' => 'S', 'latitude' => null, 'longitude' => null], 'building' => ['name' => 'B', 'model_3d' => ['width_m' => 50, 'depth_m' => 40]],
        'floors' => [['level' => 0, 'label' => 'RDC', 'outline' => L_PLAN['outline'], 'rooms' => [piece('Bassin rond', 10, 30, 20, 20, ['zone' => 'block']), piece('Guichet', 80, 65, 15, 15, ['door' => ['x' => 80, 'y' => 72], 'doors' => [['x' => 80, 'y' => 72]]])]]],
        'destinations' => [['floor_level' => 0, 'room_id' => 'Guichet', 'label' => 'Guichet']], 'qrcodes' => [['floor_level' => 0, 'label' => 'E', 'pos_x' => 20, 'pos_y' => 5]],
    ])->assertCreated();
    $qr = QrCode::first(); $dest = $qr->floor->destinations()->first();
    expect($qr->floor->rooms[0]['zone'])->toBe('block');
    $nav = $this->postJson('/api/v1/navigate', ['uuid' => $qr->uuid, 'destination_id' => $dest->id])->assertOk()->json('path');
    $ed  = $this->getJson(route('paths.compute', ['qr_code_id' => $qr->public_id, 'destination_id' => $dest->public_id]))->assertOk()->json('segments.0.waypoints');
    expect($nav)->toEqual($ed)->and(traverse($nav, 40.5, 0, 60, 59))->toBeFalse()->and(traverse($nav, 10.5, 30.5, 19, 19))->toBeFalse();
});

it('peut revenir à l\'ancien calcul', function () {
    $floor = (object) ['building' => (object) ['model_3d' => ['width_m' => 30, 'depth_m' => 20]], 'outline' => null];
    expect(AStarPathfinder::planOf($floor))->toEqual(['outline' => null, 'w' => 30, 'd' => 20]);
    config(['qrmap.pathfinder' => 'v2']);
    expect(AStarPathfinder::planOf($floor))->toBeNull();
});
