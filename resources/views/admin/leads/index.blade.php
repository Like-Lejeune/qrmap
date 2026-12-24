{{-- resources/views/admin/leads/index.blade.php — demandes reçues --}}
@extends('layouts.app')
@section('title', 'Demandes reçues — QRMap')

@push('styles')
<style>
    .tabs{display:flex;gap:8px;overflow-x:auto;margin-bottom:1rem;padding-bottom:4px}
    .tab{flex:none;padding:7px 14px;border:1px solid var(--border);border-radius:20px;color:var(--muted);font-size:13px;text-decoration:none}
    .tab.on{border-color:var(--accent);color:var(--text)}
    .lead{display:block;background:var(--bg2);border:1px solid var(--border);border-radius:var(--radius);padding:1rem 1.2rem;margin-bottom:10px;color:var(--text);text-decoration:none}
    .lead:hover,.lead:focus-visible{border-color:var(--accent)}
    .lead-top{display:flex;justify-content:space-between;gap:12px;align-items:flex-start}
    .lead-name{font-weight:600;overflow-wrap:anywhere}
    .lead-meta{color:var(--muted);font-size:13px;overflow-wrap:anywhere}
    .lead-msg{font-size:14px;margin-top:6px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;overflow-wrap:anywhere}
    .due{color:var(--warning);font-weight:600}
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Demandes <span>reçues</span></h1>
        <p class="page-sub">Les messages envoyés depuis la page contact du site.</p>
    </div>
    <a href="{{ route('admin.leads.export', request()->only('etat', 'q')) }}" class="btn btn-outline">↓ Excel (CSV)</a>
</div>

<div class="tabs">
    <a class="tab {{ $state ? '' : 'on' }}" href="{{ route('admin.leads.index') }}">Toutes ({{ $counts->sum() }})</a>
    <a class="tab {{ $state === 'relancer' ? 'on' : '' }}" href="{{ route('admin.leads.index', ['etat' => 'relancer']) }}">À relancer ({{ $due }})</a>
    @foreach (['new' => 'Nouvelles', 'contacted' => 'Contactées', 'won' => 'Gagnées', 'lost' => 'Perdues'] as $key => $label)
    <a class="tab {{ $state === $key ? 'on' : '' }}" href="{{ route('admin.leads.index', ['etat' => $key]) }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
    @endforeach
</div>

<form method="GET" style="margin-bottom:1rem;max-width:420px">
    @if ($state)<input type="hidden" name="etat" value="{{ $state }}">@endif
    <input type="search" name="q" value="{{ is_string(request('q')) ? request('q') : '' }}" placeholder="Nom, organisation, téléphone…" aria-label="Rechercher une demande">
</form>

@forelse ($leads as $lead)
<a class="lead" href="{{ route('admin.leads.show', $lead) }}">
    <div class="lead-top">
        <div>
            <div class="lead-name">{{ $lead->name }}@if ($lead->organization) · {{ $lead->organization }}@endif</div>
            <div class="lead-meta">{{ $lead->subject_label }}@if ($lead->building_type) · {{ $lead->building_type }}@endif · {{ $lead->received_at->translatedFormat('j M Y, H:i') }}</div>
        </div>
        @include('admin.leads._status', ['status' => $lead->status])
    </div>
    @if ($lead->message)<div class="lead-msg">{{ $lead->message }}</div>@endif
    @if ($lead->follow_up_on)<div class="lead-meta {{ $lead->is_due ? 'due' : '' }}" style="margin-top:6px">Relancer le {{ $lead->follow_up_on->locale('fr')->translatedFormat('j F Y') }}</div>@endif
</a>
@empty
<div class="card" style="text-align:center;padding:3rem;color:var(--muted)">
    {{ $counts->sum() ? 'Aucune demande ne correspond.' : 'Aucune demande pour le moment. Elles apparaîtront ici dès qu\'un visiteur remplira la page contact.' }}
</div>
@endforelse

@if ($leads->hasPages())
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:1rem">
    @if ($leads->onFirstPage())<span></span>@else<a class="btn btn-outline btn-sm" href="{{ $leads->previousPageUrl() }}">← Précédentes</a>@endif
    <span style="color:var(--muted);font-size:13px">Page {{ $leads->currentPage() }} sur {{ $leads->lastPage() }}</span>
    @if ($leads->hasMorePages())<a class="btn btn-outline btn-sm" href="{{ $leads->nextPageUrl() }}">Suivantes →</a>@else<span></span>@endif
</div>
@endif
@endsection
