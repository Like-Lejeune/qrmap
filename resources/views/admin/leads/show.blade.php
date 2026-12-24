{{-- resources/views/admin/leads/show.blade.php — une demande et son suivi --}}
@extends('layouts.app')
@section('title', $lead->name . ' — Demandes QRMap')

@push('styles')
<style>
    .lead-grid{display:grid;grid-template-columns:minmax(0,3fr) minmax(0,2fr);gap:1rem;align-items:start}
    @media(max-width:820px){.lead-grid{grid-template-columns:minmax(0,1fr)}}
    .facts{display:grid;grid-template-columns:max-content minmax(0,1fr);gap:8px 16px;font-size:14px}
    .facts dt{color:var(--muted)}.facts dd{overflow-wrap:anywhere}
    .msg{white-space:pre-line;overflow-wrap:anywhere;font-size:15px}
    .note{border-top:1px solid var(--border);padding:12px 0}.note:first-of-type{border-top:none}
</style>
@endpush

@section('content')
<div class="breadcrumb"><a href="{{ route('admin.leads.index') }}">Demandes</a><span class="sep">/</span><span>{{ $lead->name }}</span></div>

<div class="page-header">
    <div>
        <h1 class="page-title" style="overflow-wrap:anywhere">{{ $lead->name }}</h1>
        <p class="page-sub">{{ $lead->subject_label }} · reçue le {{ $lead->received_at->translatedFormat('j F Y à H:i') }}</p>
    </div>
    @include('admin.leads._status', ['status' => $lead->status])
</div>

<div class="btn-actions" style="margin-bottom:1.5rem">
    @if ($lead->whatsapp_url)<a class="btn btn-primary" href="{{ $lead->whatsapp_url }}" target="_blank" rel="noopener">WhatsApp</a>@endif
    <a class="btn btn-outline" href="tel:{{ preg_replace('/[^\d+]/', '', $lead->phone) }}">Appeler</a>
    @if ($lead->email)<a class="btn btn-outline" href="mailto:{{ $lead->email }}?subject={{ rawurlencode($lead->is_english ? 'Your QRMap enquiry' : 'Votre demande QRMap') }}">E-mail</a>@endif
</div>

<div class="lead-grid">
    <div>
        <div class="card" style="margin-bottom:1rem">
            <div class="card-title">La demande</div>
            <dl class="facts">
                <dt>Organisation</dt><dd>{{ $lead->organization ?: '—' }}</dd>
                <dt>Bâtiment</dt><dd>{{ $lead->building_type ?: '—' }}</dd>
                <dt>Téléphone</dt><dd>{{ $lead->phone }}</dd>
                <dt>E-mail</dt><dd>{{ $lead->email ?: '—' }}</dd>
                <dt>Langue</dt><dd>{{ $lead->is_english ? 'Anglais' : 'Français' }}</dd>
            </dl>
            @if ($lead->message)<hr class="divider"><div class="msg">{{ $lead->message }}</div>@endif
        </div>

        @if ($sim = array_filter((array) $lead->simulation, fn ($v) => is_scalar($v) && $v !== ''))
        <div class="card" style="margin-bottom:1rem">
            <div class="card-title">Simulation faite sur le site</div>
            <dl class="facts">
                @foreach (['type' => ['Type', ''], 'floors' => ['Étages', ''], 'rooms' => ['Pièces', ''], 'visitors' => ['Visiteurs par jour', ''], 'changes' => ['Changements par an', ''], 'pct' => ['Demandent leur chemin', ' %'], 'minutes' => ['Temps par renseignement', ' min'], 'hourly' => ['Coût horaire de l\'accueil', ' FCFA'], 'plan' => ['Formule proposée', '']] as $key => [$label, $unit])
                    @isset($sim[$key])<dt>{{ $label }}</dt><dd>{{ $sim[$key] }}{{ $unit }}</dd>@endisset
                @endforeach
            </dl>
        </div>
        @endif

        <div class="card">
            <div class="card-title">Historique</div>
            @forelse ($lead->notes as $note)
            <div class="note">
                <div class="card-meta" style="margin-bottom:4px">{{ $note->created_at->copy()->setTimezone(config('qrmap.timezone'))->locale('fr')->translatedFormat('j M Y, H:i') }} · {{ $note->user?->name ?? 'Compte supprimé' }}
                    @if ($note->status) · @include('admin.leads._status', ['status' => $note->status])@endif</div>
                @if ($note->body)<div class="msg">{{ $note->body }}</div>@endif
            </div>
            @empty
            <p style="color:var(--muted);font-size:14px">Aucun échange noté.</p>
            @endforelse
        </div>
    </div>

    <div>
        <form class="card" method="POST" action="{{ route('admin.leads.update', $lead) }}" style="margin-bottom:1rem">
            @csrf @method('PUT')
            <div class="card-title">Suivi</div>
            <div class="form-group">
                <label for="body">Noter un échange</label>
                <textarea id="body" name="body" rows="4" maxlength="5000" placeholder="Ex. : rappelé, veut une démo mardi">{{ old('body') }}</textarea>
                @error('body')<div style="color:var(--danger);font-size:13px">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="status">État</label>
                <select id="status" name="status">
                    @foreach (\App\Models\ContactRequest::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $lead->status) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="follow_up_on">Relancer le</label>
                <input type="date" id="follow_up_on" name="follow_up_on" value="{{ old('follow_up_on', $lead->follow_up_on?->format('Y-m-d')) }}">
                @error('follow_up_on')<div style="color:var(--danger);font-size:13px">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>

        <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" onsubmit="return confirm('Supprimer définitivement cette demande et son historique ?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Supprimer la demande</button>
        </form>
    </div>
</div>
@include('partials.submit-once')
@endsection
