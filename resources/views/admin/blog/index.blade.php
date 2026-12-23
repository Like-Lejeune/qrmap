{{-- resources/views/admin/blog/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Blog — QRMap')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Blog <span>QRMap</span></h1>
        <p class="page-sub">Rédigez, programmez et publiez les articles du site.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a href="{{ route('blog') }}" target="_blank" class="btn btn-outline">Voir le blog ↗</a>
        <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">+ Nouvel article</a>
    </div>
</div>


<form method="GET" style="margin-bottom:1rem;max-width:360px">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher un titre…" aria-label="Rechercher un article">
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Article</th>
                <th>État</th>
                <th>Date de publication</th>
                <th>Modifié</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
            <tr>
                <td>
                    <a href="{{ route('admin.blog.edit', $post) }}" style="color:var(--text);font-weight:600;text-decoration:none">{{ $post->title }}</a>
                    <div style="color:var(--muted);font-size:12px">{{ $post->locale === 'en' ? 'EN · /en/blog/' : 'FR · /blog/' }}{{ $post->slug }}</div>
                </td>
                <td>
                    @php($cls = ['Publié' => 'badge-green', 'Programmé' => 'badge-blue'][$post->state] ?? '')
                    <span class="badge {{ $cls }}" @if(!$cls) style="background:var(--bg3);color:var(--muted);border:1px solid var(--border)" @endif>{{ $post->state }}</span>
                </td>
                <td style="color:var(--muted);font-size:13px">
                    {{ $post->published_at ? $post->published_at->copy()->setTimezone(config('qrmap.timezone'))->locale('fr')->translatedFormat('j M Y, H:i') : '—' }}
                </td>
                <td style="color:var(--muted);font-size:13px">{{ $post->updated_at->locale('fr')->diffForHumans() }}</td>
                <td>
                    <div class="btn-actions">
                        <a href="{{ route('admin.blog.edit', $post) }}" class="btn btn-primary btn-sm">Modifier</a>
                        <a href="{{ $post->url }}" target="_blank" class="btn btn-outline btn-sm">{{ $post->is_live ? 'Voir' : 'Aperçu' }}</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;padding:3rem;color:var(--muted)">
                    Aucun article. <a href="{{ route('admin.blog.create') }}" style="color:var(--accent)">Écrire le premier</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $posts->links() }}
@endsection
