{{-- resources/views/admin/blog/form.blade.php — création / modification d'un article --}}
@extends('layouts.app')
@section('title', ($post->exists ? 'Modifier' : 'Nouvel article') . ' — Blog QRMap')

@push('styles')
<style>
  .bl-grid{display:flex;flex-wrap:wrap;gap:1.5rem;align-items:flex-start}
  .bl-main{flex:999 1 560px;min-width:0;display:flex;flex-direction:column;gap:1rem}
  .bl-side{flex:1 1 300px;min-width:0;display:flex;flex-direction:column;gap:1rem}
  .bl-label{display:block;font-size:13px;font-weight:600;color:var(--muted);margin-bottom:6px}
  .bl-title{font-family:var(--font-head);font-size:1.6rem !important;font-weight:700;padding:12px 14px !important}
  .bl-tabs{display:flex;gap:4px;margin-bottom:-1px}
  .bl-tab{background:transparent;border:1px solid transparent;border-bottom:0;border-radius:8px 8px 0 0;padding:8px 14px;color:var(--muted);font:inherit;font-size:13px;cursor:pointer}
  .bl-tab[aria-selected="true"]{background:var(--bg2);border-color:var(--border);color:var(--text)}
  .bl-editor{background:var(--bg2);border:1px solid var(--border);border-radius:0 var(--radius) var(--radius) var(--radius);overflow:hidden}
  .bl-tools{display:flex;flex-wrap:wrap;gap:4px;padding:8px;border-bottom:1px solid var(--border);background:var(--bg3)}
  .bl-tools button{background:transparent;border:1px solid var(--border);border-radius:6px;color:var(--text);font:inherit;font-size:13px;min-width:36px;height:34px;padding:0 10px;cursor:pointer}
  .bl-tools button:hover{border-color:var(--accent);color:var(--accent)}
  .bl-body{border:0 !important;border-radius:0 !important;min-height:480px;font-family:ui-monospace,Menlo,Consolas,monospace !important;font-size:14px !important;line-height:1.7 !important;resize:vertical}
  .bl-preview{min-height:480px;padding:24px 28px;background:#f4f6f3;color:#3a4250;font-size:16px;line-height:1.7}
  .bl-preview h2{font-size:24px;color:#10141b;margin:28px 0 0}.bl-preview h3{font-size:19px;color:#10141b;margin:22px 0 0}
  .bl-preview p{margin:12px 0 0}.bl-preview a{color:#0f7a3a}.bl-preview img{max-width:100%;border-radius:12px}
  .bl-preview strong{color:#10141b}.bl-preview ul,.bl-preview ol{padding-left:22px}
  .bl-cover{aspect-ratio:16/9;border-radius:10px;background:var(--bg3) center/cover no-repeat;border:1px dashed var(--border);display:grid;place-items:center;color:var(--muted);font-size:13px;cursor:pointer}
  .bl-hint{font-size:12px;color:var(--muted);margin-top:6px}
  .bl-error{color:#ff6b6b;font-size:13px;margin-top:6px}
</style>
@endpush

@section('content')
<div class="breadcrumb" style="margin-bottom:1rem">
    <a href="{{ route('admin.blog.index') }}">Blog</a> <span class="sep">/</span> <span>{{ $post->exists ? $post->title : 'Nouvel article' }}</span>
</div>


@if ($errors->any())
    <div class="alert" style="margin-bottom:1rem;border-color:rgba(255,107,107,.3);color:#ff6b6b">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}" id="postForm">
    @csrf
    @if ($post->exists) @method('PUT') @endif

    <div class="bl-grid">
        <div class="bl-main">
            <div>
                <label class="bl-label" for="title">Titre</label>
                <input id="title" name="title" class="bl-title" required value="{{ old('title', $post->title) }}" placeholder="Titre de l'article">
            </div>
            <div>
                <label class="bl-label" for="excerpt">Résumé <span style="font-weight:400">(affiché sur la liste des articles)</span></label>
                <textarea id="excerpt" name="excerpt" rows="2" maxlength="400" placeholder="Une ou deux phrases qui donnent envie de lire.">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>

            <div>
                <div class="bl-tabs" role="tablist">
                    <button type="button" class="bl-tab" role="tab" aria-selected="true" data-tab="write">Écrire</button>
                    <button type="button" class="bl-tab" role="tab" aria-selected="false" data-tab="preview">Aperçu</button>
                </div>
                <div class="bl-editor">
                    <div class="bl-tools" id="tools">
                        <button type="button" data-md="## " title="Intertitre">Titre</button>
                        <button type="button" data-wrap="**" title="Gras"><b>G</b></button>
                        <button type="button" data-wrap="*" title="Italique"><i>I</i></button>
                        <button type="button" data-md="- " title="Liste à puces">• Liste</button>
                        <button type="button" data-md="1. " title="Liste numérotée">1. Liste</button>
                        <button type="button" data-md="> " title="Citation">❝</button>
                        <button type="button" data-link title="Lien">Lien</button>
                        <button type="button" data-image title="Insérer une image">Image</button>
                    </div>
                    <textarea id="body" name="body" class="bl-body" aria-label="Texte de l'article" placeholder="Écrivez ici. Une ligne vide sépare deux paragraphes.">{{ old('body', $post->body) }}</textarea>
                    <div id="preview" class="bl-preview" hidden></div>
                </div>
                <p class="bl-hint">Mise en forme simple : <code>## Intertitre</code>, <code>**gras**</code>, <code>*italique*</code>, <code>- liste</code>, <code>[texte](https://lien)</code>. Les boutons ci-dessus l'insèrent pour vous.</p>
            </div>
        </div>

        <aside class="bl-side">
            <div class="card">
                <p class="bl-label" style="margin-bottom:10px">Publication</p>
                <p style="margin:0 0 12px;font-size:14px">État : <strong>{{ $post->exists ? $post->state : 'Nouveau' }}</strong>
                    @if ($post->exists) · <a href="{{ $post->url }}" target="_blank" style="color:var(--accent)">{{ $post->is_live ? 'Voir' : 'Aperçu' }} ↗</a> @endif</p>
                <label class="bl-label" for="published_at">Date de publication</label>
                <input type="datetime-local" id="published_at" name="published_at"
                       value="{{ old('published_at', optional($post->published_at)->copy()?->setTimezone(config('qrmap.timezone'))->format('Y-m-d\TH:i')) }}">
                <p class="bl-hint">Vide : publication immédiate. Une date future programme l'article, il apparaîtra tout seul.</p>
                <div style="display:flex;flex-direction:column;gap:8px;margin-top:14px">
                    <button type="submit" name="action" value="publish" class="btn btn-primary" style="justify-content:center">{{ $post->is_live ? 'Mettre à jour' : 'Publier' }}</button>
                    <button type="submit" name="action" value="draft" class="btn btn-outline" style="justify-content:center">{{ $post->is_live ? 'Repasser en brouillon' : 'Enregistrer le brouillon' }}</button>
                </div>
            </div>

            <div class="card">
                <p class="bl-label" style="margin-bottom:10px">Image de couverture</p>
                <input type="hidden" name="cover" id="cover" value="{{ old('cover', $post->cover) }}">
                <div class="bl-cover" id="coverBox" role="button" tabindex="0" aria-label="Choisir une image de couverture">Cliquer pour choisir une image</div>
                <div style="display:flex;justify-content:space-between;margin-top:8px">
                    <span class="bl-hint" style="margin:0">JPG, PNG ou WebP, 4 Mo max.</span>
                    <button type="button" id="coverRemove" class="btn btn-outline btn-sm" hidden>Retirer</button>
                </div>
                <input type="file" id="coverFile" accept="image/*" hidden>
            </div>

            <div class="card">
                <p class="bl-label" style="margin-bottom:10px">Référencement</p>
                <label class="bl-label" for="locale">Langue de l'article</label>
                <select id="locale" name="locale" style="margin-bottom:12px">
                    <option value="fr" @selected(old('locale', $post->locale ?? 'fr') === 'fr')>Français — blog /blog</option>
                    <option value="en" @selected(old('locale', $post->locale ?? 'fr') === 'en')>Anglais — blog /en/blog</option>
                </select>
                <label class="bl-label" for="translation">Le même article dans l'autre langue</label>
                <select id="translation" name="translation" style="margin-bottom:12px">
                    <option value="">Aucun</option>
                    @foreach ($candidates as $c)
                        <option value="{{ $c->public_id }}" data-locale="{{ $c->locale }}" @selected($post->translation_key && $c->translation_key === $post->translation_key)>{{ strtoupper($c->locale) }} — {{ $c->title }}</option>
                    @endforeach
                </select>
                <label class="bl-label" for="slug">Adresse de la page</label>
                <div style="display:flex;align-items:center;gap:6px"><span id="slugPrefix" style="color:var(--muted);font-size:13px;white-space:nowrap">{{ ($post->locale ?? 'fr') === 'en' ? '/en/blog/' : '/blog/' }}</span>
                    <input id="slug" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="générée depuis le titre" pattern="[a-z0-9-]*"></div>
                <label class="bl-label" for="meta_description" style="margin-top:12px">Description pour Google et les partages</label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="300" placeholder="Vide : le résumé est utilisé.">{{ old('meta_description', $post->meta_description) }}</textarea>
                <label class="bl-label" for="author" style="margin-top:12px">Auteur</label>
                <input id="author" name="author" value="{{ old('author', $post->author) }}">
            </div>
        </aside>
    </div>
</form>

@if ($post->exists)
<form method="POST" action="{{ route('admin.blog.destroy', $post) }}" style="margin-top:2rem" onsubmit="return confirm('Supprimer définitivement cet article ?')">
    @csrf @method('DELETE')
    <button type="submit" class="btn btn-outline btn-sm" style="color:#ff6b6b;border-color:rgba(255,107,107,.3)">Supprimer l'article</button>
</form>
@endif
<input type="file" id="inlineFile" accept="image/*" hidden>
@endsection

@push('scripts')
<script>
(function () {
    const token = document.querySelector('input[name=_token]').value;
    const body = document.getElementById('body');
    const preview = document.getElementById('preview');
    const urls = { preview: @json(route('admin.blog.preview')), upload: @json(route('admin.blog.upload')) };

    // ── Onglets Écrire / Aperçu
    document.querySelectorAll('.bl-tab').forEach(tab => tab.addEventListener('click', async () => {
        document.querySelectorAll('.bl-tab').forEach(t => t.setAttribute('aria-selected', t === tab ? 'true' : 'false'));
        const show = tab.dataset.tab === 'preview';
        body.hidden = show; document.getElementById('tools').hidden = show; preview.hidden = !show;
        if (show) {
            preview.innerHTML = '<p style="color:#888">Chargement…</p>';
            const r = await fetch(urls.preview, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify({ body: body.value }) });
            preview.innerHTML = r.ok ? (await r.json()).html || '<p style="color:#888">Rien à afficher.</p>' : '<p>Aperçu indisponible.</p>';
        }
    }));

    // ── Barre d'outils
    function insert(before, after = '', placeholder = '') {
        const s = body.selectionStart, e = body.selectionEnd, sel = body.value.slice(s, e) || placeholder;
        body.setRangeText(before + sel + after, s, e, 'end');
        if (!body.value.slice(s, e) && placeholder) { body.selectionStart = s + before.length; body.selectionEnd = s + before.length + placeholder.length; }
        body.focus();
    }
    function linePrefix(prefix) {
        const s = body.selectionStart, start = body.value.lastIndexOf('\n', s - 1) + 1;
        body.setRangeText(prefix, start, start, 'end'); body.focus();
    }
    document.querySelectorAll('#tools [data-wrap]').forEach(b => b.addEventListener('click', () => insert(b.dataset.wrap, b.dataset.wrap, 'texte')));
    document.querySelectorAll('#tools [data-md]').forEach(b => b.addEventListener('click', () => linePrefix(b.dataset.md)));
    document.querySelector('#tools [data-link]').addEventListener('click', () => {
        const url = prompt('Adresse du lien (https://…)'); if (url) insert('[', '](' + url + ')', 'texte du lien');
    });

    // ── Envoi d'images
    async function upload(file) {
        const fd = new FormData(); fd.append('image', file);
        const r = await fetch(urls.upload, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, body: fd });
        const j = await r.json().catch(() => ({}));
        if (!r.ok) { alert((j.errors && j.errors.image && j.errors.image[0]) || j.message || 'Envoi impossible.'); return null; }
        return j.url;
    }
    const inlineFile = document.getElementById('inlineFile');
    document.querySelector('#tools [data-image]').addEventListener('click', () => inlineFile.click());
    inlineFile.addEventListener('change', async () => {
        const f = inlineFile.files[0]; inlineFile.value = ''; if (!f) return;
        const url = await upload(f); if (!url) return;
        // L'image va sur sa propre ligne, après le paragraphe en cours
        let end = body.value.indexOf('\n', body.selectionEnd); if (end < 0) end = body.value.length;
        body.selectionStart = body.selectionEnd = end;
        insert('\n\n![', '](' + url + ')\n', 'description de l\'image');
    });

    // ── Couverture
    const cover = document.getElementById('cover'), box = document.getElementById('coverBox'), rm = document.getElementById('coverRemove'), coverFile = document.getElementById('coverFile');
    function showCover() {
        box.style.backgroundImage = cover.value ? 'url("' + cover.value + '")' : '';
        box.textContent = cover.value ? '' : 'Cliquer pour choisir une image';
        rm.hidden = !cover.value;
    }
    box.addEventListener('click', () => coverFile.click());
    box.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); coverFile.click(); } });
    coverFile.addEventListener('change', async () => {
        const f = coverFile.files[0]; coverFile.value = ''; if (!f) return;
        box.textContent = 'Envoi…';
        const url = await upload(f); if (url) cover.value = url; showCover();
    });
    rm.addEventListener('click', () => { cover.value = ''; showCover(); });
    showCover();

    // ── Prévenir la perte de modifications
    let dirty = false;
    document.getElementById('postForm').addEventListener('input', () => dirty = true);
    document.getElementById('postForm').addEventListener('submit', () => dirty = false);
    window.addEventListener('beforeunload', e => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
})();
// Préfixe d'adresse selon la langue choisie
(function(){const l=document.getElementById('locale'),p=document.getElementById('slugPrefix');
 if(l&&p)l.addEventListener('change',()=>{p.textContent=l.value==='en'?'/en/blog/':'/blog/';});
 const t=document.getElementById('translation'),f=()=>[...t.options].forEach(o=>{const no=!!o.dataset.locale&&o.dataset.locale===l.value;o.hidden=no;o.disabled=no;if(no&&o.selected)t.value='';});
 if(l&&t){l.addEventListener('change',f);f();}})();
</script>
@endpush
