<?php
// app/Http/Controllers/NavigationPathController.php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\NavigationPath;
use App\Models\QrCode;
use App\Models\Site;
use App\Services\AStarPathfinder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NavigationPathController extends Controller
{
    /**
     * Affiche l'éditeur de tracé pour un site.
     * GET /admin/paths/{site}/editor
     */
    public function editor(Site $site)
    {
        $building = $site->buildings()->with(['floors.destinations'])->first();

        $origins = collect();
        $dests   = collect();

        if ($building) {
            foreach ($building->floors->sortBy('level') as $floor) {
                foreach (QrCode::where('floor_id', $floor->id)->get() as $qr) {
                    $origins->push([
                        'id'          => $qr->public_id,
                        'label'       => $qr->location_label ?? ('QR ' . substr($qr->uuid, 0, 8)),
                        'floor_level' => $floor->level,
                        'x'           => $qr->pos_x,
                        'y'           => $qr->pos_y,
                    ]);
                }
                foreach ($floor->destinations as $d) {
                    $room = $this->resolveRoom($floor, $d);
                    $dests->push([
                        'id'          => $d->public_id,
                        'label'       => $d->label,
                        'floor_level' => $floor->level,
                        'x'           => $room['cx'] ?? null,
                        'y'           => $room['cy'] ?? null,
                    ]);
                }
            }
        }

        return view('admin.path-editor', [
            'site'    => $site,
            'building' => $building,
            'origins' => $origins->values(),
            'dests'   => $dests->values(),
        ]);
    }

    /**
     * Calcule le(s) tronçon(s) d'un trajet (mono ou multi-étage) pour l'éditeur.
     * Si un tracé est déjà enregistré, ses waypoints sont réutilisés par tronçon.
     * GET /admin/paths/compute?qr_code_id=..&destination_id=..
     */
    public function compute(Request $request, AStarPathfinder $astar): JsonResponse
    {
        [$qr, $dest] = $this->endpoints($request);

        $existing = NavigationPath::where('qr_code_id', $qr->id)
            ->where('destination_id', $dest->id)->first();
        $saved = $existing ? $existing->segmentsData() : null;

        $sameFloor = $qr->floor_id === $dest->floor_id;

        // ── Mono-étage : un seul tronçon ───────────────────────────────────
        if ($sameFloor) {
           $floor = $qr->floor;
            $rooms = $floor->rooms ?? [];
            $from  = ['x' => (float) $qr->pos_x, 'y' => (float) $qr->pos_y];
            $room  = $dest->getRoom();

            // Arrivée : porte choisie > porte la plus rapide > centre (sans porte)
            [$to, $solidEnd] = $astar->arrival($room, $saved[0]['end_point'] ?? null);

            // Tracé figé à la main (s'il finit sur une porte) ? sinon A* vers $to
            $wp = $astar->savedPathUsable($room, $saved[0]['waypoints'] ?? null)
                ? $saved[0]['waypoints']
                : ($astar->find($rooms, $from, $to, $solidEnd, AStarPathfinder::planOf($floor)) ?: [$from, $to]);
            $to = $this->lastPoint($wp, $to);

            return response()->json([
                'multi'    => false,
                'exists'   => (bool) $existing,
                'segments' => [[
                    'floor_id'     => $floor->id,
                    'floor_label'  => $floor->label,
                    'role'         => 'direct',
                    'rooms'        => $rooms,
                    'outline'      => $floor->outline,
                    'from'         => $from,
                    'to'           => $to,
                    'end_point'    => $saved[0]['end_point'] ?? null,   // ← AJOUT
                    'waypoints'    => $wp,
                    'smooth'       => (bool) ($saved[0]['smooth'] ?? false),
                    'editable_end' => true,   // destination déplaçable
                    'dest_room_id' => $dest->room_id,
                ]],
            ]);
        }

        // ── Multi-étage : deux tronçons autour du connecteur ───────────────
        $cf = $qr->floor;  $df = $dest->floor;
        $cr = $cf->rooms ?? [];  $dr = $df->rooms ?? [];
        $from = ['x' => (float) $qr->pos_x, 'y' => (float) $qr->pos_y];

        $connC = $astar->findConnectorRoom($cr, $from);
        $near  = $connC ? $astar->roomCenter($connC) : null;
        $connD = $astar->findConnectorRoom($dr, $near);

        $room = $dest->getRoom();

        // Tronçon 2 : porte choisie > porte la plus rapide > centre (sans porte)
        [$to, $solidEnd2] = $astar->arrival($room, $saved[1]['end_point'] ?? null);

        $connCcenter = $connC ? $astar->roomCenter($connC) : ['x' => 50, 'y' => 95];
        $connDcenter = $connD ? $astar->roomCenter($connD) : $connCcenter;

        $leg1 = ($saved[0]['waypoints'] ?? null) ?: ($astar->find($cr, $from, $connCcenter, false, AStarPathfinder::planOf($cf)) ?: [$from, $connCcenter]);
        $leg2 = $astar->savedPathUsable($room, $saved[1]['waypoints'] ?? null)
            ? $saved[1]['waypoints']
            : ($astar->find($dr, $connDcenter, $to, $solidEnd2, AStarPathfinder::planOf($df)) ?: [$connDcenter, $to]);
        $to = $this->lastPoint($leg2, $to);

        return response()->json([
            'multi'    => true,
            'exists'   => (bool) $existing,
            'segments' => [
                [
                    'floor_id'     => $cf->id,
                    'floor_label'  => $cf->label,
                    'role'         => 'vers_connecteur',
                    'rooms'        => $cr,
                    'outline'      => $cf->outline,
                    'from'         => $from,
                    'to'           => $connCcenter,
                    'waypoints'    => $leg1,
                    'smooth'       => (bool) ($saved[0]['smooth'] ?? false),
                    'editable_end' => false,   // arrivée = ascenseur (fixe)
                    'connector'    => $connC,
                ],
                [
                    'floor_id'     => $df->id,
                    'floor_label'  => $df->label,
                    'role'         => 'depuis_connecteur',
                    'rooms'        => $dr,
                    'outline'      => $df->outline,
                    'from'         => $connDcenter,
                    'to'           => $to,
                    'waypoints'    => $leg2,
                    'smooth'       => (bool) ($saved[1]['smooth'] ?? false),
                    'editable_end' => true,    // destination déplaçable
                    'dest_room_id' => $dest->room_id,
                    'connector'    => $connD,
                ],
            ],
        ]);
    }

    /**
     * Enregistre le tracé (un ou plusieurs tronçons).
     * POST /admin/paths
     */
    public function store(Request $request): JsonResponse
    {
        [$qr, $dest] = $this->endpoints($request);
        $data = $request->validate([
            'segments'                  => 'required|array|min:1',
            'segments.*.floor_id'       => 'nullable|integer',
            'segments.*.role'           => 'nullable|string|max:32',
            'segments.*.smooth'         => 'boolean',

            'segments.*.end_point'      => 'nullable|array',
            'segments.*.end_point.x'    => 'required_with:segments.*.end_point|numeric|min:0|max:100',
            'segments.*.end_point.y'    => 'required_with:segments.*.end_point|numeric|min:0|max:100',

            'segments.*.waypoints'      => 'nullable|array|min:2',
            'segments.*.waypoints.*.x'  => 'required_with:segments.*.waypoints|numeric',
            'segments.*.waypoints.*.y'  => 'required_with:segments.*.waypoints|numeric',
        ]);
        foreach ($data['segments'] as $i => $s) {
                    if (empty($s['waypoints']) && empty($s['end_point'])) {
                        return response()->json([
                            'message' => __("Le tronçon #:i doit avoir un tracé ou un point d'arrivée.", ['i' => $i]),
                        ], 422);
                    }
        }
        $path = $this->persist($qr, $dest, $data['segments']);
        $isMulti = count($data['segments']) > 1;

        return response()->json(['id' => $path->id, 'message' => __('Tracé enregistré'), 'multi' => $isMulti]);
    }

    // ──────────────────────────────────────────────────────────────────
    // Tous les tracés d'un QR
    // ──────────────────────────────────────────────────────────────────

    /** Écran « Tous les tracés » d'un site. */
    public function overview(Request $request, Site $site)
    {
        $building = $site->buildings()->with('floors')->first();
        $levels   = $building ? $building->floors->pluck('level', 'id') : collect();

        $origins = QrCode::whereIn('floor_id', $levels->keys())->get()
            ->map(fn ($q) => ['id' => $q->public_id, 'label' => $q->location_label ?? ('QR ' . substr($q->uuid, 0, 8)), 'level' => $levels[$q->floor_id]])
            ->sortBy([['level', 'asc'], ['label', 'asc']])->values();

        return view('admin.paths-overview', ['site' => $site, 'origins' => $origins]);
    }

    /**
     * Plan, destinations et tracés enregistrés d'un QR. Les trajets automatiques sont
     * calculés dans le navigateur, avec le même moteur que le téléphone du visiteur.
     */
    public function all(Request $request): JsonResponse
    {
        $request->validate(['qr_code_id' => 'required|string']);
        $qr = QrCode::findByPublicId($request->input('qr_code_id'));
        abort_unless($qr?->floor, 404);

        $data = NavigationBundleController::payload($qr);
        $ids  = Destination::whereIn('floor_id', array_keys((array) $data['floors']))->get()->mapWithKeys(fn ($d) => [$d->id => $d->public_id]);

        return response()->json($data + ['public_ids' => (object) $ids->all()]);
    }

    /**
     * Enregistre plusieurs tracés d'un même QR en une fois.
     * items.*.segments = null : retour au calcul automatique.
     * Un tronçon sans waypoints reste, lui aussi, calculé automatiquement.
     */
    public function batch(Request $request): JsonResponse
    {
        $data = $request->validate([
            'qr_code_id'                       => 'required|string',
            'items'                            => 'required|array|min:1|max:500',
            'items.*.destination_id'           => 'required|string',
            'items.*.segments'                 => 'nullable|array|min:1|max:2',
            'items.*.segments.*.floor_id'      => 'nullable|integer',
            'items.*.segments.*.role'          => 'nullable|string|max:32',
            'items.*.segments.*.smooth'        => 'boolean',
            'items.*.segments.*.end_point'     => 'nullable|array',
            'items.*.segments.*.end_point.x'   => 'required_with:items.*.segments.*.end_point|numeric|between:0,100',
            'items.*.segments.*.end_point.y'   => 'required_with:items.*.segments.*.end_point|numeric|between:0,100',
            'items.*.segments.*.waypoints'     => 'nullable|array|min:2|max:200',
            'items.*.segments.*.waypoints.*.x' => 'required|numeric|between:0,100',
            'items.*.segments.*.waypoints.*.y' => 'required|numeric|between:0,100',
        ]);

        $qr = QrCode::findByPublicId($data['qr_code_id']);
        abort_unless($qr?->floor, 404);

        // Toutes les destinations sont vérifiées avant d'écrire quoi que ce soit
        $dests = [];
        foreach ($data['items'] as $i => $item) {
            $dest = Destination::findByPublicId($item['destination_id']);
            abort_unless($dest && $dest->floor->building_id === $qr->floor->building_id, 404);
            $dests[$i] = $dest;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($data, $qr, $dests) {
            foreach ($data['items'] as $i => $item) {
                $segments = $item['segments'] ?? null;
                $empty = !$segments || !array_filter($segments, fn ($s) => !empty($s['waypoints']) || !empty($s['end_point']));
                if ($empty) {
                    NavigationPath::where('qr_code_id', $qr->id)->where('destination_id', $dests[$i]->id)->delete();
                } else {
                    $this->persist($qr, $dests[$i], $segments);
                }
            }
        });

        return response()->json(['saved' => count($dests), 'message' => __('Tracés enregistrés')]);
    }

    private function persist(QrCode $qr, Destination $dest, array $segments0): NavigationPath
    {
        $segments = array_map(function ($s) {
            return [
                'floor_id'  => $s['floor_id'] ?? null,
                'role'      => $s['role'] ?? 'direct',
                'smooth'    => (bool) ($s['smooth'] ?? false),
                'end_point' => $s['end_point'] ?? null,     // ← porte (ou null)
                'waypoints' => $s['waypoints'] ?? null,     // ← peut être null
            ];
        }, $segments0);

        $isMulti = count($segments) > 1;
        $first   = $segments[0];

        return NavigationPath::updateOrCreate(
            ['qr_code_id' => $qr->id, 'destination_id' => $dest->id],
            [
                // Compat mono-étage : 1er tronçon dans waypoints/smooth
                'waypoints' => $first['waypoints'],
                'smooth'    => $first['smooth'],
                'end_point' => $first['end_point'],   // ← porte du 1er tronçon
                // Multi-étage : tableau complet (sinon null)
                'segments'  => $isMulti ? $segments : null,
            ]
        );
    }

    /**
     * Supprime le tracé enregistré → retour A* automatique.
     * DELETE /admin/paths
     */
    public function destroy(Request $request): JsonResponse
    {
        [$qr, $dest] = $this->endpoints($request);

        NavigationPath::where('qr_code_id', $qr->id)
            ->where('destination_id', $dest->id)
            ->delete();

        return response()->json(['message' => __('Tracé réinitialisé (A* automatique)')]);
    }

    // ──────────────────────────────────────────────────────────────────

    /**
     * Départ (QR) et arrivée (destination) demandés : ils doivent appartenir au compte
     * connecté et au même bâtiment.
     *
     * @return array{0: QrCode, 1: Destination}
     */
    private function endpoints(Request $request): array
    {
        $request->validate(['qr_code_id' => 'required|string', 'destination_id' => 'required|string']);

        $qr   = QrCode::findByPublicId($request->input('qr_code_id'));
        $dest = Destination::findByPublicId($request->input('destination_id'));
        abort_unless($qr?->floor && $dest && $qr->floor->building_id === $dest->floor->building_id, 404);

        return [$qr, $dest];
    }

    private function resolveRoom($floor, Destination $dest): array
    {
        foreach ($floor->rooms ?? [] as $r) {
            if (($r['id'] ?? null) === $dest->room_id) {
                $x = $r['x'] ?? 0; $y = $r['y'] ?? 0; $w = $r['w'] ?? 0; $h = $r['h'] ?? 0;
                return ['cx' => $x + $w / 2, 'cy' => $y + $h / 2, 'x' => $x, 'y' => $y, 'w' => $w, 'h' => $h];
            }
        }
        return ['cx' => 50, 'cy' => 50];
    }

    /** Dernier point réel du tracé (la porte effectivement atteinte). */
    private function lastPoint(?array $wp, array $fallback): array
    {
        $p = $wp ? end($wp) : null;
        if (is_array($p) && isset($p['x'], $p['y'])) {
            return ['x' => (float) $p['x'], 'y' => (float) $p['y']];
        }
        return ['x' => (float) $fallback['x'], 'y' => (float) $fallback['y']];
    }
}