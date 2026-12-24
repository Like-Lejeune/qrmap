<?php

// =============================================
// routes/api.php  — VERSION FINALE
// =============================================
use App\Http\Controllers\NavigationController;
use App\Http\Controllers\Api\BuildingApiController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AiGuideController;
use App\Http\Controllers\NavigationBundleController;

Route::post('/v1/scan/{uuid}/guide', [AiGuideController::class, 'chat'])
    ->middleware('throttle:20,1');
Route::get('/v1/scan/{uuid}/bundle', [NavigationBundleController::class, 'show']);
Route::prefix('v1')->group(function () {
 
    Route::get('/scan/{uuid}/destinations', [NavigationController::class, 'destinations']);
    Route::post('/navigate', [NavigationController::class, 'navigate']);
 
    // === ENDPOINT PUBLIC DE SCAN ===
    // GET /api/v1/scan/{uuid}
    // Retourne les données complètes pour un QR code scanné
    Route::get('/scan/{uuid}', function (string $uuid) {
        $qr = \App\Models\QrCode::with(['site', 'building.floors', 'floor'])
            ->where('uuid', $uuid)
            ->firstOrFail();
 
        return response()->json([
            'status'        => 'ok',
            'uuid'          => $qr->uuid,
            'location'      => $qr->location_label,
            'position'      => ['x' => $qr->pos_x, 'y' => $qr->pos_y],
            'scan_count'    => $qr->scan_count,
            'site' => $qr->site ? [
                'id'        => $qr->site->public_id,
                'name'      => $qr->site->name,
                'address'   => $qr->site->address,
                'latitude'  => $qr->site->latitude,
                'longitude' => $qr->site->longitude,
            ] : null,
            'building' => $qr->building ? [
                'id'           => $qr->building->public_id,
                'name'         => $qr->building->name,
                'floors_count' => $qr->building->floors_count,
                'dimensions'   => $qr->building->model_3d,
            ] : null,
            'current_floor' => $qr->floor ? [
                'id'    => $qr->floor->public_id,
                'level' => $qr->floor->level,
                'label' => $qr->floor->label,
                'rooms' => $qr->floor->rooms ?? [],
            ] : null,
            'all_floors' => $qr->building?->floors
                ->sortBy('level')
                ->map(fn($f) => [
                    'id'    => $f->public_id,
                    'level' => $f->level,
                    'label' => $f->label,
                    'rooms' => $f->rooms ?? [],
                ])->values() ?? [],
        ]);
    })->name('api.scan');
 
    // === ENDPOINTS PROTÉGÉS (token Sanctum) ===
    Route::middleware('auth:sanctum')->group(function () {
 
        // Sites, bâtiments et étages du compte connecté
        Route::get('/sites', fn () => response()->json(
            \App\Models\Site::withCount('buildings')->get()->map(fn ($s) => [
                'id'              => $s->public_id,
                'name'            => $s->name,
                'address'         => $s->address,
                'latitude'        => $s->latitude,
                'longitude'       => $s->longitude,
                'buildings_count' => $s->buildings_count,
            ])
        ));
        Route::get('/sites/{site}/buildings', [BuildingApiController::class, 'bySite']);
        Route::get('/buildings/{building}/floors', [BuildingApiController::class, 'floors']);
 
        // Statistiques globales
        Route::get('/stats', function () {
            return response()->json([
                'sites'      => \App\Models\Site::count(),
                'buildings'  => \App\Models\Building::count(),
                'floors'     => \App\Models\Floor::count(),
                'qrcodes'    => \App\Models\QrCode::count(),
                'total_scans'=> \App\Models\QrCode::sum('scan_count'),
                'today_scans'=> \App\Models\ScanLog::whereHas('qrCode')->whereDate('scanned_at', today())->count(),
            ]);
        });
 
        // CRUD Sites
        Route::apiResource('sites', \App\Http\Controllers\SiteController::class)->only(['show', 'store', 'update']);
 
        // Générer un QR code via API
        Route::post('/qrcodes', function (Request $request) {
            $data = \App\Http\Controllers\QrCodeController::validated($request);
            $result = app(\App\Services\QrCodeService::class)->generate($data);
            return response()->json([
                'uuid'      => $result['uuid'],
                'scan_url'  => $result['scan_url'],
                'image_url' => asset('storage/qrcodes/' . $result['uuid'] . '.svg'),
            ], 201);
        });
    });
});