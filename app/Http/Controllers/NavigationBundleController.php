<?php
// app/Http/Controllers/NavigationBundleController.php
//
// GET /api/v1/scan/{uuid}/bundle
//
// Envoie au téléphone, en UN seul appel, tout ce qu'il faut pour calculer les
// itinéraires lui-même (moteur public/js/qrmap-pathfinder.js) :
//   - les étages du bâtiment et leurs pièces (avec les portes),
//   - les destinations actives (même format que /destinations),
//   - les tracés enregistrés par l'admin pour CE QR (waypoints / end_point).
//
// Effets :
//   - plus aucun A* côté serveur pendant la navigation ;
//   - réponse identique pour tous les visiteurs d'un même QR → cacheable
//     (ETag + Cache-Control) par le navigateur et par Cloudflare ;
//   - base du mode hors ligne : une fois le bundle en cache, plus besoin de réseau.
//
// Les endpoints /destinations et /navigate restent en place : le front les
// utilise en repli si le bundle échoue, et les anciennes vues continuent
// de fonctionner.

namespace App\Http\Controllers;

use App\Models\NavigationPath;
use App\Models\QrCode;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NavigationBundleController extends Controller
{
    public function show(Request $request, string $uuid): Response
    {
        $qr = QrCode::with('floor.building')->where('uuid', $uuid)->firstOrFail();
        $payload = self::payload($qr);

        // ── Cache HTTP : ETag sur le contenu ───────────────────────────────
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $etag = '"' . sha1($json) . '"';

        $headers = [
            'Content-Type'  => 'application/json; charset=utf-8',
            'ETag'          => $etag,
            // 5 min de fraîcheur ; au-delà, le navigateur revalide (304 si rien
            // n'a changé) tout en affichant la version en cache immédiatement.
            'Cache-Control' => 'public, max-age=300, stale-while-revalidate=86400',
        ];

        if (trim((string) $request->header('If-None-Match')) === $etag) {
            return response('', 304, $headers);
        }

        return response($json, 200, $headers);
    }

    /** Plan, destinations et tracés enregistrés pour ce QR (page de scan et vue d'ensemble des tracés). */
    public static function payload(QrCode $qr): array
    {
        $building = $qr->floor?->building;

        $floors = $building
            ? $building->floors()
                ->with(['destinations' => fn ($q) => $q->active()])
                ->orderBy('level')
                ->get()
            : collect([$qr->floor])->filter();

        // ── Étages + pièces (clé = id, comme floorsById côté front) ─────────
        $floorsById = [];
        foreach ($floors as $f) {
            $floorsById[$f->id] = [
                'id'    => $f->id,
                'label'    => $f->label ?? ('Niveau ' . $f->level),
                'label_en' => $f->label_en ?: null,
                'level'    => $f->level,
                'rooms' => $f->rooms ?? [],
                'outline' => $f->outline,
            ];
        }

        // ── Destinations groupées par étage (format de /destinations) ──────
        $groups = $floors
            ->filter(fn ($f) => $f->destinations->isNotEmpty())
            ->map(fn ($f) => [
                'floor_id'     => $f->id,
                'floor_level'  => $f->level,
                'floor_label'  => $f->label ?? 'Niveau ' . $f->level,
                'floor_label_en' => $f->label_en ?: null,
                'destinations' => $f->destinations->map(fn ($d) => [
                    'id'             => $d->id,
                    'room_id'        => $d->room_id,
                    'label'          => $d->label,
                    'label_en'       => $d->label_en ?: null,
                    'description'    => $d->description,
                    'description_en' => $d->description_en ?: null,
                    'category'    => $d->category,
                    'icon'        => $d->icon,
                    'floor_id'    => $d->floor_id,
                    'floor_label' => $f->label ?? 'Niveau ' . $f->level,
                    'floor_label_en' => $f->label_en ?: null,
                    'floor_level' => $f->level,
                    'same_floor'  => $d->floor_id === $qr->floor_id,
                ])->values(),
            ])
            ->values();

        // ── Tracés enregistrés pour CE QR, indexés par destination ─────────
        $overrides = [];
        foreach (NavigationPath::where('qr_code_id', $qr->id)->get() as $p) {
            $overrides[$p->destination_id] = [
                'waypoints' => $p->waypoints,
                'end_point' => $p->end_point ?? null,   // colonne ajoutée par fix3
                'smooth'    => (bool) $p->smooth,
                'segments'  => $p->segments ?? null,    // colonne ajoutée par paths2
            ];
        }

        $model = $building?->model_3d ?? [];

        return [
            'qr' => [
                'uuid'     => $qr->uuid,
                'floor_id' => $qr->floor_id,
                'pos_x'    => (float) $qr->pos_x,
                'pos_y'    => (float) $qr->pos_y,
                'label'    => $qr->location_label,
                'label_en' => $qr->location_label_en ?: null,
            ],
            'building' => [
                'width_m' => (float) ($model['width_m'] ?? 40),
                'depth_m' => (float) ($model['depth_m'] ?? 25),
            ],
            'floors'       => (object) $floorsById,
            'destinations' => $groups,
            'overrides'    => (object) $overrides,
        ];
    }
}
