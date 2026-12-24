<?php
// app/Http/Controllers/Admin/LeadController.php
//
// Demandes reçues par le formulaire de contact — super administrateurs et commerciaux.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $state = $request->query('etat');
        $state = is_string($state) && ($state === 'relancer' || isset(ContactRequest::STATUSES[$state])) ? $state : null;

        $leads = $this->filtered($request, $state)
            ->orderByRaw("CASE WHEN status = 'new' THEN 0 WHEN status = 'contacted' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at')->orderByDesc('id')
            ->paginate(20)->withQueryString();

        return view('admin.leads.index', [
            'leads'  => $leads,
            'state'  => $state,
            'counts' => ContactRequest::query()->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'due'    => ContactRequest::due()->count(),
        ]);
    }

    public function show(ContactRequest $lead)
    {
        return view('admin.leads.show', ['lead' => $lead->load(['notes' => fn ($q) => $q->latest('id'), 'notes.user'])]);
    }

    /** Enregistre un échange : note, nouvel état et date de relance. */
    public function update(Request $request, ContactRequest $lead)
    {
        $data = $request->validate([
            'body'         => 'nullable|string|max:5000',
            'status'       => ['required', Rule::in(array_keys(ContactRequest::STATUSES))],
            'follow_up_on' => 'nullable|date_format:Y-m-d',
        ], ['follow_up_on.date_format' => 'La date de relance n\'est pas valide.']);

        DB::transaction(function () use ($lead, $data) {
            $changed = $data['status'] !== $lead->status;
            $closed  = in_array($data['status'], ContactRequest::CLOSED, true);

            $lead->status       = $data['status'];
            $lead->follow_up_on = $closed ? null : ($data['follow_up_on'] ?? null);   // affaire close : plus de relance
            $lead->save();

            if ($changed || filled($data['body'] ?? null)) {
                $lead->notes()->create([
                    'user_id' => auth()->id(),
                    'body'    => $data['body'] ?? null,
                    'status'  => $changed ? $data['status'] : null,
                ]);
            }
        });

        return redirect()->route('admin.leads.show', $lead)->with('success', 'Suivi enregistré.');
    }

    public function destroy(ContactRequest $lead)
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('success', 'Demande supprimée.');
    }

    /** Export pour Excel : mêmes filtres que la liste. */
    public function export(Request $request)
    {
        $query = $this->filtered($request, $request->query('etat'))->orderByDesc('id');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");   // accents corrects dans Excel
            fputcsv($out, ['Reçue le', 'État', 'Relance', 'Demande', 'Nom', 'Organisation', 'Téléphone', 'E-mail', 'Bâtiment', 'Message'], ';', '"', '');
            foreach ($query->lazy() as $l) {
                fputcsv($out, array_map(self::cell(...), [
                    $l->received_at->format('d/m/Y H:i'), $l->status_label, $l->follow_up_on?->format('d/m/Y'),
                    $l->subject_label, $l->name, $l->organization, $l->phone, $l->email, $l->building_type, $l->message,
                ]), ';', '"', '');
            }
            fclose($out);
        }, 'demandes-qrmap-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Le texte vient de visiteurs inconnus : Excel ne doit jamais l'exécuter comme une formule. */
    private static function cell(?string $value): string
    {
        $value = (string) $value;
        $isPhone = preg_match('/^\+?[\d\s().-]+$/', $value) && ! str_starts_with($value, '-');

        return ! $isPhone && preg_match('/^\s*[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }

    private function filtered(Request $request, mixed $state)
    {
        $search = $request->query('q');

        return ContactRequest::query()
            ->when($state === 'relancer', fn ($q) => $q->due())
            ->when(is_string($state) && isset(ContactRequest::STATUSES[$state]), fn ($q) => $q->where('status', $state))
            ->when(is_string($search) && trim($search) !== '', function ($q) use ($search) {
                $like = '%' . preg_replace('/[!%_]/', '!$0', trim($search)) . '%';
                $q->where(function ($w) use ($like) {
                    foreach (['name', 'organization', 'phone', 'email', 'message'] as $column) {
                        $w->orWhereRaw("$column LIKE ? ESCAPE '!'", [$like]);
                    }
                });
            });
    }
}
