@extends('layouts.app')
@section('title', isset($site) ? __('Éditer').' '.$site->name : __('Nouveau site — QRMap'))
@section('content')
<div class="breadcrumb">
    <a href="{{ route('plan-editor.index') }}">{{ __('Sites') }}</a>
    <span class="sep">/</span>
    <span>{{ isset($site) ? __('Éditer') : __('Nouveau') }}</span>
</div>

<div class="page-header">
    <h1 class="page-title">{{ isset($site) ? __('Éditer le site') : __('Nouveau <span>site</span>') }}</h1>
</div>

<div class="card" style="max-width: 640px;">
    <form method="POST" action="{{ isset($site) ? route('sites.update', $site) : route('sites.store') }}">
        @csrf
        @if(isset($site)) @method('PUT') @endif

        <div class="form-group">
            <label>{{ __('Nom du site *') }}</label>
            <input type="text" name="name" value="{{ old('name', $site->name ?? '') }}" placeholder="{{ __('Ex: Campus principal, Siège social...') }}" required>
            @error('name')<span style="color: var(--danger); font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>{{ __('Adresse') }}</label>
            <input type="text" name="address" value="{{ old('address', $site->address ?? '') }}" placeholder="{{ __('Rue, ville, pays') }}">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>{{ __('Latitude') }}</label>
                <input type="number" name="latitude" step="0.0000001" value="{{ old('latitude', $site->latitude ?? '') }}" placeholder="{{ __('Ex: 3.8667') }}">
            </div>
            <div class="form-group">
                <label>{{ __('Longitude') }}</label>
                <input type="number" name="longitude" step="0.0000001" value="{{ old('longitude', $site->longitude ?? '') }}" placeholder="{{ __('Ex: 11.5167') }}">
            </div>
        </div>

        <div class="form-group">
            <label>{{ __('Description') }}</label>
            <textarea name="description" placeholder="{{ __('Description du site, informations utiles...') }}">{{ old('description', $site->description ?? '') }}</textarea>
        </div>

        <hr class="divider">
        <div class="btn-actions">
            <button type="submit" class="btn btn-primary">{{ isset($site) ? __('Enregistrer') : __('Créer le site') }}</button>
            <a href="{{ isset($site) ? route('sites.show', $site) :  }}" class="btn btn-outline">{{ __('Annuler') }}</a>
        </div>
    </form>
</div>
@endsection