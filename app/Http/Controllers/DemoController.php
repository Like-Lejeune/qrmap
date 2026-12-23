<?php
// app/Http/Controllers/DemoController.php
//
// Démo publique de QRMap, sans base de données :
//   GET /demo              → page de présentation (choix du bâtiment + téléphone)
//   GET /demo/{scenario}   → la VRAIE page de scan (scan/show.blade.php),
//                            alimentée par un plan de démonstration embarqué.
//
// Les plans de démo sont dans resources/demo/{scenario}.json :
//   { title, subtitle, location_label, width_m, depth_m, try, bundle: {floors, destinations, qr, overrides} }
// `bundle` a exactement le format de GET /api/v1/scan/{uuid}/bundle.
//
// Aucun scan n'est enregistré, aucune statistique n'est faussée.

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class DemoController extends Controller
{
    /** Ordre d'affichage des scénarios sur la page /demo */
    private const ORDER = ['hopital', 'campus'];

    public function index()
    {
        $scenarios = [];
        foreach (self::ORDER as $key) {
            if ($s = $this->load($key)) {
                unset($s['bundle']);
                $scenarios[$key] = $s;
            }
        }
        abort_if(empty($scenarios), 404);

        $current = request('plan');
        if (!isset($scenarios[$current])) {
            $current = array_key_first($scenarios);
        }

        return view(\App\Http\Middleware\SiteLocale::isEn() ? 'en.demo' : 'demo', compact('scenarios', 'current'));
    }

    public function scan(string $scenario)
    {
        $s = $this->load($scenario);
        abort_if($s === null, 404);

        $bundle = $s['bundle'];
        $qr     = $bundle['qr'] ?? [];
        $floors = collect($bundle['floors'] ?? [])->values();

        // Objets minimaux attendus par scan/show.blade.php
        $qrcode = (object) [
            'uuid'           => 'demo-' . $scenario,
            'location_label' => $s['location_label'] ?? 'Démo',
            'location_label_en' => $s['location_label_en'] ?? null,
            'pos_x'          => $qr['pos_x'] ?? null,
            'pos_y'          => $qr['pos_y'] ?? null,
        ];
        $building = (object) [
            'model_3d' => ['width_m' => $s['width_m'] ?? 40, 'depth_m' => $s['depth_m'] ?? 25],
        ];
        $currentFloor = (object) ($floors->firstWhere('id', $qr['floor_id'] ?? null) ?? $floors->first() ?? []);

        return view('scan.show', [
            'qrcode'       => $qrcode,
            'site'         => null,
            'building'     => $building,
            'currentFloor' => $currentFloor,
            'allFloors'    => $floors,
            'demoBundle'   => $bundle,     // active partials/demo-shim
        ]);
    }

    private function load(string $key): ?array
    {
        if (!preg_match('/^[a-z0-9-]{1,40}$/', $key)) {
            return null;
        }
        $path = resource_path("demo/{$key}.json");
        if (!File::exists($path)) {
            return null;
        }
        $data = json_decode(File::get($path), true);
        return is_array($data) && isset($data['bundle']) ? $data : null;
    }
}
