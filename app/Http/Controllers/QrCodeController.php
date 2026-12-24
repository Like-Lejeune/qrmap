<?php
// =============================================
// app/Http/Controllers/QrCodeController.php — VERSION FINALE
// =============================================
namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Floor;
use App\Models\QrCode;
use App\Models\Site;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class QrCodeController extends Controller
{
    public function index()
    {
        $qrcodes = QrCode::with(['site', 'building', 'floor'])->latest()->paginate(30);
        return view('qrcodes.index', compact('qrcodes'));
    }

    /** Les QR codes se posent sur le plan : ouvre l'éditeur du bon site, ou la liste des plans. */
    public function create(Request $request)
    {
        $site = Building::findByPublicId($request->query('building_id'))?->site;

        return redirect()->to($site ? route('plan-editor.edit', $site) : route('plan-editor.index'))
            ->with('success', __('Les QR codes se posent directement sur le plan : outil « Poser un QR ».'));
    }

    public function store(Request $request, QrCodeService $service)
    {
        $result = $service->generate(self::validated($request));
        return redirect()
            ->route('qrcodes.show', $result['qr_code'])
            ->with('success', __('QR Code généré avec succès !'));
    }

    /**
     * Données d'un nouveau QR : le site, le bâtiment et l'étage (identifiants chiffrés)
     * doivent appartenir au compte connecté et se correspondre.
     */
    public static function validated(Request $request): array
    {
        $data = $request->validate([
            'site_id'        => 'required|string',
            'building_id'    => 'nullable|string',
            'floor_id'       => 'nullable|string',
            'location_label' => 'required|string|max:255',
            'pos_x'          => 'nullable|numeric|min:0|max:100',
            'pos_y'          => 'nullable|numeric|min:0|max:100',
        ]);

        $site     = Site::findByPublicId($data['site_id']);
        $building = Building::findByPublicId($data['building_id'] ?? null);
        $floor    = Floor::findByPublicId($data['floor_id'] ?? null);

        $errors = array_filter([
            'site_id'     => ! $site,
            'building_id' => ! empty($data['building_id']) && (! $building || $building->site_id !== $site?->id),
            'floor_id'    => ! empty($data['floor_id']) && (! $floor || $floor->building_id !== $building?->id),
        ]);
        if ($errors) {
            throw ValidationException::withMessages(array_map(fn () => __('Élément introuvable.'), $errors));
        }

        return ['site_id' => $site->id, 'building_id' => $building?->id, 'floor_id' => $floor?->id] + $data;
    }

    public function show(QrCode $qrcode)
    {
        $qrcode->load(['site', 'building', 'floor']);
        return view('qrcodes.show', compact('qrcode'));
    }

 public function print()
    {
        $sites   = Site::all();
        $qrcodes = QrCode::with(['site', 'building', 'floor'])
            ->orderBy('site_id')
            ->orderBy('building_id')
            ->get();

        // Préparer les données JS ici, pas dans la vue
        $qrcodesJs = $qrcodes->map(function ($q) {
            return [
                'id'       => $q->public_id,
                'uuid'     => $q->uuid,
                'label'    => $q->location_label,
                'site'     => $q->site?->name,
                'building' => $q->building?->name,
                'floor'    => $q->floor?->label,
                'image'    => Storage::disk('public')->exists('qrcodes/'.$q->uuid.'.svg')
                                ? asset('storage/qrcodes/'.$q->uuid.'.svg')
                                : null,
                'url'      => route('scan.show', $q->uuid),
            ];
        })->values();

    return view('qrcodes.print', compact('qrcodes', 'sites', 'qrcodesJs'));
}

    public function destroy(QrCode $qrcode)
    {
        Storage::disk('public')->delete('qrcodes/' . $qrcode->uuid . '.svg');
        $qrcode->delete();
        return redirect()->route('qrcodes.index')->with('success', __('QR Code supprimé.'));
    }
}