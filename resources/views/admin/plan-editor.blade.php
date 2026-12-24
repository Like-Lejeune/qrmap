<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('partials.favicon')
<title>{{ __('QRMap — Éditeur de plan') }}</title>
<script>
    window.__INITIAL__ = @json($initial ?? null);
    window.__SITE_ID__ = @json($siteId ?? null);
    window.__URLS__ = {
        store:  "{{ url('/plan-editor') }}",
        update: "{{ url('/plan-editor') }}",
        vision: "{{ url('/plan-editor/vision') }}",
        translate: "{{ url('/plan-editor/translate') }}",
    };
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    :root{
        --bg:#0d0f14;--bg2:#13161e;--bg3:#1a1e28;--bg4:#222735;
        --border:rgba(255,255,255,.08);--border2:rgba(255,255,255,.14);
        --accent:#4fffb0;--accent2:#4f9fff;--warn:#ffb84f;--danger:#ff6f6f;
        --text:#f0f2f5;--muted:#8892a4;
        --soft:rgba(79,255,176,.10);--soft2:rgba(79,255,176,.22);
        --head:'Syne',sans-serif;--body:'DM Sans',sans-serif;--mono:'DM Mono',monospace;
        --grid:rgba(255,255,255,.05);
        --room:rgba(79,159,255,.10);--room-stroke:rgba(79,159,255,.45);
        --open:rgba(79,255,176,.08);--open-stroke:rgba(79,255,176,.40);
        --conn:rgba(255,184,79,.14);--conn-stroke:rgba(255,184,79,.6);
        color-scheme:dark;
    }
    html[data-theme="light"]{
        --bg:#eef1f6;--bg2:#fff;--bg3:#f4f6fa;--bg4:#e7ebf2;
        --border:rgba(15,23,42,.10);--border2:rgba(15,23,42,.18);
        --accent:#16a34a;--accent2:#2563eb;--warn:#d97706;--danger:#dc2626;
        --text:#0f172a;--muted:#64748b;
        --soft:rgba(22,163,74,.08);--soft2:rgba(22,163,74,.18);
        --grid:rgba(15,23,42,.06);
        --room:rgba(37,99,235,.08);--room-stroke:rgba(37,99,235,.4);
        --open:rgba(22,163,74,.07);--open-stroke:rgba(22,163,74,.4);
        --conn:rgba(217,119,6,.10);--conn-stroke:rgba(217,119,6,.55);
        color-scheme:light;
    }
    .moon{display:block}.sun{display:none}
    html[data-theme="light"] .moon{display:none}
    html[data-theme="light"] .sun{display:block}
    #themeBtn svg{width:16px;height:16px}
    body{background:var(--bg);color:var(--text);font-family:var(--body);height:100vh;overflow:hidden;font-size:14px}

    .app{display:grid;grid-template-columns:300px 1fr 320px;grid-template-rows:56px 1fr;height:100vh}
    .topbar{grid-column:1/-1;display:flex;align-items:center;justify-content:space-between;padding:0 18px;background:var(--bg2);border-bottom:1px solid var(--border)}
    .brand{font-family:var(--head);font-weight:800;font-size:16px;color:var(--accent);display:flex;align-items:center;gap:9px}
    .brand::before{content:'';width:9px;height:9px;background:var(--accent);border-radius:2px;transform:rotate(45deg)}
    .brand small{font-family:var(--body);font-weight:500;color:var(--muted);font-size:12px}
    .top-actions{display:flex;gap:8px;align-items:center}

    .panel{background:var(--bg2);overflow-y:auto;padding:16px}
    .panel.left{border-right:1px solid var(--border)}
    .panel.right{border-left:1px solid var(--border)}
    .stage{background:var(--bg);position:relative;overflow:hidden;display:flex;flex-direction:column}

    .sec-title{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin:18px 0 9px}
    .sec-title:first-child{margin-top:0}

    label.f{display:block;font-size:11px;color:var(--muted);margin:9px 0 4px;font-weight:500}
    input.f,select.f,textarea.f{width:100%;background:var(--bg3);border:1px solid var(--border);border-radius:7px;color:var(--text);padding:8px 10px;font-family:var(--body);font-size:13px;outline:none;transition:border-color .15s}
    input.f:focus,select.f:focus,textarea.f:focus{border-color:var(--accent)}
    textarea.f{resize:vertical;min-height:48px}
    .row2{display:grid;grid-template-columns:1fr 1fr;gap:8px}
    .row3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:6px}

    button{font-family:var(--body);cursor:pointer;border:none;border-radius:7px;font-size:13px;font-weight:600;transition:all .15s}
    .btn{padding:8px 12px;background:var(--bg3);color:var(--text);border:1px solid var(--border)}
    .btn:hover{border-color:var(--border2)}
    .btn.accent{background:var(--accent);color:var(--bg);border-color:var(--accent)}
    .btn.accent:hover{filter:brightness(1.08)}
    .btn.ghost{background:transparent}
    .btn.danger{color:var(--danger);border-color:transparent;background:transparent}
    .btn.danger:hover{background:rgba(255,111,111,.1)}
    .btn.sm{padding:5px 9px;font-size:12px}
    .btn.icon{width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;padding:0}
    .btn svg{width:15px;height:15px;display:block}

    .tools{display:flex;flex-direction:column;gap:6px}
    .tool{display:flex;align-items:center;gap:10px;padding:9px 11px;border-radius:8px;background:var(--bg3);border:1px solid var(--border);text-align:left;width:100%;color:var(--text)}
    .tool:hover{border-color:var(--border2)}
    .tool.active{background:var(--soft);border-color:var(--accent);color:var(--accent)}
    .tool svg{width:16px;height:16px;flex-shrink:0}
    .tool .k{margin-left:auto;font-family:var(--mono);font-size:11px;color:var(--muted);background:var(--bg);padding:1px 6px;border-radius:4px}

    .zorder{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-top:8px}

    .floor-list{display:flex;flex-direction:column;gap:5px}
    .floor-row{display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:8px;background:var(--bg3);border:1px solid var(--border);cursor:pointer}
    .floor-row.active{background:var(--soft);border-color:var(--accent)}
    .floor-row .lvl{font-family:var(--mono);font-size:11px;color:var(--muted);background:var(--bg);width:26px;height:22px;display:flex;align-items:center;justify-content:center;border-radius:5px;flex-shrink:0}
    .floor-row.active .lvl{color:var(--accent)}
    .floor-row .nm{flex:1;font-size:13px;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .floor-row .del{opacity:0;color:var(--danger);font-size:16px;line-height:1}
    .floor-row:hover .del{opacity:1}

    .stage-bar{height:46px;display:flex;align-items:center;gap:14px;padding:0 16px;border-bottom:1px solid var(--border);background:var(--bg2);flex-shrink:0}
    .stage-bar .hint{font-size:12px;color:var(--muted)}
    .stage-bar .spacer{flex:1}
    .chk{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--muted);cursor:pointer;user-select:none}
    .chk input{accent-color:var(--accent)}

    .canvas-wrap{flex:1;min-height:0;position:relative;overflow:hidden}
    svg.editor{position:absolute;inset:0;width:100%;height:100%;background:var(--bg);touch-action:none;user-select:none;-webkit-user-select:none}
    svg.editor *{vector-effect:non-scaling-stroke}
    svg.editor.panning,svg.editor.panning *{cursor:grabbing!important}
    svg.editor.t-hand,svg.editor.t-hand *{cursor:grab}
    svg.editor.t-room,svg.editor.t-poly,svg.editor.t-qr,svg.editor.t-door,svg.editor.t-calib{cursor:crosshair}
    svg.editor.t-calib *,svg.editor.t-poly *,svg.editor.t-room *{cursor:crosshair}
    svg.editor.t-bgmove,svg.editor.t-bgmove *{cursor:move}
    svg.editor.t-outline,svg.editor.t-outlinedraw{cursor:grab}
    svg.editor.t-outlinedraw,svg.editor.t-outlinedraw *{cursor:crosshair}
    svg.editor.t-outline .rrect,svg.editor.t-outline .qr-m,svg.editor.t-outlinedraw .rrect,svg.editor.t-outlinedraw .qr-m{opacity:.45;pointer-events:none}
    .slab{fill:var(--bg2);stroke:none}
    .wall{fill:none;stroke:var(--muted);stroke-width:3;stroke-linejoin:round;pointer-events:none}
    .t-outline .wall{stroke:var(--accent)}
    .frame.faint{fill:none;stroke-dasharray:3 5;stroke-width:1}
    .oh{cursor:move}
    .oh.v{fill:var(--accent);stroke:var(--bg2);stroke-width:1.5}
    .oh.e{fill:var(--bg2);stroke:var(--accent);stroke-width:2}
    .oh.on{fill:var(--warn);stroke:var(--bg2)}
    .olen{font-family:var(--mono);fill:var(--text);text-anchor:middle;dominant-baseline:middle;pointer-events:none;paint-order:stroke;stroke:var(--bg);stroke-width:4px}
    .shapes{display:grid;grid-template-columns:repeat(5,1fr);gap:6px}
    .shapes .btn{padding:8px 0;display:flex;align-items:center;justify-content:center}
    .shapes svg{width:22px;height:22px}
    .stack{display:flex;flex-direction:column;gap:6px;margin-top:8px}
    .frame{fill:var(--bg2);stroke:var(--border2);stroke-width:1.5}
    .dims{font-family:var(--mono);fill:var(--accent);text-anchor:middle;pointer-events:none;paint-order:stroke;stroke:var(--bg2);stroke-width:4px;stroke-linejoin:round}
    .zoombar{position:absolute;right:14px;bottom:14px;display:flex;gap:6px;z-index:3}
    .zoombar .btn{min-width:36px;height:36px;padding:0 10px;display:inline-flex;align-items:center;justify-content:center;background:var(--bg2);box-shadow:0 6px 18px -8px rgba(0,0,0,.6)}
    .zoombar .btn:disabled{opacity:.4;cursor:default}
    .scalebar{position:absolute;left:14px;bottom:14px;z-index:3;pointer-events:none;font-family:var(--mono);font-size:11px;color:var(--text);background:var(--bg2);border:1px solid var(--border);border-radius:7px;padding:6px 9px}
    .scalebar i{display:block;height:6px;border:1.5px solid currentColor;border-top:none;margin-top:3px}
    .walkcard{position:absolute;left:14px;top:14px;z-index:3;width:min(270px,calc(100% - 28px));max-height:calc(100% - 90px);overflow:auto;background:var(--bg2);border:1px solid var(--border);border-radius:10px;padding:12px 14px;font-size:12.5px;line-height:1.45;box-shadow:0 10px 26px -12px rgba(0,0,0,.6)}
    .walkcard[hidden]{display:none}
    .walkcard b{display:block;font-size:13px;margin-bottom:6px}
    .walkcard .lg{display:flex;align-items:center;gap:8px;margin-top:4px;color:var(--muted)}
    .walkcard .lg i{width:14px;height:14px;border-radius:4px;flex:none}
    .walkcard ul{list-style:none;margin:10px 0 0;padding:10px 0 0;border-top:1px solid var(--border);display:flex;flex-direction:column;gap:4px}
    .walkcard li button{width:100%;text-align:left;background:var(--bg3);border:1px solid var(--border);border-radius:7px;color:var(--text);font:inherit;padding:7px 9px;cursor:pointer}
    .walkcard li button:hover{border-color:var(--accent)}
    .walkcard li small{display:block;color:var(--muted);font-size:11.5px}
    .walkcard li.bad button{border-left:3px solid #ff5a5a}.walkcard li.warn button{border-left:3px solid #f5b63d}
    .walkbad{fill:rgba(255,70,70,.3);stroke:#ff5a5a;stroke-width:2;pointer-events:none}
    #walkBtn.on{border-color:var(--accent);color:var(--accent)}
    .note{font-size:11px;color:var(--muted);line-height:1.5;margin-top:6px}
    .btn.on{border-color:var(--accent);color:var(--accent)}

    .rrect{cursor:move}
    .rrect .body{stroke-width:1.5;fill-opacity:.85}
    .rrect.salle .body{fill:var(--room);stroke:var(--room-stroke)}
    .rrect.open .body{fill:var(--open);stroke:var(--open-stroke)}
    .rrect.pass .body{fill:rgba(120,190,90,.16);stroke:#7fae5a;stroke-dasharray:2 3}
    .rrect.block .body{fill:rgba(230,90,90,.16);stroke:var(--danger);stroke-width:2}
    .rrect.conn .body{fill:var(--conn);stroke:var(--conn-stroke);stroke-dasharray:4 3}
    .rrect.sel .body{stroke-width:2.5;stroke:var(--accent);fill-opacity:.95}
    .rrect .lbl{font-family:var(--head);font-weight:600;fill:var(--text);text-anchor:middle;dominant-baseline:middle;pointer-events:none}
    .rrect .badge{fill:var(--muted);font-family:var(--mono);dominant-baseline:hanging;pointer-events:none}
    .rrect.dest .body{stroke:var(--accent2)}
    .dest-star{fill:var(--accent2);pointer-events:none}
    .handle{fill:var(--accent);stroke:var(--bg2);stroke-width:1.5;cursor:nwse-resize}
    .qr-m rect{fill:var(--text)}
    .qr-m text{fill:var(--bg);font-family:var(--head);font-weight:700;pointer-events:none;text-anchor:middle;dominant-baseline:middle}
    .qr-m{cursor:move}
    .qr-m.sel rect{stroke:var(--accent);stroke-width:2}
    .ghost-rect{fill:var(--soft);stroke:var(--accent);stroke-width:1.5;stroke-dasharray:4 3;pointer-events:none}
    .door-m{fill:var(--accent);stroke:var(--bg2);stroke-width:1.5;pointer-events:none}
    .door-main{fill:none;stroke:var(--accent);stroke-width:2;pointer-events:none}
    .door-row{display:flex;align-items:center;gap:6px;font-size:12px;margin-top:6px}
    .door-row span{flex:1;color:var(--muted)}
    .door-row .btn.on{background:var(--accent);color:var(--bg)}
    .bg-plan{pointer-events:none}
    .vision-drop{border:1.5px dashed var(--border2);border-radius:10px;padding:22px;text-align:center;color:var(--muted);font-size:13px;cursor:pointer;display:block}
    .vision-drop:hover{border-color:var(--accent);color:var(--text)}
    .vision-drop img{max-width:100%;max-height:220px;border-radius:6px;margin-top:10px;display:block;margin-inline:auto}
    .vision-warn{margin-top:10px;font-size:12px;color:var(--warn);line-height:1.6}
    .vision-status{font-size:12px;color:var(--muted);margin-top:10px;min-height:18px}
    .radio-row{display:flex;gap:16px;margin-top:10px;font-size:13px}
    .radio-row label{display:flex;gap:6px;align-items:center;cursor:pointer}

    .item{display:flex;align-items:center;gap:8px;padding:7px 9px;border-radius:7px;background:var(--bg3);border:1px solid var(--border);margin-bottom:5px;font-size:12px;cursor:pointer}
    .item .tag{font-family:var(--mono);font-size:10px;color:var(--muted)}
    .item .x{margin-left:auto;color:var(--danger);cursor:pointer;font-size:15px;line-height:1}
    .empty{color:var(--muted);font-size:12px;padding:8px 0;text-align:center}
    .pill{display:inline-block;font-size:10px;font-weight:600;padding:2px 8px;border-radius:20px;background:var(--soft);color:var(--accent)}

    .overlay{position:fixed;inset:0;background:rgba(0,0,0,.55);display:none;align-items:center;justify-content:center;z-index:50;padding:20px}
    .overlay.show{display:flex}
    .modal{background:var(--bg2);border:1px solid var(--border2);border-radius:14px;width:100%;max-width:760px;max-height:86vh;display:flex;flex-direction:column;overflow:hidden}
    .modal-head{display:flex;align-items:center;justify-content:space-between;padding:16px 18px;border-bottom:1px solid var(--border)}
    .modal-head h3{font-family:var(--head);font-size:16px;font-weight:700}
    .modal-tabs{display:flex;gap:4px;padding:12px 18px 0}
    .mtab{padding:7px 14px;border-radius:7px 7px 0 0;background:transparent;color:var(--muted);font-size:13px;border:1px solid transparent;border-bottom:none}
    .mtab.active{background:var(--bg3);color:var(--accent);border-color:var(--border)}
    .modal-body{padding:14px 18px;overflow:auto;flex:1}
    pre.code{background:var(--bg);border:1px solid var(--border);border-radius:9px;padding:14px;font-family:var(--mono);font-size:12px;line-height:1.55;color:var(--text);white-space:pre;overflow:auto;max-height:52vh}
    .modal-foot{padding:13px 18px;border-top:1px solid var(--border);display:flex;gap:8px;justify-content:flex-end}

    .toast{position:fixed;bottom:20px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--bg4);border:1px solid var(--border2);color:var(--text);padding:10px 16px;border-radius:9px;font-size:13px;opacity:0;pointer-events:none;transition:all .25s;z-index:60}
    .toast.show{opacity:1;transform:translateX(-50%) translateY(0)}

    ::-webkit-scrollbar{width:10px;height:10px}
    ::-webkit-scrollbar-thumb{background:var(--bg4);border-radius:6px;border:2px solid var(--bg2)}
</style>
    @include('partials.js-i18n')
    @include('partials.qrmap-outline')
</head>
<body>
<div class="app">
    <div class="topbar">
        <div class="brand">QRMap <small>{{ __('Éditeur de plan') }}</small></div>
        <div class="top-actions">
            @include('partials.lang-switch', ['style' => 'margin-right:4px'])
            <a class="btn" href="{{ route('plan-editor.index') }}" style="text-decoration:none">{{ __('← Plans') }}</a>
            <button class="btn icon" id="themeBtn" title="{{ __('Thème clair/sombre') }}">
                <svg class="moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                <svg class="sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.2" y1="4.2" x2="5.6" y2="5.6"/><line x1="18.4" y1="18.4" x2="19.8" y2="19.8"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.2" y1="19.8" x2="5.6" y2="18.4"/><line x1="18.4" y1="5.6" x2="19.8" y2="4.2"/></svg>
            </button>
            <button class="btn" id="visionBtn" title="{{ __('Le modèle de Meta lit une photo ou un PDF du plan et propose les pièces') }}">{{ __('✦ Lire un plan (IA)') }}</button>
            <button class="btn" id="translateBtn" title="{{ __('Saisissez les noms en français ou en anglais : l\'IA complète l\'autre langue (étages, pièces, destinations, QR). Relisez, puis enregistrez.') }}">{{ __('✦ Compléter FR ⇄ EN (IA)') }}</button>
            <button class="btn" id="importBtn">{{ __('Importer JSON') }}</button>
            <button class="btn" id="exportBtn">{{ __('Exporter') }}</button>
            <button class="btn accent" id="saveBtn">{{ __('Enregistrer') }}</button>
        </div>
    </div>

    <div class="panel left">
        <div class="sec-title">{{ __('Site') }}</div>
        <input class="f" id="siteName" placeholder="{{ __('Nom du site') }}">
        <input class="f" id="siteAddr" placeholder="{{ __('Adresse') }}" style="margin-top:8px">
        <div class="row2" style="margin-top:8px">
            <input class="f" id="siteLat" placeholder="{{ __('Latitude') }}" type="number" step="any">
            <input class="f" id="siteLng" placeholder="{{ __('Longitude') }}" type="number" step="any">
        </div>
        <textarea class="f" id="siteDesc" placeholder="{{ __('Description') }}" style="margin-top:8px"></textarea>

        <div class="sec-title">{{ __('Bâtiment') }}</div>
        <input class="f" id="bldName" placeholder="{{ __('Nom du bâtiment') }}">
        <div class="sec-title" style="margin-top:12px">{{ __('Dimensions (mètres)') }}</div>
        <div class="row3">
            <div><label class="f">{{ __('Largeur') }}</label><input class="f" id="bldW" type="number" min="1" step="any" value="40"></div>
            <div><label class="f">{{ __('Profond.') }}</label><input class="f" id="bldD" type="number" min="1" step="any" value="25"></div>
            <div><label class="f">{{ __('H. étage') }}</label><input class="f" id="bldH" type="number" step="any" value="3.3"></div>
        </div>
        <label class="chk" style="margin-top:8px"><input type="checkbox" id="stretchChk"> {{ __('Étirer aussi les pièces') }}</label>
        <div class="zorder">
            <button class="btn sm" id="bgBtn" title="{{ __('Afficher une photo ou un PDF du plan sous le dessin') }}">{{ __('Image de fond') }}</button>
            <button class="btn sm" id="calibBtn" title="{{ __('Cliquez deux points dont vous connaissez la distance réelle') }}">{{ __('Régler l\'échelle') }}</button>
        </div>
        <button class="btn sm" id="bgMoveBtn" style="width:100%;margin-top:6px;display:none">{{ __('Déplacer l\'image de fond') }}</button>
        <input type="file" id="bgFile" accept="image/jpeg,image/png,image/webp,application/pdf" style="display:none">

        <div class="sec-title" style="display:flex;align-items:center;justify-content:space-between">
            <span>{{ __('Étages') }}</span>
            <button class="btn sm ghost" id="addFloorBtn">{{ __('+ étage') }}</button>
        </div>
        <div class="floor-list" id="floorList"></div>

        <div class="sec-title">{{ __('Outils') }}</div>
        <div class="tools">
            <button class="tool active" data-tool="select"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3l7 18 2-7 7-2z"/></svg> {{ __('Sélection') }} <span class="k">{{ __('V') }}</span></button>
            <button class="tool" data-tool="outline"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M4 3h7v8h9v10H4z"/></svg> {{ __('Contour du bâtiment') }} <span class="k">{{ __('C') }}</span></button>
            <button class="tool" data-tool="room"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg> {{ __('Dessiner une pièce') }} <span class="k">{{ __('R') }}</span></button>
            <button class="tool" data-tool="poly"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l9 7-3.5 11h-11L3 9z"/></svg> {{ __('Polygone (clics)') }} <span class="k">{{ __('P') }}</span></button>
            <button class="tool" data-tool="qr"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3z"/></svg> {{ __('Poser un QR') }} <span class="k">{{ __('Q') }}</span></button>
            <button class="tool" data-tool="hand"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M2 12h20M12 2l-3 3M12 2l3 3M12 22l-3-3M12 22l3-3M2 12l3-3M2 12l3 3M22 12l-3-3M22 12l-3 3"/></svg> {{ __('Déplacer la carte') }} <span class="k">{{ __('H') }}</span></button>
        </div>
        <button class="btn" id="addLiftBtn" style="width:100%;margin-top:8px">{{ __('+ Ascenseur aligné (tous étages)') }}</button>
    </div>

    <div class="stage">
        <div class="stage-bar">
            <span class="pill" id="floorPill">{{ __('RDC') }}</span>
            <span class="hint" id="stageHint">{{ __('Glissez pour dessiner une pièce, ou sélectionnez un élément pour l\'éditer.') }}</span>
            <span class="spacer"></span>
            <label class="chk" id="bgToggle" style="display:none"><input type="checkbox" id="bgChk" checked> {{ __('Image de fond') }}</label>
            <label class="chk"><input type="checkbox" id="snapChk" checked> {{ __('Aimanter (0,5 m et bords)') }}</label>
        </div>
        <div class="canvas-wrap">
            <svg class="editor" id="svg"></svg>
            <div class="scalebar" id="scaleBar" aria-hidden="true"><span></span><i></i></div>
            <div class="walkcard" id="walkCard" hidden></div>
            <div class="zoombar">
                <button class="btn" id="walkBtn" aria-pressed="false" title="{{ __('Voir où l\'on peut marcher (M)') }}">{{ __('Où peut-on marcher ?') }}</button>
                <button class="btn" id="undoBtn" title="{{ __('Annuler (Ctrl+Z)') }}" aria-label="{{ __('Annuler (Ctrl+Z)') }}">↶</button>
                <button class="btn" id="redoBtn" title="{{ __('Rétablir (Ctrl+Maj+Z)') }}" aria-label="{{ __('Rétablir (Ctrl+Maj+Z)') }}">↷</button>
                <button class="btn" id="zoomOutBtn" title="{{ __('Dézoomer') }}" aria-label="{{ __('Dézoomer') }}">−</button>
                <button class="btn" id="zoomInBtn" title="{{ __('Zoomer') }}" aria-label="{{ __('Zoomer') }}">+</button>
                <button class="btn" id="fitBtn" title="{{ __('Voir tout le plan (0)') }}">{{ __('Tout voir') }}</button>
            </div>
        </div>
    </div>

    <div class="panel right" id="rightPanel">
        <div id="propEmpty" class="empty" style="padding:30px 0">{{ __('Aucune sélection.') }}<br>{{ __('Cliquez sur une pièce ou un QR.') }}</div>

        <div id="propOutline" style="display:none">
            <div class="sec-title">{{ __('Contour de l\'étage') }}</div>
            <div class="shapes" id="shapeBtns">
                <button class="btn" data-shape="rect" title="{{ __('Rectangle') }}" aria-label="{{ __('Rectangle') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18v12H3z"/></svg></button>
                <button class="btn" data-shape="L" title="{{ __('En L') }}" aria-label="{{ __('En L') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 3h7v11h10v7H4z"/></svg></button>
                <button class="btn" data-shape="U" title="{{ __('En U') }}" aria-label="{{ __('En U') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 4h6v10h6V4h6v16H3z"/></svg></button>
                <button class="btn" data-shape="T" title="{{ __('En T') }}" aria-label="{{ __('En T') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 4h18v7h-6v10H9V11H3z"/></svg></button>
                <button class="btn" data-shape="round" title="{{ __('Arrondi') }}" aria-label="{{ __('Arrondi') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="12" rx="9" ry="7"/></svg></button>
            </div>
            <div class="stack">
                <button class="btn sm" id="oDrawBtn">{{ __('Tracer le contour coin par coin') }}</button>
                <div class="zorder" style="margin:0">
                    <button class="btn sm" id="oRotBtn">{{ __('Pivoter') }}</button>
                    <button class="btn sm" id="oMirBtn">{{ __('Retourner') }}</button>
                </div>
                <button class="btn sm" id="oAllBtn">{{ __('Appliquer à tous les étages') }}</button>
            </div>
            <div class="sec-title">{{ __('Élément choisi') }}</div>
            <div class="note" id="oInfo" style="margin:0 0 8px"></div>
            <div class="stack" style="margin-top:0">
                <button class="btn sm" id="oCurveBtn">{{ __('Arrondir ce côté') }}</button>
                <button class="btn sm" id="oDelBtn">{{ __('Supprimer ce coin') }}</button>
            </div>
            <button class="btn danger" id="oClearBtn" style="width:100%;margin-top:16px">{{ __('Revenir au rectangle') }}</button>
        </div>

        <div id="propRoom" style="display:none">
            <div class="sec-title">{{ __('Pièce') }}</div>
            <label class="f">{{ __('Nom') }} <span style="color:var(--muted);font-weight:400">{{ __('(facultatif — français, ou anglais : « Compléter FR ⇄ EN » fera le reste)') }}</span></label>
            <input class="f" id="rName" placeholder="{{ __('(sans nom)') }}">
            <label class="f">{{ __('Nom en anglais') }} <span style="color:var(--muted);font-weight:400">{{ __('(vide = nom français)') }}</span></label>
            <input class="f" id="rNameEn" placeholder="{{ __('(English name)') }}" lang="en">
            <label class="f">{{ __('Type') }}</label>
            <select class="f" id="rType">
                <option value="room">{{ __('Pièce : on n\'y entre que pour y aller') }}</option>
                <option value="circ">{{ __('Circulation (couloir, hall, allée…)') }}</option>
                <option value="pass">{{ __('Traversable (pelouse, parking, cour…)') }}</option>
                <option value="block">{{ __('Interdit (bassin, patio fermé, chantier…)') }}</option>
                <option value="conn">{{ __('Connecteur (ascenseur / escalier)') }}</option>
            </select>
            <div class="note" id="zoneNote"></div>
            <label class="f">{{ __('Forme') }}</label>
            <select class="f" id="rShape">
                <option value="rect">{{ __('Rectangle') }}</option>
                <option value="circle">{{ __('Cercle / ellipse') }}</option>
                <option value="poly">{{ __('Polygone (libre)') }}</option>
            </select>
            <label class="f">{{ __('Identifiant') }}</label>
            <input class="f" id="rId">

            <label class="f">{{ __('Superposition (ordre d\'affichage)') }}</label>
            <div class="zorder">
                <button class="btn sm" id="zBackBtn" title="{{ __('Envoyer derrière') }}">{{ __('⤓ Arrière') }}</button>
                <button class="btn sm" id="zFrontBtn" title="{{ __('Amener devant') }}">{{ __('⤒ Avant') }}</button>
            </div>

            <div class="row2" style="margin-top:8px">
                <div><label class="f">{{ __('X (m)') }}</label><input class="f" id="rX" type="number" step="any" min="0"></div>
                <div><label class="f">{{ __('Y (m)') }}</label><input class="f" id="rY" type="number" step="any" min="0"></div>
            </div>
            <div class="row2">
                <div><label class="f">{{ __('Largeur (m)') }}</label><input class="f" id="rW" type="number" step="any" min="0"></div>
                <div><label class="f">{{ __('Profondeur (m)') }}</label><input class="f" id="rH" type="number" step="any" min="0"></div>
            </div>

            <div class="sec-title">{{ __('Destination') }}</div>
            <label class="chk" style="margin-bottom:8px"><input type="checkbox" id="rIsDest"> {{ __('Faire de cette pièce une destination') }}</label>
            <div id="destFields" style="display:none">
                <label class="f">{{ __('Libellé affiché') }}</label>
                <input class="f" id="dLabel">
                <label class="f">{{ __('Libellé en anglais') }}</label>
                <input class="f" id="dLabelEn" placeholder="{{ __('(vide = libellé français)') }}" lang="en">
                <label class="f">{{ __('Catégorie') }}</label>
                <select class="f" id="dCat">
                    <option value="service">{{ __('service') }}</option>
                    <option value="medical">{{ __('medical') }}</option>
                    <option value="admin">{{ __('admin') }}</option>
                    <option value="shop">{{ __('shop') }}</option>
                    <option value="exit">{{ __('exit') }}</option>
                </select>
                <label class="f">{{ __('Description') }}</label>
                <input class="f" id="dDesc">
                <label class="f">{{ __('Description en anglais') }}</label>
                <input class="f" id="dDescEn" lang="en">
            </div>

            <div class="sec-title">{{ __('Portes de la pièce') }}</div>
            <div class="zorder">
                <button class="btn sm" id="doorPlaceBtn" title="{{ __('Cliquez ensuite sur un bord de la pièce') }}">{{ __('+ Ajouter une porte') }}</button>
                <button class="btn sm" id="doorClearBtn">{{ __('Tout retirer') }}</button>
            </div>
            <div id="doorList"></div>
            <div style="font-size:11px;color:var(--muted);margin-top:6px" id="doorInfo">{{ __('Aucune porte : la navigation vise le centre.') }}</div>

            <button class="btn danger" id="delRoomBtn" style="width:100%;margin-top:16px">{{ __('Supprimer la pièce') }}</button>
        </div>

        <div id="propQr" style="display:none">
            <div class="sec-title">{{ __('QR code') }}</div>
            <label class="f">{{ __('Libellé (emplacement)') }}</label>
            <input class="f" id="qLabel">
            <label class="f">{{ __('Libellé en anglais') }}</label>
            <input class="f" id="qLabelEn" placeholder="{{ __('(vide = libellé français)') }}" lang="en">
            <div class="row2" style="margin-top:4px">
                <div><label class="f">{{ __('X (m)') }}</label><input class="f" id="qX" type="number" step="any" min="0"></div>
                <div><label class="f">{{ __('Y (m)') }}</label><input class="f" id="qY" type="number" step="any" min="0"></div>
            </div>
            <button class="btn danger" id="delQrBtn" style="width:100%;margin-top:16px">{{ __('Supprimer le QR') }}</button>
        </div>

        <div class="sec-title" style="margin-top:24px">{{ __('Pièces de l\'étage') }} <span style="color:var(--muted);font-weight:400;text-transform:none;letter-spacing:0">{{ __('(haut = devant)') }}</span></div>
        <div id="roomList"></div>
        <div class="sec-title">{{ __('Destinations de l\'étage') }}</div>
        <div id="destList"></div>
        <div class="sec-title">{{ __('QR de l\'étage') }}</div>
        <div id="qrList"></div>
    </div>
</div>

<div class="overlay" id="overlay">
    <div class="modal">
        <div class="modal-head">
            <h3 id="modalTitle">{{ __('Exporter') }}</h3>
            <button class="btn ghost icon" id="modalClose"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg></button>
        </div>
        <div class="modal-tabs" id="modalTabs">
            <button class="mtab active" data-mt="json">JSON</button>
            <button class="mtab" data-mt="php">{{ __('Seeder PHP') }}</button>
        </div>
        <div class="modal-body"><pre class="code" id="codeOut"></pre></div>
        <div class="modal-foot">
            <button class="btn" id="copyBtn">{{ __('Copier') }}</button>
            <button class="btn accent" id="downloadBtn">{{ __('Télécharger') }}</button>
        </div>
    </div>
</div>

<div class="overlay" id="visionOverlay">
    <div class="modal" style="max-width:560px">
        <div class="modal-head">
            <h3>{{ __('Lire un plan avec l\'IA') }}</h3>
            <button class="btn ghost icon" id="visionClose"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg></button>
        </div>
        <div class="modal-body">
            <p style="font-size:12px;color:var(--muted);margin-bottom:10px">{{ __('Photo du plan d\'évacuation, scan ou PDF d\'architecte. Le modèle de Meta propose les pièces de l\'étage actif ; vous corrigez ensuite, l\'image restant affichée en fond.') }}</p>
            <label class="vision-drop" id="visionDrop">
                <input type="file" id="visionFile" accept="image/jpeg,image/png,image/webp,application/pdf" style="display:none">
                <span id="visionDropTxt">{{ __('Choisir une image ou un PDF (1re page)') }}</span>
                <img id="visionPreview" alt="" style="display:none">
            </label>
            <label class="f" style="margin-top:12px">{{ __('Précision (facultatif)') }}</label>
            <input class="f" id="visionHint" maxlength="300" placeholder="{{ __('Ex. : rez-de-chaussée, bâtiment de 40 × 25 m') }}">
            <div class="radio-row">
                <label><input type="radio" name="visionMode" value="replace" checked> {{ __('Remplacer les pièces de l\'étage') }}</label>
                <label><input type="radio" name="visionMode" value="append"> {{ __('Ajouter aux pièces existantes') }}</label>
            </div>
            <div class="vision-status" id="visionStatus"></div>
            <div class="vision-warn" id="visionWarn"></div>
        </div>
        <div class="modal-foot">
            <button class="btn" id="visionCancel">{{ __('Annuler') }}</button>
            <button class="btn accent" id="visionRun" disabled>{{ __('Lire le plan') }}</button>
        </div>
    </div>
</div>

<div class="overlay" id="calibOverlay">
    <form class="modal" id="calibForm" style="max-width:420px">
        <div class="modal-head"><h3>{{ __('Régler l\'échelle') }}</h3></div>
        <div class="modal-body">
            <label class="f" for="calibDist">{{ __('Distance réelle entre les deux points (mètres)') }}</label>
            <input class="f" id="calibDist" type="number" min="0.1" step="any" required>
            <div class="note" id="calibNow"></div>
            <div id="calibScope" style="margin-top:12px">
                <label class="chk" style="margin-bottom:8px"><input type="radio" name="calibScope" value="bg"> {{ __('Ajuster seulement l\'image de fond') }}</label>
                <label class="chk"><input type="radio" name="calibScope" value="all"> {{ __('Ajuster tout le bâtiment (pièces et image)') }}</label>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn" type="button" id="calibCancel">{{ __('Annuler') }}</button>
            <button class="btn accent" type="submit">{{ __('Appliquer') }}</button>
        </div>
    </form>
</div>

<div class="overlay" id="importOverlay">
    <div class="modal">
        <div class="modal-head">
            <h3>{{ __('Importer un JSON') }}</h3>
            <button class="btn ghost icon" id="importClose"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg></button>
        </div>
        <div class="modal-body">
            <p style="font-size:12px;color:var(--muted);margin-bottom:8px">{{ __('Collez un JSON précédemment exporté pour reprendre l\'édition.') }}</p>
            <textarea class="f" id="importText" style="min-height:300px;font-family:var(--mono);font-size:12px"></textarea>
        </div>
        <div class="modal-foot">
            <button class="btn" id="importCancel">{{ __('Annuler') }}</button>
            <button class="btn accent" id="importApply">{{ __('Charger') }}</button>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

@include('partials.room-types')
@include('partials.qrmap-pathfinder')

<script>
// ── Repère de dessin ────────────────────────────────────────────────────
// Le dessin est en MÈTRES : S unités SVG par mètre, quelle que soit la taille du bâtiment.
// Les coordonnées restent enregistrées en % (0-100) du bâtiment : la page de scan, le calcul
// d'itinéraire et les plans existants ne changent pas. Quand le bâtiment change de taille,
// resizeBuilding() convertit tous les % pour que chaque pièce garde sa taille réelle.
const S=20;
let VW=800,VH=500;
const bw=()=>Math.max(1,+state.building.width_m||40), bd=()=>Math.max(1,+state.building.depth_m||25);
const pxX=p=>(p/100)*VW,pxY=p=>(p/100)*VH;
const pcX=x=>(x/VW)*100,pcY=y=>(y/VH)*100;
const q4=v=>Math.round(v*1e4)/1e4;
const mX=p=>p/100*bw(), mY=p=>p/100*bd();             // % → mètres
const pX=m=>q4(m/bw()*100), pY=m=>q4(m/bd()*100);     // mètres → %
const r2=v=>Math.round(v*100)/100;
const fmt=v=>r2(v).toLocaleString(document.documentElement.lang||'fr',{maximumFractionDigits:2});

function updateViewBox(){VW=bw()*S;VH=bd()*S;}

// ── Vue : centre (unités SVG) et u = unités SVG par pixel d'écran ───────
const view={cx:400,cy:250,u:1};
function wrapSize(){const r=svg.getBoundingClientRect();return {w:Math.max(50,r.width),h:Math.max(50,r.height)};}
function applyView(){
    const {w,h}=wrapSize();
    svg.setAttribute('viewBox',`${view.cx-w*view.u/2} ${view.cy-h*view.u/2} ${w*view.u} ${h*view.u}`);
    // Barre d'échelle : longueur ronde la plus proche de 90 px
    const pxPerM=S/view.u,steps=[.1,.2,.5,1,2,5,10,20,50,100,200,500];
    const st=steps.filter(x=>x*pxPerM<=110).pop()||steps[0];
    $('#scaleBar span').textContent=fmt(st)+' m';$('#scaleBar i').style.width=(st*pxPerM)+'px';
}
function fitView(){
    const {w,h}=wrapSize();
    view.u=Math.max(VW/Math.max(60,w-70),VH/Math.max(60,h-130));
    view.cx=VW/2;view.cy=VH/2;draw();
}
function zoomAt(sx,sy,f){   // sx, sy : position dans la fenêtre du navigateur
    const r=svg.getBoundingClientRect(),dx=sx-r.left-r.width/2,dy=sy-r.top-r.height/2;
    const biggest=Math.max(VW,VH)/60,smallest=S/600;      // du bâtiment minuscule à 600 px par mètre
    const nu=clamp(view.u/f,smallest,Math.max(biggest,1));
    view.cx+=dx*(view.u-nu);view.cy+=dy*(view.u-nu);view.u=nu;draw();
}
function zoomBtn(f){const r=svg.getBoundingClientRect();zoomAt(r.left+r.width/2,r.top+r.height/2,f);}

let state={
    site:{name:'',address:'',latitude:'',longitude:'',description:''},
    building:{name:'',width_m:40,depth_m:25,floor_height_m:3.3},
    floors:[{level:0,label:'Rez-de-chaussée',rooms:[]}],
    qrcodes:[],
};
// Image de fond par étage {url,x,y,w,h} en %, gardée en mémoire seulement
const bgByFloor={};
let activeFloor=0,tool='select',sel=null,snap=true;

const $=s=>document.querySelector(s);
const svg=$('#svg');
const SVGNS='http://www.w3.org/2000/svg';
let uidc=1;const uid=()=>'r'+(uidc++);

function floor(){return state.floors[activeFloor];}
function clamp(v,a,b){return Math.max(a,Math.min(b,v));}

// ── Aimantation (en mètres) : bord d'une autre pièce s'il est proche, sinon pas de 0,5 m ──
const STEP=.5;
function edgesOf(axis,skip){
    const out=[0,axis==='x'?bw():bd()];
    floor().rooms.forEach(r=>{if(r===skip)return;if(axis==='x')out.push(mX(r.x),mX(r.x+r.w));else out.push(mY(r.y),mY(r.y+r.h));});
    (floor().outline||[]).forEach(p=>{if(p!==skip)out.push(axis==='x'?mX(p.x):mY(p.y));});
    polyPts.forEach(p=>out.push(axis==='x'?mX(p[0]):mY(p[1])));      // angles droits faciles à fermer
    return out;
}
function nearEdge(v,axis,skip){
    const tol=Math.min(9*view.u/S,.6);let best=null,bd2=tol;
    edgesOf(axis,skip).forEach(e=>{const d=Math.abs(e-v);if(d<=bd2){bd2=d;best=e;}});
    return best;
}
function snapM(v,axis,skip){
    if(!snap)return r2(v);
    const e=nearEdge(v,axis,skip);
    return e!==null?e:Math.round(v/STEP)*STEP;
}
// Déplacement : le bord gauche ou le bord droit peut se coller à une autre pièce
function snapMove(v,size,axis,skip){
    if(!snap)return r2(v);
    const a=nearEdge(v,axis,skip),b=nearEdge(v+size,axis,skip);
    if(a!==null&&(b===null||Math.abs(a-v)<=Math.abs(b-size-v)))return a;
    if(b!==null)return b-size;
    return Math.round(v/STEP)*STEP;
}

// ── Taille du bâtiment ──────────────────────────────────────────────────
// Conversion cumulée depuis le dernier enregistrement : le serveur l'applique aux tracés
// enregistrés à la main, qui sont eux aussi stockés en %.
let pathT=null;
function resetPathT(){pathT={ax:1,bx:0,ay:1,by:0,from:{width_m:bw(),depth_m:bd()}};}
// Un coin du contour et, s'il y en a un, le point de contrôle de sa courbe
function mapPt(p,X,Y){return QRMapOutline.curved(p)?{x:X(p.x),y:Y(p.y),cx:X(p.cx),cy:Y(p.cy)}:{x:X(p.x),y:Y(p.y)};}
function transformAll(ax,bx,ay,by){
    const X=v=>q4(v*ax+bx),Y=v=>q4(v*ay+by);
    state.floors.forEach(f=>f.rooms.forEach(r=>{
        r.x=X(r.x);r.y=Y(r.y);r.w=q4(r.w*ax);r.h=q4(r.h*ay);
        if(Array.isArray(r.points))r.points=r.points.map(([a,b])=>[X(a),Y(b)]);
        if(r.doors)r.doors=r.doors.map(d=>({...d,x:X(d.x),y:Y(d.y)}));
    }));
    state.floors.forEach(f=>{if(f.outline)f.outline=f.outline.map(p=>mapPt(p,X,Y));});
    state.qrcodes.forEach(q=>{q.pos_x=X(q.pos_x);q.pos_y=Y(q.pos_y);});
    Object.values(bgByFloor).forEach(b=>{b.x=b.x*ax+bx;b.y=b.y*ay+by;b.w*=ax;b.h*=ay;});
    pathT.bx=pathT.bx*ax+bx;pathT.ax*=ax;pathT.by=pathT.by*ay+by;pathT.ay*=ay;
}
/** Nouvelle taille, en gardant la taille réelle des pièces ; shift : place ajoutée à gauche / en haut (m). */
function resizeBuilding(nw,nd,shiftX=0,shiftY=0){
    transformAll(bw()/nw,shiftX/nw*100,bd()/nd,shiftY/nd*100);
    state.building.width_m=nw;state.building.depth_m=nd;
    view.cx+=shiftX*S;view.cy+=shiftY*S;
    updateViewBox();pushDims();
}
/** Place occupée par le dessin, tous étages confondus (m). */
function extents(withOutline=true){
    const e={x0:Infinity,y0:Infinity,x1:-Infinity,y1:-Infinity};
    const add=(x,y)=>{e.x0=Math.min(e.x0,x);e.x1=Math.max(e.x1,x);e.y0=Math.min(e.y0,y);e.y1=Math.max(e.y1,y);};
    state.floors.forEach(f=>f.rooms.forEach(r=>{add(mX(r.x),mY(r.y));add(mX(r.x+r.w),mY(r.y+r.h));}));
    state.qrcodes.forEach(q=>add(mX(q.pos_x),mY(q.pos_y)));
    if(withOutline)state.floors.forEach(f=>{if(f.outline)QRMapOutline.flatten(f.outline).forEach(([x,y])=>add(mX(x),mY(y)));});
    return isFinite(e.x0)?e:{x0:0,y0:0,x1:0,y1:0};
}
/** Le dessin dépasse du bâtiment : on agrandit le bâtiment au lieu de bloquer. */
function growToFit(){
    const e=extents(),eps=.005;
    // Tous les étages ont un contour : la taille du bâtiment est exactement celle du dessin
    if(state.floors.every(f=>f.outline)){
        const w=r2(e.x1-e.x0),d=r2(e.y1-e.y0);
        if(w>=1&&d>=1&&(Math.abs(w-bw())>.01||Math.abs(d-bd())>.01||Math.abs(e.x0)>eps||Math.abs(e.y0)>eps))resizeBuilding(w,d,-e.x0,-e.y0);
        return;
    }
    if(e.x0>=-eps&&e.y0>=-eps&&e.x1<=bw()+eps&&e.y1<=bd()+eps)return;
    const sx=Math.max(0,-e.x0),sy=Math.max(0,-e.y0);
    resizeBuilding(r2(Math.max(bw(),e.x1)+sx),r2(Math.max(bd(),e.y1)+sy),sx,sy);
    toast(__t('Bâtiment agrandi : :w × :d m',{w:fmt(bw()),d:fmt(bd())}));
}
function pushDims(){$('#bldW').value=r2(bw());$('#bldD').value=r2(bd());}

// ── Annuler / rétablir ──────────────────────────────────────────────────
let undoStack=[],redoStack=[],lastSnap='',commitT=null;
function snapState(){
    const bg={};Object.keys(bgByFloor).forEach(k=>{const b=bgByFloor[k];bg[k]={x:b.x,y:b.y,w:b.w,h:b.h};});
    return JSON.stringify({floors:state.floors,qrcodes:state.qrcodes,w:state.building.width_m,d:state.building.depth_m,pathT,bg});
}
function commitNow(){
    clearTimeout(commitT);commitT=null;
    const n=snapState();if(n===lastSnap)return;
    if(lastSnap){undoStack.push(lastSnap);if(undoStack.length>60)undoStack.shift();redoStack=[];}
    lastSnap=n;updateUndo();
}
function scheduleCommit(){clearTimeout(commitT);commitT=setTimeout(()=>drag?scheduleCommit():commitNow(),250);}
function resetHistory(){clearTimeout(commitT);undoStack=[];redoStack=[];lastSnap=snapState();updateUndo();}
function updateUndo(){$('#undoBtn').disabled=!undoStack.length;$('#redoBtn').disabled=!redoStack.length;}
function restore(json){
    const o=JSON.parse(json);
    state.floors=o.floors;state.qrcodes=o.qrcodes;state.building.width_m=o.w;state.building.depth_m=o.d;pathT=o.pathT;
    Object.keys(o.bg).forEach(k=>{if(bgByFloor[k])Object.assign(bgByFloor[k],o.bg[k]);});
    if(activeFloor>=state.floors.length)activeFloor=state.floors.length-1;
    if(!selRoom()&&!selQr())sel=null;
    lastSnap=json;updateViewBox();pushDims();renderFloors();updateFloorPill();render();syncProps();updateUndo();
}
function undo(){if(drag)return;commitNow();if(!undoStack.length)return;redoStack.push(lastSnap);restore(undoStack.pop());}
function redo(){if(drag)return;commitNow();if(!redoStack.length)return;undoStack.push(lastSnap);restore(redoStack.pop());}

function toast(m){const t=$('#toast');t.textContent=m;t.classList.add('show');clearTimeout(t._t);t._t=setTimeout(()=>t.classList.remove('show'),1800);}

// Type de zone : celui choisi par le gestionnaire (r.zone), sinon déduit du nom.
// Même règle que le calcul d'itinéraire : circ, pass, conn, room, block.
const typeOf=r=>QRMapPathfinder.zoneOf(r);
const ZONE_CLASS={room:'salle',circ:'open',conn:'conn',pass:'pass',block:'block'};
const ZONE_LABEL={room:'pièce',circ:'circulation',conn:'connecteur',pass:'traversable',block:'interdit'};

function render(){draw();refreshLists();scheduleCommit();}

// Dessine la carte. Les textes, poignées et repères gardent la même taille à l'écran (× u).
function draw(){
    applyView();
    while(svg.firstChild)svg.removeChild(svg.firstChild);
    const u=view.u,{w,h}=wrapSize(),vx=view.cx-w*u/2,vy=view.cy-h*u/2;
    const ol=floor().outline;
    add('rect',{class:'frame'+(ol?' faint':''),x:0,y:0,width:VW,height:VH});
    if(ol)add('path',{class:'slab',d:QRMapOutline.path(ol,pxX,pxY)});
    // Grille en mètres : un trait fin et un trait fort, choisis selon le zoom
    const minor=[.5,1,5,10,50,100].find(m=>m*S/u>=11)||500, major=minor===.5?5:minor===1?5:minor*(minor===5||minor===50?2:5);
    const defs=add('defs',{});
    defs.innerHTML=[['g1',minor],['g2',major]].map(([id,m])=>`<pattern id="${id}" width="${m*S}" height="${m*S}" patternUnits="userSpaceOnUse"><path d="M ${m*S} 0 L 0 0 0 ${m*S}" fill="none" stroke="var(--grid)" stroke-width="1"/></pattern>`).join('');
    ['g1','g2'].forEach(id=>add('rect',{x:vx,y:vy,width:w*u,height:h*u,fill:`url(#${id})`}));
    drawBgPlan();
    // Ordre du tableau = ordre d'empilement : index 0 dessiné en premier (derrière),
    // dernier index dessiné en dernier (devant).
    floor().rooms.forEach(r=>drawRoom(r));
    drawWalk();
    state.qrcodes.filter(q=>q.floorIndex===activeFloor).forEach(q=>drawQr(q));
    if(ol)add('path',{class:'wall',d:QRMapOutline.path(ol,pxX,pxY)});
    if(tool==='outline')drawOutlineHandles();
    const r=selRoom();
    if(r&&(!drag||drag.mode!=='draw'))drawDims(pxX(r.x),pxY(r.y),pxX(r.w),pxY(r.h));
    if(drag&&drag.box){
        const b=drag.box;add('rect',{class:'ghost-rect',x:b.x*S,y:b.y*S,width:b.w*S,height:b.h*S});
        if(b.w&&b.h)drawDims(b.x*S,b.y*S,b.w*S,b.h*S);
    }
    drawPolyGhost();drawCalib();
}

// ── Où peut-on marcher ? Mêmes règles que le calcul des trajets ─────────
let walk={on:false,key:null,res:null,img:'',timer:null};
const walkKey=()=>JSON.stringify([activeFloor,state.floors.length>1,bw(),bd(),floor().outline||0,floor().rooms,state.qrcodes.filter(q=>q.floorIndex===activeFloor)]);
/** Départs : les QR de l'étage, puis les ascenseurs et escaliers si le bâtiment a plusieurs étages. */
function walkStarts(){
    const qrs=state.qrcodes.filter(q=>q.floorIndex===activeFloor).map(q=>({x:q.pos_x,y:q.pos_y,qr:q}));
    const lifts=state.floors.length>1?floor().rooms.filter(r=>typeOf(r)==='conn').map(r=>({x:r.x+r.w/2,y:r.y+r.h/2,room:r})):[];
    return qrs.concat(lifts);
}
function computeWalk(){
    const starts=walkStarts(),w=QRMapPathfinder.walkable(floor().rooms,{outline:floor().outline,w:bw(),d:bd()},starts);
    // Image : une case = un pixel
    const cv=document.createElement('canvas');cv.width=w.nx;cv.height=w.ny;
    const g=cv.getContext('2d'),im=g.createImageData(w.nx,w.ny);
    const free=starts.length?[245,182,61,120]:[46,204,113,120];         // sans départ : on montre seulement ce qui est libre
    const COL=[null,[46,204,113,120],free,[46,204,113,45],[255,70,70,110]];
    w.cells.forEach((v,k)=>{if(COL[v])im.data.set(COL[v],k*4);});
    g.putImageData(im,0,0);walk.img=cv.toDataURL();walk.res=w;

    // Problèmes : pièces inaccessibles, QR enfermés, ascenseur coupé du QR
    const issues=[],rooms=floor().rooms,has=(m,r)=>{for(let j=0;j<w.ny;j++)for(let i=0;i<w.nx;i++)if(m[j*w.nx+i]){const x=(i+.5)*w.c/bw()*100,y=(j+.5)*w.c/bd()*100;if(x>=r.x&&x<=r.x+r.w&&y>=r.y&&y<=r.y+r.h)return true;}return false;};
    const size=m=>m.reduce((a,b)=>a+b,0),biggest=Math.max(0,...w.reach.map(size));
    if(starts.length)rooms.forEach((r,i)=>{
        if(w.rooms[i]==='blocked')issues.push({bad:r._dest||typeOf(r)==='conn'?1:0,room:r,t:r.name||r.id||__t('Sans nom'),d:typeOf(r)==='room'?((r.doors||[]).length?__t('Aucun chemin jusqu\'à ses portes'):__t('Aucun chemin jusqu\'à cette pièce')):__t('Zone coupée du reste')});
    });
    starts.forEach((s,i)=>{if(s.qr&&size(w.reach[i])<biggest*.5)issues.push({bad:1,qr:s.qr,t:'QR — '+(s.qr.label||''),d:__t('On ne peut pas sortir de cet endroit')});});
    if(starts.some(s=>s.qr))starts.forEach(s=>{if(s.room&&!issues.some(i=>i.room===s.room)&&!starts.some((q,i)=>q.qr&&has(w.reach[i],s.room)))issues.push({bad:1,room:s.room,t:s.room.name||__t('ascenseur / escalier'),d:__t('Inaccessible depuis les QR de cet étage')});});
    if(starts.length)rooms.forEach((r,i)=>{if(w.rooms[i]==='nodoor'&&r._dest)issues.push({room:r,t:r.name||r.id||__t('Sans nom'),d:__t('Pas de porte : le trajet traverse un mur')});});

    issues.sort((a,b)=>(b.bad||0)-(a.bad||0));                       // les destinations inaccessibles d'abord
    const bad=issues.filter(i=>i.bad).length,lg=(c,t)=>`<div class="lg"><i style="background:${c}"></i>${t}</div>`;
    const e=s=>String(s).replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
    const got=v=>w.cells.includes(v);
    $('#walkCard').innerHTML=`<b>${!starts.length?__t('Posez un QR code pour savoir ce qui est accessible.'):bad?__t(':n problème(s) à corriger',{n:bad}):issues.length?__t('Toutes les destinations sont accessibles'):__t('Tout est accessible')}</b>`
        +lg('rgba(46,204,113,.7)',starts.length?__t('Le visiteur peut y aller'):__t('Libre'))
        +(got(3)?lg('rgba(46,204,113,.28)',__t('Espace non dessiné, évité si possible')):'')
        +(starts.length&&got(2)?lg('rgba(245,182,61,.7)',__t('Libre, mais aucun chemin n\'y mène')):'')
        +(got(4)?lg('rgba(255,70,70,.6)',__t('Trop étroit pour passer (moins de 0,9 m)')):'')
        +(issues.length?'<ul>'+issues.map((x,i)=>`<li class="${x.bad?'bad':'warn'}"><button type="button" data-i="${i}">${e(x.t)}<small>${x.d}</small></button></li>`).join('')+'</ul>':'');
    $('#walkCard').querySelectorAll('button').forEach(b=>b.onclick=()=>{
        const x=issues[+b.dataset.i],o=x.room||x.qr;
        if(tool!=='select')setTool('select');
        view.cx=pxX(x.room?o.x+o.w/2:o.pos_x);view.cy=pxY(x.room?o.y+o.h/2:o.pos_y);
        select(x.room?'room':'qr',o._id);
    });
}
function drawWalk(){
    if(!walk.on)return;
    if(!drag){                                                       // recalcul après chaque modification, pas pendant le geste
        const k=walkKey();
        if(k!==walk.key){
            const other=!walk.key||JSON.parse(walk.key)[0]!==activeFloor;
            clearTimeout(walk.timer);
            if(other){walk.key=k;computeWalk();}
            else walk.timer=setTimeout(()=>{if(!walk.on||drag)return;walk.key=walkKey();computeWalk();draw();},150);
        }
    }
    const w=walk.res;if(!w)return;
    add('image',{href:walk.img,x:0,y:0,width:w.nx*w.c*S,height:w.ny*w.c*S,preserveAspectRatio:'none',style:'image-rendering:pixelated;pointer-events:none'});
    if(walkStarts().length&&!drag)floor().rooms.forEach((r,i)=>{if(w.rooms[i]==='blocked'){const el=roomBodyEl(r,pxX(r.x),pxY(r.y),pxX(r.w),pxY(r.h));el.setAttribute('class','walkbad');}});
}
$('#walkBtn').onclick=()=>{
    walk.on=!walk.on;walk.key=null;walk.res=null;
    $('#walkBtn').classList.toggle('on',walk.on);$('#walkBtn').setAttribute('aria-pressed',walk.on);
    $('#walkCard').hidden=!walk.on;draw();
};

function drawDims(x,y,w,h){
    add('text',{class:'dims',x:x+w/2,y:y-9*view.u,'font-size':12*view.u}).textContent=fmt(w/S)+' × '+fmt(h/S)+' m';
}

function add(tag,attrs,parent){
    const el=document.createElementNS(SVGNS,tag);
    for(const k in attrs)el.setAttribute(k,attrs[k]);
    (parent||svg).appendChild(el);return el;
}

function roomBodyEl(r,x,y,w,h,parent){
    if(r.shape==='circle'){
        return add('ellipse',{class:'body',cx:x+w/2,cy:y+h/2,rx:w/2,ry:h/2},parent);
    }
    if(r.shape==='poly' && Array.isArray(r.points) && r.points.length>=3){
        const pts=r.points.map(([px,py])=>`${pxX(px)},${pxY(py)}`).join(' ');
        return add('polygon',{class:'body',points:pts},parent);
    }
    return add('rect',{class:'body',x,y,width:w,height:h,rx:Math.min(4*view.u,w/6,h/6)},parent);
}

function drawRoom(r){
    const t=typeOf(r);
    const g=add('g',{class:`rrect ${ZONE_CLASS[t]} ${sel&&sel.kind==='room'&&sel.id===r._id?'sel':''} ${r._dest?'dest':''}`});
    g.dataset.id=r._id;
    const x=pxX(r.x),y=pxY(r.y),w=pxX(r.w),h=pxY(r.h);
    const u=view.u,sw=w/u,sh=h/u,isSel=sel&&sel.kind==='room'&&sel.id===r._id;   // sw, sh : taille à l'écran
    roomBodyEl(r,x,y,w,h,g);
    // ── Décor : teinte + icône selon le type de pièce (visuel uniquement) ──
    const kind = (typeof roomKind==='function') ? roomKind(r) : null;
    if(kind){
        if(kind.tint && kind.tint!=='transparent'){
            // calque de teinte par-dessus le corps de la pièce
            roomBodyEl(r,x,y,w,h,g).setAttribute('fill',kind.tint);
            g.lastChild.setAttribute('stroke','none');
            g.lastChild.setAttribute('pointer-events','none');
        }
        // icône en filigrane, centrée, taille proportionnelle à la pièce
        const isz=Math.max(14,Math.min(34,Math.min(sw,sh)*0.4))*u;
        if(sw>34 && sh>28){
            const ic=add('g',{class:'room-ic','pointer-events':'none',
                transform:`translate(${x+w/2-isz/2} ${y+h/2-isz/2}) scale(${isz/24})`},g);
            ic.innerHTML=`<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--muted)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" opacity="0.5">${kind.icon}</svg>`;
        }
    }
    const nm=r.name||'';
    if(nm){
        const fs=Math.max(9,Math.min(15,sw/6)),room=Math.floor((sw-6)/(fs*.6));
        const txt=isSel||nm.length<=room?nm:(room>=4&&sh>12?nm.slice(0,room-1)+'…':'');
        if(txt)add('text',{class:'lbl',x:x+w/2,y:y+h/2,'font-size':fs*u},g).textContent=txt;
    }
    if(sw>70&&sh>40)add('text',{class:'badge',x:x+5*u,y:y+5*u,'font-size':8*u},g).textContent=(r.id||'');
    if(r._dest)add('circle',{class:'dest-star',cx:x+w-Math.min(12*u,w/3),cy:y+Math.min(10*u,h/3),r:4*u},g);
    (r.doors||[]).forEach(d=>{
        add('circle',{class:'door-m',cx:pxX(d.x),cy:pxY(d.y),r:5*u},g);
        if(d.main)add('circle',{class:'door-main',cx:pxX(d.x),cy:pxY(d.y),r:9*u},g);
    });
    if(isSel&&tool==='select')[['tl',x,y],['tr',x+w,y],['bl',x,y+h],['br',x+w,y+h]].forEach(([k,hx,hy])=>
        add('rect',{class:'handle',x:hx-5*u,y:hy-5*u,width:10*u,height:10*u,rx:2*u,'data-h':k,style:'cursor:'+(k==='tl'||k==='br'?'nwse':'nesw')+'-resize'},g));
    g.addEventListener('pointerdown',e=>onRoomDown(e,r));
}

function drawQr(q){
    const g=add('g',{class:`qr-m ${sel&&sel.kind==='qr'&&sel.id===q._id?'sel':''}`});
    g.dataset.id=q._id;
    const x=pxX(q.pos_x),y=pxY(q.pos_y);
    const u=view.u;
    add('rect',{x:x-13*u,y:y-13*u,width:26*u,height:26*u,rx:5*u},g);
    add('text',{x,y:y+u,'font-size':8*u},g).textContent='QR';
    g.addEventListener('pointerdown',e=>onQrDown(e,q));
}

let drag=null;

// ── Déplacer et zoomer la carte ─────────────────────────────────────────
// Molette ou deux doigts : zoom. Glisser dans le vide, barre d'espace, bouton du milieu
// ou outil main : déplacement.
const ptrs=new Map();
let pan=null,pinch=null,spaceDown=false;
const onItem=e=>e.target.closest('.rrect')||e.target.closest('.qr-m');
function pinchState(){
    const [a,b]=[...ptrs.values()];
    return {x:(a.x+b.x)/2,y:(a.y+b.y)/2,d:Math.max(10,Math.hypot(a.x-b.x,a.y-b.y))};
}
svg.addEventListener('pointerdown',e=>{
    ptrs.set(e.pointerId,{x:e.clientX,y:e.clientY});
    const stop=()=>{e.stopImmediatePropagation();e.preventDefault();try{svg.setPointerCapture(e.pointerId);}catch(_){}};
    if(ptrs.size>=2){                                   // deuxième doigt : on zoome, on ne dessine plus
        stop();drag=null;pan=null;
        if(isPoly()&&!pinch)polyPts.pop();         // le premier doigt avait posé un sommet
        if(tool==='calib'&&!pinch)calibPts.pop();
        if(ptrs.size===2)pinch=pinchState();
        draw();return;
    }
    const free=(tool==='select'&&!onItem(e))||(tool==='outline'&&!e.target.closest('.oh'));
    if(e.button===1||spaceDown||tool==='hand'||(free&&e.button===0)){
        stop();
        if(document.activeElement&&document.activeElement.blur)document.activeElement.blur();
        pan={x:e.clientX,y:e.clientY,moved:false,deselect:free&&!spaceDown&&e.button===0};
        svg.classList.add('panning');return;
    }
    if(e.button!==0){stop();return;}
    if(tool==='bgmove'){
        const bg=bgByFloor[activeFloor];stop();
        if(bg){const p=svgPt(e);drag={mode:'bg',bg,px:p.x,py:p.y,x:bg.x,y:bg.y};}
        return;
    }
    if(tool==='calib'){stop();addCalibPoint(svgPt(e));return;}
    if(tool==='outline'){stop();outlineDown(e);return;}
},true);
svg.addEventListener('wheel',e=>{
    e.preventDefault();
    const d=e.deltaY*(e.deltaMode===1?16:e.deltaMode===2?200:1);
    zoomAt(e.clientX,e.clientY,Math.exp(-clamp(d,-240,240)*(e.ctrlKey?.01:.0018)));
},{passive:false});
function pointerEnd(e){ptrs.delete(e.pointerId);if(ptrs.size<2)pinch=null;}

svg.addEventListener('pointerdown',e=>{
    if(isPoly()){
        const p=svgPt(e);
        // Clic sur le premier sommet : la forme se ferme
        if(polyPts.length>=3&&Math.hypot(p.x-pxX(polyPts[0][0]),p.y-pxY(polyPts[0][1]))<10*view.u){finishPoly();return;}
        polyPts.push([pX(snapM(p.x/S,'x')),pY(snapM(p.y/S,'y'))]);
        svg.setPointerCapture(e.pointerId);draw();
        return;
    }
    if(tool!=='room'&&tool!=='qr'&&onItem(e))return;
    const p=svgPt(e);
    if(tool==='door'){placeDoorAt(p);return;}
    if(tool==='room'){
        const x=snapM(p.x/S,'x'),y=snapM(p.y/S,'y');
        drag={mode:'draw',x0:x,y0:y,box:{x,y,w:0,h:0}};
        svg.setPointerCapture(e.pointerId);
    }else if(tool==='qr'){
        const q={_id:uid(),floorIndex:activeFloor,label:__t('Nouveau QR'),pos_x:pX(gridM(p.x/S)),pos_y:pY(gridM(p.y/S))};
        state.qrcodes.push(q);growToFit();select('qr',q._id);setTool('select');render();
    }
});
function gridM(v){return snap?Math.round(v/STEP)*STEP:r2(v);}

let polyPts=[],calibPts=[],oSel=null;   // oSel : coin {t:'v',i} ou côté {t:'e',i} choisi
const isPoly=()=>tool==='poly'||tool==='outlinedraw';
function drawPolyGhost(){
    if(!polyPts.length)return;
    const pts=polyPts.map(([px,py])=>`${pxX(px)},${pxY(py)}`).join(' ');
    if(polyPts.length>=2) add('polyline',{points:pts,fill:'none',stroke:'var(--accent)','stroke-width':2,'stroke-dasharray':'4 3','pointer-events':'none'});
    polyPts.forEach(([px,py])=>add('circle',{cx:pxX(px),cy:pxY(py),r:4*view.u,fill:'var(--accent)','pointer-events':'none'}));
}
function finishPoly(){
    // Le double-clic final pose deux fois le même sommet : on retire les doublons
    const pts=polyPts.filter((p,i)=>{const o=polyPts[(i||polyPts.length)-1];return polyPts.length<2||Math.hypot(mX(p[0]-o[0]),mY(p[1]-o[1]))>.05;});
    polyPts=[];
    if(tool==='outlinedraw'){finishOutline(pts);return;}
    if(pts.length>=3){
        const xs=pts.map(p=>p[0]),ys=pts.map(p=>p[1]);
        const minX=Math.min(...xs),minY=Math.min(...ys),maxX=Math.max(...xs),maxY=Math.max(...ys);
        if(mX(maxX-minX)>=.2&&mY(maxY-minY)>=.2){
            const r={_id:uid(),id:nextRoomId(),name:'',shape:'poly',points:pts,x:minX,y:minY,w:q4(maxX-minX),h:q4(maxY-minY)};
            floor().rooms.push(r);growToFit();select('room',r._id);
        }
    }
    setTool('select');render();
}
svg.addEventListener('dblclick',e=>{ if(isPoly()){e.preventDefault();finishPoly();} });

function onRoomDown(e,r){
    if(tool==='room'||isPoly()||tool==='qr')return;     // on dessine par-dessus une pièce existante
    e.stopPropagation();
    if(tool==='door'){placeDoorAt(svgPt(e));return;}
    const h=e.target.dataset&&e.target.dataset.h;
    select('room',r._id);
    const p=svgPt(e);
    if(h)drag={mode:'resize',r,h,x0:mX(r.x),y0:mY(r.y),x1:mX(r.x+r.w),y1:mY(r.y+r.h)};
    else drag={mode:'move',r,dx:p.x/S-mX(r.x),dy:p.y/S-mY(r.y),sx:e.clientX,sy:e.clientY,moved:false};
    svg.setPointerCapture(e.pointerId);render();
}

function onQrDown(e,q){
    if(tool==='room'||isPoly())return;
    e.stopPropagation();select('qr',q._id);
    const p=svgPt(e);
    drag={mode:'moveqr',q,dx:p.x/S-mX(q.pos_x),dy:p.y/S-mY(q.pos_y),sx:e.clientX,sy:e.clientY,moved:false};
    svg.setPointerCapture(e.pointerId);render();
}

svg.addEventListener('pointermove',e=>{
    if(ptrs.has(e.pointerId))ptrs.set(e.pointerId,{x:e.clientX,y:e.clientY});
    if(pinch&&ptrs.size>=2){
        const n=pinchState();
        view.cx-=(n.x-pinch.x)*view.u;view.cy-=(n.y-pinch.y)*view.u;
        const f=n.d/pinch.d;pinch=n;zoomAt(n.x,n.y,f);return;
    }
    if(pan){
        const dx=e.clientX-pan.x,dy=e.clientY-pan.y;
        if(!pan.moved&&Math.hypot(dx,dy)<4)return;
        pan.moved=true;pan.x=e.clientX;pan.y=e.clientY;
        view.cx-=dx*view.u;view.cy-=dy*view.u;draw();return;
    }
    if(!drag)return;
    const p=svgPt(e),mx=p.x/S,my=p.y/S;
    // Un clic qui tremble ne doit pas déplacer une pièce
    if('moved' in drag&&!drag.moved){if(Math.hypot(e.clientX-drag.sx,e.clientY-drag.sy)<4)return;drag.moved=true;}
    if(drag.mode==='draw'){
        const x=snapM(mx,'x'),y=snapM(my,'y');
        drag.box={x:Math.min(drag.x0,x),y:Math.min(drag.y0,y),w:Math.abs(x-drag.x0),h:Math.abs(y-drag.y0)};
        draw();
    }else if(drag.mode==='move'){
        const r=drag.r;
        const nx=pX(snapMove(mx-drag.dx,mX(r.w),'x',r)),ny=pY(snapMove(my-drag.dy,mY(r.h),'y',r));
        movePolyWithBox(r,nx,ny);r.x=nx;r.y=ny;
        draw();syncProps();
    }else if(drag.mode==='resize'){
        const r=drag.r,k=drag.h,X=snapM(mx,'x',r),Y=snapM(my,'y',r),min=.2;
        const x0=k[1]==='l'?Math.min(X,drag.x1-min):drag.x0,x1=k[1]==='r'?Math.max(X,drag.x0+min):drag.x1;
        const y0=k[0]==='t'?Math.min(Y,drag.y1-min):drag.y0,y1=k[0]==='b'?Math.max(Y,drag.y0+min):drag.y1;
        setBox(r,pX(x0),pY(y0),pX(x1-x0),pY(y1-y0));
        draw();syncProps();
    }else if(drag.mode==='moveqr'){
        drag.q.pos_x=pX(gridM(mx-drag.dx));drag.q.pos_y=pY(gridM(my-drag.dy));
        draw();syncProps();
    }else if(drag.mode==='outline'){
        outlineMove(mx,my);draw();syncProps();
    }else if(drag.mode==='bg'){
        drag.bg.x=drag.x+pcX(p.x-drag.px);drag.bg.y=drag.y+pcY(p.y-drag.py);draw();
    }
});

// Nouvelle position et taille d'une pièce : sommets et portes suivent en proportion
function setBox(r,x,y,w,h){
    const fx=v=>q4(x+(v-r.x)/(r.w||1)*w),fy=v=>q4(y+(v-r.y)/(r.h||1)*h);
    if(r.shape==='poly'&&Array.isArray(r.points))r.points=r.points.map(([a,b])=>[fx(a),fy(b)]);
    if(r.doors)r.doors=r.doors.map(d=>({...d,x:fx(d.x),y:fy(d.y)}));
    r.x=x;r.y=y;r.w=w;r.h=h;
}
// Déplace aussi les sommets d'un polygone quand on bouge sa boîte englobante.
function movePolyWithBox(r,nx,ny){
    const ddx=nx-r.x,ddy=ny-r.y;
    if(r.shape==='poly'&&Array.isArray(r.points)){
        r.points=r.points.map(([px,py])=>[q4(px+ddx),q4(py+ddy)]);
    }
    // Les portes se déplacent avec leur pièce
    if(r.doors)r.doors=r.doors.map(d=>({x:q4(d.x+ddx),y:q4(d.y+ddy),main:!!d.main}));
}
// Portes d'une pièce chargée : 'doors' (liste) + ancien 'door', sans doublon
function loadDoors(r){
    const raw=[...(Array.isArray(r.doors)?r.doors:[]),...(r.door?[r.door]:[])];
    const out=[];
    raw.forEach(d=>{
        if(!d||!isFinite(d.x)||!isFinite(d.y))return;
        const o=out.find(e=>Math.abs(e.x-d.x)<0.05&&Math.abs(e.y-d.y)<0.05);
        if(o){o.main=o.main||!!d.main;return;}
        out.push({x:+d.x,y:+d.y,main:!!d.main});
    });
    return out;
}
// Recolle un point sur le bord le plus proche d'une pièce (même logique que le serveur)
function snapToEdge(r,x,y){
    if(r.shape==='poly'&&Array.isArray(r.points)&&r.points.length>=3){          // vrai bord du polygone
        const px=mX(x),py=mY(y);let best=null,bd=Infinity;
        r.points.forEach((p,i)=>{
            const q=r.points[(i+1)%r.points.length],ax=mX(p[0]),ay=mY(p[1]),dx=mX(q[0])-ax,dy=mY(q[1])-ay;
            const t=clamp(((px-ax)*dx+(py-ay)*dy)/(dx*dx+dy*dy||1),0,1),ex=ax+t*dx,ey=ay+t*dy,d=Math.hypot(px-ex,py-ey);
            if(d<bd){bd=d;best={x:pX(ex),y:pY(ey)};}
        });
        return best;
    }
    if(r.shape==='circle'){
        const rx=mX(r.w)/2,ry=mY(r.h)/2,ox=mX(r.x)+rx,oy=mY(r.y)+ry,a=Math.atan2((mY(y)-oy)/(ry||1),(mX(x)-ox)/(rx||1));
        return {x:pX(ox+rx*Math.cos(a)),y:pY(oy+ry*Math.sin(a))};
    }
    const cx=clamp(x,r.x,r.x+r.w),cy=clamp(y,r.y,r.y+r.h);
    // Distances en mètres : 1 % de largeur et 1 % de profondeur n'ont pas la même longueur
    const d={l:mX(cx-r.x),r:mX(r.x+r.w-cx),t:mY(cy-r.y),b:mY(r.y+r.h-cy)};
    const m=Math.min(d.l,d.r,d.t,d.b);
    const o=m===d.l?{x:r.x,y:cy}:m===d.r?{x:r.x+r.w,y:cy}:m===d.t?{x:cx,y:r.y}:{x:cx,y:r.y+r.h};
    return {x:q4(o.x),y:q4(o.y)};
}
function placeDoorAt(p){
    const r=selRoom();
    if(!r){toast(__t('Sélectionnez d\'abord la pièce'));setTool('select');return;}
    const d=snapToEdge(r,pcX(p.x),pcY(p.y));
    r.doors=r.doors||[];
    // Un clic sur une porte existante ne crée pas de doublon
    if(r.doors.some(o=>Math.hypot(mX(o.x-d.x),mY(o.y-d.y))<.4)){toast(__t('Une porte existe déjà ici'));setTool('select');return;}
    r.doors.push({x:d.x,y:d.y,main:false});
    setTool('select');render();syncProps();toast(__t('Porte :n ajoutée',{n:r.doors.length}));
}

svg.addEventListener('pointerup',e=>{
    pointerEnd(e);
    if(pan){
        const p=pan;pan=null;svg.classList.remove('panning');
        if(!p.moved&&p.deselect){oSel=null;select(null);}
        return;
    }
    const d=drag;drag=null;
    if(!d)return;
    if(d.mode==='draw'){
        const b=d.box;
        if(b.w>=.3&&b.h>=.3){
            const r={_id:uid(),id:nextRoomId(),name:'',x:pX(b.x),y:pY(b.y),w:pX(b.w),h:pY(b.h)};
            floor().rooms.push(r);growToFit();select('room',r._id);setTool('select');
        }
    }else if(d.mode!=='bg')growToFit();
    if(d.mode==='outline'&&d.moved)warnCross();
    render();syncProps();
});
['pointercancel','lostpointercapture'].forEach(n=>svg.addEventListener(n,e=>{
    pointerEnd(e);
    if(n==='pointercancel'){const d=drag;pan=null;drag=null;svg.classList.remove('panning');if(d&&d.mode!=='draw'&&d.mode!=='bg')growToFit();render();}
}));

function svgPt(e){
    const r=svg.getBoundingClientRect();
    return {x:view.cx+(e.clientX-r.left-r.width/2)*view.u,y:view.cy+(e.clientY-r.top-r.height/2)*view.u};
}

function nextRoomId(){
    // id unique et stable, indépendant du nombre de pièces (évite les collisions
    // après suppressions). Basé sur le niveau + compteur interne.
    let base,n=floor().rooms.length+1,id;
    do{ id='F'+floor().level+'R'+n; n++; }while(floor().rooms.some(r=>r.id===id));
    return id;
}

function select(kind,id){sel=kind?{kind,id}:null;render();syncProps();}
function selRoom(){return sel&&sel.kind==='room'?floor().rooms.find(r=>r._id===sel.id):null;}
function selQr(){return sel&&sel.kind==='qr'?state.qrcodes.find(q=>q._id===sel.id):null;}

// ===== Réordonnancement (superposition) =====
function roomIndex(r){return floor().rooms.findIndex(x=>x._id===r._id);}
function bringToFront(){
    const r=selRoom();if(!r)return;
    const i=roomIndex(r);if(i<0)return;
    floor().rooms.splice(i,1);floor().rooms.push(r); // fin = devant
    render();
}
function sendToBack(){
    const r=selRoom();if(!r)return;
    const i=roomIndex(r);if(i<0)return;
    floor().rooms.splice(i,1);floor().rooms.unshift(r); // début = derrière
    render();
}
$('#zFrontBtn').onclick=bringToFront;
$('#zBackBtn').onclick=sendToBack;

// N'écrase pas le champ en cours de saisie (« 6, » ne doit pas redevenir « 6 »)
function setNum(id,v){const el=$('#'+id);if(document.activeElement!==el)el.value=r2(v);}

function syncProps(){
    const r=selRoom(),q=selQr();
    const oc=tool==='outline'||tool==='outlinedraw';
    $('#propOutline').style.display=oc?'block':'none';if(oc)syncOutline();
    $('#propEmpty').style.display=(!r&&!q&&!oc)?'block':'none';
    $('#propRoom').style.display=r?'block':'none';
    $('#propQr').style.display=q?'block':'none';
    if(r){
        $('#rName').value=r.name||'';$('#rNameEn').value=r.name_en||'';$('#rId').value=r.id||'';$('#rType').value=typeOf(r);
        $('#zoneNote').textContent=r.zone?'':__t('Type proposé d\'après le nom. Choisissez-en un autre si besoin.');
        $('#rShape').value=r.shape||'rect';
        setNum('rX',mX(r.x));setNum('rY',mY(r.y));setNum('rW',mX(r.w));setNum('rH',mY(r.h));
        $('#rIsDest').checked=!!r._dest;$('#destFields').style.display=r._dest?'block':'none';
        if(r._dest){$('#dLabel').value=r._dest.label||r.name||'';$('#dLabelEn').value=r._dest.label_en||'';$('#dCat').value=r._dest.category||'service';$('#dDesc').value=r._dest.description||'';$('#dDescEn').value=r._dest.description_en||'';}
    }
    if(q){$('#qLabel').value=q.label||'';$('#qLabelEn').value=q.label_en||'';setNum('qX',mX(q.pos_x));setNum('qY',mY(q.pos_y));}
    if(r)renderDoorList(r);
}

['rName','rNameEn','rId','rType','rShape','rX','rY','rW','rH'].forEach(id=>{
    $('#'+id).addEventListener('input',()=>{
        const r=selRoom();if(!r)return;
        if(id==='rName')r.name=$('#rName').value;
        if(id==='rNameEn')r.name_en=$('#rNameEn').value;
        if(id==='rId')r.id=$('#rId').value;
        if(id==='rType'){r.zone=$('#rType').value;$('#zoneNote').textContent='';}
        if(id==='rShape'){
            const v=$('#rShape').value;
            r.shape=v;
            if(v!=='poly') delete r.points;
            else if(!r.points){
                r.points=[[r.x,r.y],[r.x+r.w,r.y],[r.x+r.w,r.y+r.h],[r.x,r.y+r.h]];
            }
        }
        const v=parseFloat($('#'+id).value);
        if(isFinite(v)){
            if(id==='rX'){const nv=pX(Math.max(0,v));movePolyWithBox(r,nv,r.y);r.x=nv;}
            if(id==='rY'){const nv=pY(Math.max(0,v));movePolyWithBox(r,r.x,nv);r.y=nv;}
            if(id==='rW'&&v>=.1)setBox(r,r.x,r.y,pX(v),r.h);
            if(id==='rH'&&v>=.1)setBox(r,r.x,r.y,r.w,pY(v));
        }
        render();
    });
});
// Saisie terminée : si la pièce dépasse, le bâtiment s'agrandit
['rX','rY','rW','rH','qX','qY'].forEach(id=>$('#'+id).addEventListener('change',()=>{growToFit();render();$('#'+id).blur();syncProps();}));
$('#rIsDest').addEventListener('change',()=>{
    const r=selRoom();if(!r)return;
    if($('#rIsDest').checked)r._dest={label:r.name||'',label_en:r.name_en||'',category:'service',description:'',description_en:''};
    else delete r._dest;
    syncProps();render();
});
['dLabel','dLabelEn','dCat','dDesc','dDescEn'].forEach(id=>{
    $('#'+id).addEventListener('input',()=>{
        const r=selRoom();if(!r||!r._dest)return;
        r._dest.label=$('#dLabel').value;r._dest.category=$('#dCat').value;r._dest.description=$('#dDesc').value;
        r._dest.label_en=$('#dLabelEn').value;r._dest.description_en=$('#dDescEn').value;
        render();
    });
});
$('#delRoomBtn').addEventListener('click',()=>{const r=selRoom();if(!r)return;floor().rooms=floor().rooms.filter(x=>x._id!==r._id);select(null);});

['qLabel','qLabelEn','qX','qY'].forEach(id=>{
    $('#'+id).addEventListener('input',()=>{
        const q=selQr();if(!q)return;
        if(id==='qLabel')q.label=$('#qLabel').value;
        if(id==='qLabelEn')q.label_en=$('#qLabelEn').value;
        if(id==='qX')q.pos_x=pX(Math.max(0,+$('#qX').value||0));
        if(id==='qY')q.pos_y=pY(Math.max(0,+$('#qY').value||0));
        render();
    });
});
$('#delQrBtn').addEventListener('click',()=>{const q=selQr();if(!q)return;state.qrcodes=state.qrcodes.filter(x=>x._id!==q._id);select(null);});

function refreshLists(){
    // Liste des pièces (du haut = devant). On affiche dans l'ordre inverse du tableau.
    const rl=$('#roomList');
    const rooms=floor().rooms;
    rl.innerHTML=rooms.length?'':'<div class="empty">'+__t('Aucune pièce')+'</div>';
    [...rooms].reverse().forEach(r=>{
        const d=document.createElement('div');
        d.className='item'+(sel&&sel.kind==='room'&&sel.id===r._id?'':'');
        const t=typeOf(r);
        const nm=r.name||'(sans nom)';
        d.innerHTML=`<span class="tag">${r.id||'—'}</span> ${nm} <span class="tag" style="margin-left:auto">${__t(ZONE_LABEL[t])}</span> <span class="x">×</span>`;
        d.querySelector('.x').onclick=ev=>{ev.stopPropagation();floor().rooms=floor().rooms.filter(x=>x._id!==r._id);if(sel&&sel.id===r._id)select(null);else render();};
        d.onclick=ev=>{if(!ev.target.classList.contains('x'))select('room',r._id);};
        rl.appendChild(d);
    });

    const dl=$('#destList'),ql=$('#qrList');
    const dests=floor().rooms.filter(r=>r._dest);
    dl.innerHTML=dests.length?'':'<div class="empty">'+__t('Aucune destination')+'</div>';
    dests.forEach(r=>{
        const d=document.createElement('div');d.className='item';
        d.innerHTML=`<span class="tag">${r._dest.category}</span> ${r._dest.label||r.name||__t('(sans nom)')} <span class="x">×</span>`;
        d.querySelector('.x').onclick=ev=>{ev.stopPropagation();delete r._dest;render();};
        d.onclick=ev=>{if(!ev.target.classList.contains('x'))select('room',r._id);};
        dl.appendChild(d);
    });
    const qrs=state.qrcodes.filter(q=>q.floorIndex===activeFloor);
    ql.innerHTML=qrs.length?'':'<div class="empty">'+__t('Aucun QR')+'</div>';
    qrs.forEach(q=>{
        const d=document.createElement('div');d.className='item';
        d.innerHTML=`<span class="tag">${fmt(mX(q.pos_x))} ; ${fmt(mY(q.pos_y))} m</span> ${q.label} <span class="x">×</span>`;
        d.querySelector('.x').onclick=ev=>{ev.stopPropagation();state.qrcodes=state.qrcodes.filter(x=>x._id!==q._id);if(sel&&sel.id===q._id)select(null);else render();};
        d.onclick=ev=>{if(!ev.target.classList.contains('x'))select('qr',q._id);};
        ql.appendChild(d);
    });
}

function renderFloors(){
    const list=$('#floorList');list.innerHTML='';
    state.floors.forEach((f,i)=>{
        const row=document.createElement('div');
        row.className='floor-row'+(i===activeFloor?' active':'');
        row.innerHTML=`<span class="lvl">N${f.level}</span><span class="nm">${f.label||(__t('Niveau')+' '+f.level)}</span><span class="del">×</span>`;
        row.onclick=e=>{
            if(e.target.classList.contains('del')){
                if(state.floors.length<=1){toast(__t('Au moins un étage requis'));return;}
                if(!confirm(__t('Supprimer cet étage ?')))return;
                state.qrcodes=state.qrcodes.filter(q=>q.floorIndex!==i).map(q=>({...q,floorIndex:q.floorIndex>i?q.floorIndex-1:q.floorIndex}));
                state.floors.splice(i,1);
                if(activeFloor>=state.floors.length)activeFloor=state.floors.length-1;
                select(null);renderFloors();render();updateFloorPill();
            }else{activeFloor=i;select(null);renderFloors();render();updateFloorPill();}
        };
        row.querySelector('.nm').addEventListener('dblclick',()=>{
            const nv=prompt(__t('Nom de l\'étage'),f.label);if(nv!==null){f.label=nv;renderFloors();updateFloorPill();}
            if(nv!==null){const ne=prompt(__t('Nom de l\'étage en anglais (vide = nom français)'),f.label_en||'');if(ne!==null)f.label_en=ne;}
        });
        list.appendChild(row);
    });
}
function updateFloorPill(){$('#floorPill').textContent=floor().label||(__t('Niveau')+' '+floor().level);}

$('#addFloorBtn').onclick=()=>{
    const lvl=Math.max(...state.floors.map(f=>f.level),-1)+1;
    // Le nouvel étage reprend le contour de l'étage affiché
    state.floors.push({level:lvl,label:'Niveau '+lvl,rooms:[],outline:floor().outline?floor().outline.map(p=>({...p})):undefined});
    activeFloor=state.floors.length-1;select(null);renderFloors();render();updateFloorPill();
};

$('#addLiftBtn').onclick=()=>{
    const lift={name:'Ascenseurs',zone:'conn',x:pX(bw()/2-1.5),y:pY(bd()/2-1.5),w:pX(3),h:pY(3)};
    state.floors.forEach(f=>{
        if(f.rooms.some(r=>typeOf(r)==='conn'&&Math.abs(r.x-lift.x)<2&&Math.abs(r.y-lift.y)<2))return;
        f.rooms.push({_id:uid(),id:'F'+f.level+'ASC',...lift});
    });
    toast(__t('Ascenseur ajouté à tous les étages'));render();
};

function setTool(t){
    if(t!=='poly'&&t!=='outlinedraw')polyPts=[];
    if(t==='outline'||t==='outlinedraw')sel=null;else oSel=null;
    if(t!=='calib')calibPts=[];
    tool=t;
    svg.setAttribute('class','editor t-'+t);
    $('#calibBtn').classList.toggle('on',t==='calib');$('#bgMoveBtn').classList.toggle('on',t==='bgmove');
    document.querySelectorAll('.tool').forEach(b=>b.classList.toggle('active',b.dataset.tool===t||(t==='outlinedraw'&&b.dataset.tool==='outline')));
    const hints={outline:__t('Glissez un coin pour le déplacer, ou le rond d\'un côté pour ajouter un coin. Cliquez ce rond pour arrondir le côté.'),outlinedraw:__t('Cliquez chaque coin du bâtiment. Cliquez le premier coin (ou Entrée) pour terminer, Échap pour annuler.'),select:__t('Glissez une pièce pour la déplacer, ou le vide pour déplacer la carte. Molette ou deux doigts : zoom.'),hand:__t('Glissez pour déplacer la carte. Molette ou deux doigts : zoom.'),calib:__t('Cliquez les deux extrémités d\'une longueur que vous connaissez (un couloir, une façade).'),bgmove:__t('Glissez l\'image pour la placer sous le dessin.'),room:__t('Glissez sur le plan pour dessiner une pièce.'),qr:__t('Cliquez sur le plan pour poser un QR code.'),poly:__t('Cliquez pour ajouter des sommets. Double-clic (ou Entrée) pour terminer, Échap pour annuler.'),door:__t('Cliquez sur le bord de la pièce sélectionnée, là où se trouve son entrée.')};
    $('#stageHint').textContent=hints[t];
    draw();syncProps();
}
document.querySelectorAll('.tool').forEach(b=>b.onclick=()=>setTool(b.dataset.tool));
document.addEventListener('keydown',e=>{
    if(/input|textarea|select/i.test(e.target.tagName))return;
    if(document.querySelector('.overlay.show'))return;
    if(e.ctrlKey||e.metaKey){
        const k=e.key.toLowerCase();
        if(k==='z'){e.preventDefault();e.shiftKey?redo():undo();}
        else if(k==='y'){e.preventDefault();redo();}
        return;                                   // Ctrl+R, Ctrl+V… ne changent pas d'outil
    }
    if(e.key===' '){e.preventDefault();spaceDown=true;svg.classList.add('t-hand');return;}
    if(e.key==='0')fitView();if(e.key==='+'||e.key==='=')zoomBtn(1.3);if(e.key==='-')zoomBtn(1/1.3);
    if(e.key==='h')setTool('hand');if(e.key==='m')$('#walkBtn').click();
    if(tool==='outline'&&oSel&&(e.key==='Delete'||e.key==='Backspace')){e.preventDefault();$('#oDelBtn').click();return;}
    if(e.key==='Escape'&&!isPoly()){setTool('select');return;}
    if(isPoly()){
        if(e.key==='Enter'){finishPoly();return;}
        if(e.key==='Escape'){polyPts=[];setTool(tool==='outlinedraw'?'outline':'select');render();return;}
    }
    if(e.key==='v')setTool('select');if(e.key==='r')setTool('room');if(e.key==='c')setTool('outline');if(e.key==='p')setTool('poly');if(e.key==='q')setTool('qr');
    if((e.key==='Delete'||e.key==='Backspace')&&sel){
        if(sel.kind==='room')floor().rooms=floor().rooms.filter(x=>x._id!==sel.id);
        else state.qrcodes=state.qrcodes.filter(x=>x._id!==sel.id);
        select(null);
    }
    // Raccourcis superposition : [ = arrière, ] = avant
    if(e.key===']'&&sel&&sel.kind==='room')bringToFront();
    if(e.key==='['&&sel&&sel.kind==='room')sendToBack();
});
document.addEventListener('keyup',e=>{if(e.key===' '){spaceDown=false;if(tool!=='hand')svg.classList.remove('t-hand');}});
window.addEventListener('blur',()=>{spaceDown=false;if(tool!=='hand')svg.classList.remove('t-hand');});
$('#snapChk').onchange=e=>snap=e.target.checked;
$('#undoBtn').onclick=undo;$('#redoBtn').onclick=redo;
$('#zoomInBtn').onclick=()=>zoomBtn(1.3);$('#zoomOutBtn').onclick=()=>zoomBtn(1/1.3);$('#fitBtn').onclick=fitView;

// Le groupe est lu au moment de la saisie : loadFrom() remplace state.site et state.building
const bind=(id,group,key,num)=>{$('#'+id).addEventListener('input',()=>{state[group][key]=num?(+$('#'+id).value||0):$('#'+id).value;});};
bind('siteName','site','name');bind('siteAddr','site','address');
bind('siteLat','site','latitude');bind('siteLng','site','longitude');bind('siteDesc','site','description');
bind('bldName','building','name');
bind('bldH','building','floor_height_m',1);
// Largeur / profondeur : les pièces gardent leur taille réelle, sauf si « Étirer aussi les pièces » est coché
['bldW','bldD'].forEach(id=>{
    $('#'+id).addEventListener('change',()=>{
        const v=parseFloat($('#'+id).value),isW=id==='bldW';
        if(!(v>=1&&v<=5000)){pushDims();toast(__t('Indiquez une dimension entre 1 et 5000 m'));return;}
        if($('#stretchChk').checked){
            state.building[isW?'width_m':'depth_m']=v;updateViewBox();
        }else{
            const e=extents(false),need=isW?e.x1:e.y1;
            if(v<need-.005){pushDims();toast(__t('Le dessin occupe déjà :n m. Déplacez les pièces ou cochez « Étirer ».',{n:fmt(need)}));return;}
            // Le contour suit la nouvelle taille ; les pièces, elles, ne bougent pas
            const keep=state.floors.map(f=>f.outline&&f.outline.map(p=>({...p})));
            resizeBuilding(isW?v:bw(),isW?bd():v);
            state.floors.forEach((f,i)=>{if(keep[i])f.outline=keep[i];});
        }
        fitView();render();syncProps();
    });
});

function pushSiteToInputs(){
    $('#siteName').value=state.site.name;$('#siteAddr').value=state.site.address;
    $('#siteLat').value=state.site.latitude;$('#siteLng').value=state.site.longitude;
    $('#siteDesc').value=state.site.description;$('#bldName').value=state.building.name;
    pushDims();$('#bldH').value=state.building.floor_height_m;
}

$('#themeBtn').onclick=()=>{
    const cur=document.documentElement.getAttribute('data-theme')==='light'?'light':'dark';
    const next=cur==='light'?'dark':'light';
    document.documentElement.setAttribute('data-theme',next);
    try{localStorage.setItem('qrmap-theme',next);}catch(e){}
    render();
};
// Restaurer le thème choisi (partagé avec les autres vues via 'qrmap-theme')
(function(){let t='dark';try{t=localStorage.getItem('qrmap-theme')||'dark';}catch(e){}document.documentElement.setAttribute('data-theme',t);})();

function buildJSON(){
    return {
        site:{...state.site},
        building:{name:state.building.name,floors_count:state.floors.length,
            model_3d:{width_m:+state.building.width_m,depth_m:+state.building.depth_m,floor_height_m:+state.building.floor_height_m}},
        floors:state.floors.map(f=>({level:f.level,label:f.label,label_en:f.label_en||null,outline:f.outline||null,rooms:f.rooms.map(r=>{
            const o={id:r.id,name:r.name||'',x:r.x,y:r.y,w:r.w,h:r.h};
            if(r.name_en&&r.name_en.trim())o.name_en=r.name_en.trim();
            if(r.zone)o.zone=r.zone;
            if(r.shape&&r.shape!=='rect')o.shape=r.shape;
            if(r.shape==='poly'&&r.points)o.points=r.points;
            if(r.doors&&r.doors.length){
                o.doors=r.doors.map(d=>d.main?{x:d.x,y:d.y,main:true}:{x:d.x,y:d.y});
                const m=r.doors.find(d=>d.main)||r.doors[0];
                o.door={x:m.x,y:m.y};   // compatibilité avec l'ancien moteur
            }
            return o;
        })})),
        destinations:state.floors.flatMap(f=>f.rooms.filter(r=>r._dest).map((r,idx)=>({floor_level:f.level,room_id:r.id,label:r._dest.label||r.name||r.id,label_en:r._dest.label_en||null,category:r._dest.category,description:r._dest.description,description_en:r._dest.description_en||null,sort_order:idx+1,is_active:true}))),
        qrcodes:state.qrcodes.map(q=>({db_id:q.db_id||null,floor_level:state.floors[q.floorIndex].level,label:q.label,label_en:q.label_en||null,pos_x:q.pos_x,pos_y:q.pos_y})),
    };
}

function php(v){return String(v).replace(/\\/g,'\\\\').replace(/'/g,"\\'");}
function buildPHP(){
    const cls=(state.site.name||'Generated').replace(/[^a-zA-Z0-9]/g,'')+'Seeder';
    let s=`<?php\n\nnamespace Database\\Seeders;\n\nuse App\\Models\\Destination;\nuse App\\Models\\Site;\nuse App\\Services\\QrCodeService;\nuse Illuminate\\Database\\Seeder;\nuse Illuminate\\Support\\Facades\\Storage;\n\nclass ${cls} extends Seeder\n{\n    public function run(): void\n    {\n        Storage::disk('public')->makeDirectory('qrcodes');\n        $service = app(QrCodeService::class);\n\n`;
    s+=`        $site = Site::create([\n            'name'        => '${php(state.site.name)}',\n            'address'     => '${php(state.site.address)}',\n            'latitude'    => ${state.site.latitude||'null'},\n            'longitude'   => ${state.site.longitude||'null'},\n            'description' => '${php(state.site.description)}',\n        ]);\n\n`;
    s+=`        $building = $site->buildings()->create([\n            'name'         => '${php(state.building.name)}',\n            'floors_count' => ${state.floors.length},\n            'model_3d'     => ['width_m' => ${+state.building.width_m}, 'depth_m' => ${+state.building.depth_m}, 'floor_height_m' => ${+state.building.floor_height_m}],\n        ]);\n\n`;
    state.floors.forEach((f,i)=>{
        s+=`        $floor${i} = $building->floors()->create([\n            'level' => ${f.level},\n            'label' => '${php(f.label)}',\n${f.outline?`            'outline' => json_decode('${JSON.stringify(f.outline)}', true),\n`:''}            'rooms' => [\n`;
        f.rooms.forEach(r=>{
            let extra='';
            if(r.shape&&r.shape!=='rect')extra+=",'shape'=>'"+r.shape+"'";
            if(r.shape==='poly'&&r.points)extra+=",'points'=>"+JSON.stringify(r.points);
            if(r.doors&&r.doors.length)extra+=",'doors'=>["+r.doors.map(d=>"['x'=>"+d.x+",'y'=>"+d.y+(d.main?",'main'=>true":"")+"]").join(',')+"]";
            s+=`                ['id'=>'${php(r.id)}','name'=>'${php(r.name||'')}','x'=>${r.x},'y'=>${r.y},'w'=>${r.w},'h'=>${r.h}${extra}],\n`;
        });
        s+=`            ],\n        ]);\n\n`;
    });
    const dests=[];
    state.floors.forEach((f,fi)=>f.rooms.filter(r=>r._dest).forEach(r=>dests.push({fi,r})));
    if(dests.length){
        s+=`        $destData = [\n`;
        dests.forEach((d,idx)=>{s+=`            [$floor${d.fi}, '${php(d.r.id)}', '${php(d.r._dest.label||d.r.name||d.r.id)}', '${php(d.r._dest.category)}', '${php(d.r._dest.description)}', ${idx+1}],\n`;});
        s+=`        ];\n\n        foreach ($destData as [$floor, $roomId, $label, $cat, $desc, $order]) {\n            $floor->destinations()->create([\n                'room_id'=>$roomId,'label'=>$label,'category'=>$cat,'description'=>$desc,'sort_order'=>$order,'is_active'=>true,\n            ]);\n        }\n\n`;
    }
    if(state.qrcodes.length){
        s+=`        $qrPlacements = [\n`;
        state.qrcodes.forEach(q=>{s+=`            ['floor'=>$floor${q.floorIndex}, 'label'=>'${php(q.label)}', 'pos_x'=>${q.pos_x}, 'pos_y'=>${q.pos_y}],\n`;});
        s+=`        ];\n\n        foreach ($qrPlacements as $p) {\n            $service->generate([\n                'site_id'=>$site->id,'building_id'=>$building->id,'floor_id'=>$p['floor']->id,\n                'location_label'=>$p['label'],'pos_x'=>$p['pos_x'],'pos_y'=>$p['pos_y'],\n            ]);\n        }\n\n`;
    }
    s+=`        $this->command->info('✓ ${php(state.site.name)} — '.$building->floors()->count().' étages.');\n    }\n}\n`;
    return s;
}

let modalMode='json';
function openExport(){$('#overlay').classList.add('show');showExport(modalMode);}
function showExport(m){
    modalMode=m;
    document.querySelectorAll('.mtab').forEach(b=>b.classList.toggle('active',b.dataset.mt===m));
    $('#codeOut').textContent=m==='json'?JSON.stringify(buildJSON(),null,2):buildPHP();
}
$('#exportBtn').onclick=openExport;
$('#modalClose').onclick=()=>$('#overlay').classList.remove('show');
document.querySelectorAll('.mtab').forEach(b=>b.onclick=()=>showExport(b.dataset.mt));
$('#copyBtn').onclick=()=>{navigator.clipboard.writeText($('#codeOut').textContent).then(()=>toast(__t('Copié')));};
$('#downloadBtn').onclick=()=>{
    const isJson=modalMode==='json';
    const base=(state.site.name||'qrmap').replace(/[^a-z0-9]/gi,'_');
    const fn=isJson?base+'.json':(state.site.name||'Generated').replace(/[^a-zA-Z0-9]/g,'')+'Seeder.php';
    const blob=new Blob([$('#codeOut').textContent],{type:'text/plain'});
    const a=document.createElement('a');a.href=URL.createObjectURL(blob);a.download=fn;a.click();toast(__t('Téléchargé'));
};

$('#importBtn').onclick=()=>$('#importOverlay').classList.add('show');
$('#importClose').onclick=$('#importCancel').onclick=()=>$('#importOverlay').classList.remove('show');
$('#importApply').onclick=()=>{
    try{loadFrom(JSON.parse($('#importText').value));$('#importOverlay').classList.remove('show');toast(__t('Plan chargé'));}
    catch(err){toast(__t('JSON invalide'));}
};
function loadFrom(data){
    state.site={name:'',address:'',latitude:'',longitude:'',description:'',...(data.site||{})};
    const m=(data.building&&data.building.model_3d)||{};
    state.building={name:(data.building&&data.building.name)||'',width_m:m.width_m||40,depth_m:m.depth_m||25,floor_height_m:m.floor_height_m||3.3};
    state.floors=(data.floors||[]).map(f=>({level:f.level,label:f.label,label_en:f.label_en||'',outline:QRMapOutline.valid(f.outline)?f.outline.map(p=>mapPt(p,Number,Number)):undefined,rooms:(f.rooms||[]).map(r=>({_id:uid(),zone:r.zone||undefined,id:r.id,name:r.name||'',name_en:r.name_en||'',x:r.x,y:r.y,w:r.w,h:r.h,shape:r.shape||'rect',points:r.points||undefined,doors:loadDoors(r)}))}));
    if(!state.floors.length)state.floors=[{level:0,label:'Rez-de-chaussée',rooms:[]}];
    (data.destinations||[]).forEach(d=>{
        const f=state.floors.find(fl=>fl.level===d.floor_level);if(!f)return;
        const r=f.rooms.find(rr=>rr.id===d.room_id);if(!r)return;
        r._dest={label:d.label,label_en:d.label_en||'',category:d.category||'service',description:d.description||'',description_en:d.description_en||''};
    });
    state.qrcodes=(data.qrcodes||[]).map(q=>{
        const fi=state.floors.findIndex(fl=>fl.level===q.floor_level);
        return {_id:uid(),db_id:q.db_id||null,floorIndex:fi<0?0:fi,label:q.label,label_en:q.label_en||'',pos_x:q.pos_x,pos_y:q.pos_y};
    });
    activeFloor=0;sel=null;
    Object.keys(bgByFloor).forEach(k=>delete bgByFloor[k]);
    pushSiteToInputs();updateViewBox();resetPathT();renderFloors();updateFloorPill();fitView();render();syncProps();resetHistory();
}

// ===== Sauvegarde serveur =====
let siteId = window.__SITE_ID__ || null;

function validateBeforeSave(){
    if(!state.site.name.trim()){toast(__t('Renseignez le nom du site'));return false;}
    if(!state.building.name.trim()){toast(__t('Renseignez le nom du bâtiment'));return false;}
    if(state.floors.every(f=>f.rooms.length===0)){toast(__t('Dessinez au moins une pièce'));return false;}
    return true;
}

async function saveToServer(){
    if(!validateBeforeSave())return;
    const btn=$('#saveBtn');btn.disabled=true;const prev=btn.textContent;btn.textContent=__t('Enregistrement…');
    const payload=buildJSON();
    const token=document.querySelector('meta[name="csrf-token"]').content;
    const isUpdate=!!siteId;
    if(isUpdate&&(pathT.ax!==1||pathT.ay!==1||pathT.bx||pathT.by))payload.paths_transform=pathT;
    const url=isUpdate?`${window.__URLS__.update}/${siteId}`:window.__URLS__.store;
    try{
        const res=await fetch(url,{
            method:isUpdate?'PUT':'POST',
            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':token,'Accept':'application/json'},
            body:JSON.stringify(payload),
        });
        if(!res.ok){
            const err=await res.json().catch(()=>({}));
            throw new Error(err.message||('Erreur '+res.status));
        }
        const data=await res.json();
        if(data.site_id){siteId=data.site_id;}
        if(Array.isArray(data.qrcodes)){
            data.qrcodes.forEach(srv=>{
                const match=state.qrcodes.find(q=>q.floorIndex===state.floors.findIndex(f=>f.level===srv.floor_level)&&q.label===srv.label&&!q.db_id);
                if(match){match.db_id=srv.id;match.uuid=srv.uuid;}
            });
        }
        // Les QR ont maintenant leur identifiant : revenir avant ce point les créerait en double
        resetPathT();resetHistory();
        toast(isUpdate?__t('Plan mis à jour'):__t('Plan enregistré ✓'));
    }catch(e){
        toast(__t('Échec :')+' '+e.message);
    }finally{
        btn.disabled=false;btn.textContent=prev;
    }
}
$('#saveBtn').onclick=saveToServer;

// ═════════ Contour du bâtiment ═════════
const OL=QRMapOutline;
const rectOutline=()=>[{x:0,y:0},{x:100,y:0},{x:100,y:100},{x:0,y:100}];
const curOutline=()=>floor().outline||rectOutline();                  // rectangle par défaut tant qu'on n'a rien modifié
function ownOutline(){return floor().outline||(floor().outline=rectOutline());}
const mm=p=>({x:mX(p.x),y:mY(p.y)});                                  // coin en mètres
function edgeInfo(o,i){
    const a=mm(o[i]),b=mm(o[(i+1)%o.length]),c=OL.curved(o[i])?{x:mX(o[i].cx),y:mY(o[i].cy)}:null;
    const mid=c?{x:(a.x+2*c.x+b.x)/4,y:(a.y+2*c.y+b.y)/4}:{x:(a.x+b.x)/2,y:(a.y+b.y)/2};
    const L=Math.hypot(b.x-a.x,b.y-a.y)||.001;
    let area=0;o.forEach((p,k)=>{const q=o[(k+1)%o.length];area+=mX(p.x)*mY(q.y)-mX(q.x)*mY(p.y);});
    const s=area>0?1:-1;                                              // normale vers l'extérieur
    let len=L;
    if(c){len=0;let q=a;for(let k=1;k<=16;k++){const t=k/16,u=1-t,n={x:u*u*a.x+2*u*t*c.x+t*t*b.x,y:u*u*a.y+2*u*t*c.y+t*t*b.y};len+=Math.hypot(n.x-q.x,n.y-q.y);q=n;}}
    return {a,b,c,mid,L,len,nx:s*(b.y-a.y)/L,ny:-s*(b.x-a.x)/L};
}
function drawOutlineHandles(){
    const o=curOutline(),u=view.u;
    if(!floor().outline)add('path',{class:'wall',d:OL.path(o,pxX,pxY)});
    o.forEach((p,i)=>{
        const e=edgeInfo(o,i),mx=e.mid.x*S,my=e.mid.y*S,on=oSel&&oSel.t==='e'&&oSel.i===i;
        if(e.len*S/u>46)add('text',{class:'olen',x:mx+e.nx*20*u,y:my+e.ny*16*u,'font-size':11*u}).textContent=fmt(e.len)+' m';
        const c=add('circle',{class:'oh e'+(on?' on':''),cx:mx,cy:my,r:(on?7:5.5)*u,'data-t':'e','data-i':i});
        add('title',{},c).textContent=e.c?__t('Glissez pour changer la courbe'):__t('Glissez pour ajouter un coin');
    });
    o.forEach((p,i)=>{
        const on=oSel&&oSel.t==='v'&&oSel.i===i,k=on?13:11;
        add('rect',{class:'oh v'+(on?' on':''),x:pxX(p.x)-k/2*u,y:pxY(p.y)-k/2*u,width:k*u,height:k*u,rx:2*u,'data-t':'v','data-i':i});
    });
}
function outlineDown(e){
    const h=e.target.closest('.oh');if(!h)return;
    oSel={t:h.dataset.t,i:+h.dataset.i};
    drag={mode:'outline',t:oSel.t,i:oSel.i,sx:e.clientX,sy:e.clientY,moved:false,started:false};
    draw();syncProps();
}
function outlineMove(mx,my){
    const o=ownOutline();
    if(drag.t==='e'){
        if(OL.curved(o[drag.i])){                                     // la courbe passe sous le doigt
            const e=edgeInfo(o,drag.i);
            o[drag.i].cx=pX(2*mx-(e.a.x+e.b.x)/2);o[drag.i].cy=pY(2*my-(e.a.y+e.b.y)/2);return;
        }
        o.splice(drag.i+1,0,{x:pX(mx),y:pY(my)});                     // côté droit : un coin de plus
        drag.t='v';drag.i++;oSel={t:'v',i:drag.i};
    }
    const p=o[drag.i],nx=pX(snapM(mx,'x',p)),ny=pY(snapM(my,'y',p)),dx=(nx-p.x)/2,dy=(ny-p.y)/2;
    const prev=o[(drag.i+o.length-1)%o.length];
    [p,prev].forEach(c=>{if(OL.curved(c)){c.cx=q4(c.cx+dx);c.cy=q4(c.cy+dy);}});   // les courbes voisines suivent
    p.x=nx;p.y=ny;
}
// Deux côtés qui se croisent : le contour n'a plus d'intérieur clair
function crosses(o){
    const P=OL.flatten(o,8),n=P.length,cr=(a,b,c)=>(b[0]-a[0])*(c[1]-a[1])-(b[1]-a[1])*(c[0]-a[0]);
    for(let i=0;i<n;i++)for(let j=i+2;j<n;j++){
        if(i===0&&j===n-1)continue;
        const a=P[i],b=P[(i+1)%n],c=P[j],d=P[(j+1)%n];
        if(cr(a,b,c)*cr(a,b,d)<0&&cr(c,d,a)*cr(c,d,b)<0)return true;
    }
    return false;
}
function warnCross(){if(floor().outline&&crosses(floor().outline))toast(__t('Attention : deux côtés du contour se croisent'));}
function finishOutline(pts){
    if(pts.length<3){setTool('outline');render();if(pts.length)toast(__t('Il faut au moins trois coins'));return;}
    floor().outline=pts.map(([x,y])=>({x,y}));
    oSel=null;growToFit();setTool('outline');render();warnCross();
}
const SHAPES={
    rect:[[0,0],[1,0],[1,1],[0,1]],
    L:[[0,0],[.4,0],[.4,.6],[1,.6],[1,1],[0,1]],
    U:[[0,0],[.3,0],[.3,.6],[.7,.6],[.7,0],[1,0],[1,1],[0,1]],
    T:[[0,0],[1,0],[1,.4],[.65,.4],[.65,1],[.35,1],[.35,.4],[0,.4]],
};
/** Cadre du contour actuel, en mètres. */
function outlineBox(){
    const P=OL.flatten(curOutline()).map(([x,y])=>[mX(x),mY(y)]),X=P.map(p=>p[0]),Y=P.map(p=>p[1]);
    const x=Math.min(...X),y=Math.min(...Y);return {x,y,w:Math.max(...X)-x,h:Math.max(...Y)-y};
}
function setShape(name){
    const b=outlineBox(),half=v=>Math.round(v*2)/2;                   // coins sur la grille de 0,5 m
    if(name==='round'){
        // Ovale : 8 coins reliés par des courbes
        const T=Math.PI/4,R=1/Math.cos(T/2),at=(a,r)=>({x:pX(b.x+b.w/2*(1+r*Math.cos(a))),y:pY(b.y+b.h/2*(1+r*Math.sin(a)))});
        floor().outline=[...Array(8)].map((_,i)=>{const p=at(i*T,1),c=at((i+.5)*T,R);return {...p,cx:c.x,cy:c.y};});
    }else{
        const pos=(o,size,f)=>f===0?o:f===1?o+size:o+half(size*f);
        floor().outline=SHAPES[name].map(([fx,fy])=>({x:pX(pos(b.x,b.w,fx)),y:pY(pos(b.y,b.h,fy))}));
    }
    oSel=null;growToFit();render();syncProps();
}
document.querySelectorAll('#shapeBtns .btn').forEach(b=>b.onclick=()=>{setTool('outline');setShape(b.dataset.shape);});
// Pivoter d'un quart de tour ou retourner, dans le même cadre
function remap(f){
    const b=outlineBox();
    const g=(x,y)=>{const [u,v]=f((mX(x)-b.x)/b.w,(mY(y)-b.y)/b.h);return {x:pX(b.x+u*b.w),y:pY(b.y+v*b.h)};};
    floor().outline=curOutline().map(p=>{const q=g(p.x,p.y);if(OL.curved(p)){const c=g(p.cx,p.cy);q.cx=c.x;q.cy=c.y;}return q;});
    oSel=null;render();syncProps();
}
$('#oRotBtn').onclick=()=>remap((u,v)=>[1-v,u]);
$('#oMirBtn').onclick=()=>remap((u,v)=>[1-u,v]);
$('#oDrawBtn').onclick=()=>setTool('outlinedraw');
$('#oAllBtn').onclick=()=>{
    const o=ownOutline();state.floors.forEach(f=>{if(f!==floor())f.outline=o.map(p=>({...p}));});
    growToFit();render();toast(__t('Contour appliqué aux :n étages',{n:state.floors.length}));
};
$('#oClearBtn').onclick=()=>{delete floor().outline;oSel=null;render();syncProps();};
$('#oCurveBtn').onclick=()=>{
    if(!oSel||oSel.t!=='e')return;
    const o=ownOutline(),p=o[oSel.i];
    if(OL.curved(p)){delete p.cx;delete p.cy;}
    else{const e=edgeInfo(o,oSel.i);p.cx=pX(e.mid.x+e.nx*e.L*.4);p.cy=pY(e.mid.y+e.ny*e.L*.4);}
    growToFit();render();syncProps();
};
$('#oDelBtn').onclick=()=>{
    if(!oSel||oSel.t!=='v')return;
    const o=ownOutline();
    if(o.length<=3){toast(__t('Il faut au moins trois coins'));return;}
    const i=oSel.i,prev=o[(i+o.length-1)%o.length];delete prev.cx;delete prev.cy;   // le nouveau côté est droit
    o.splice(i,1);oSel=null;growToFit();render();syncProps();
};
function syncOutline(){
    const o=curOutline(),e=oSel&&oSel.t==='e'&&oSel.i<o.length?edgeInfo(o,oSel.i):null,v=oSel&&oSel.t==='v'?o[oSel.i]:null;
    $('#oInfo').textContent=e?__t('Côté de :n m',{n:fmt(e.len)}):v?__t('Coin à :x ; :y m',{x:fmt(mX(v.x)),y:fmt(mY(v.y))}):__t('Cliquez un coin ou un côté du contour.');
    $('#oCurveBtn').disabled=!e;$('#oCurveBtn').style.opacity=e?1:.4;
    $('#oCurveBtn').textContent=e&&e.c?__t('Redresser ce côté'):__t('Arrondir ce côté');
    $('#oDelBtn').disabled=!v;$('#oDelBtn').style.opacity=v?1:.4;
    $('#oAllBtn').style.display=state.floors.length>1?'':'none';
    $('#oClearBtn').style.display=floor().outline?'':'none';
}

// ═════════ Portes ═════════
$('#doorPlaceBtn').onclick=()=>{if(!selRoom()){toast(__t('Sélectionnez une pièce'));return;}setTool('door');};
$('#doorClearBtn').onclick=()=>{const r=selRoom();if(!r)return;r.doors=[];render();syncProps();};
// Liste des portes : principale (sortie par défaut quand le QR est dans la pièce) / supprimer
function renderDoorList(r){
    const box=$('#doorList');box.innerHTML='';
    const ds=r.doors||[];
    ds.forEach((d,i)=>{
        const row=document.createElement('div');row.className='door-row';
        const lbl=document.createElement('span');lbl.textContent=`${__t('Porte')} ${i+1} · ${fmt(mX(d.x))} ; ${fmt(mY(d.y))} m`;
        const main=document.createElement('button');main.className='btn sm'+(d.main?' on':'');
        main.textContent=d.main?__t('★ Principale'):__t('☆ Principale');
        main.title='Sortie par défaut quand le QR code est dans cette pièce';
        main.onclick=()=>{const was=d.main;ds.forEach(o=>o.main=false);d.main=!was;render();syncProps();};
        const del=document.createElement('button');del.className='btn sm';del.textContent='✕';del.title=__t('Retirer cette porte');
        del.onclick=()=>{ds.splice(i,1);render();syncProps();};
        row.append(lbl,main,del);box.appendChild(row);
    });
    const m=ds.find(d=>d.main);
    $('#doorInfo').textContent=!ds.length
        ?__t('Aucune porte : la navigation vise le centre.')
        :__t('Arrivée : la porte la plus proche du visiteur. ')+(m
            ?__t('Départ depuis cette pièce : sortie par la porte principale (★).')
            :(ds.length>1?__t('Départ depuis cette pièce : sortie par la porte la plus favorable. Marquez une porte ★ pour l\'imposer.'):''));
}

// ═════════ Plan importé en fond (calque de correction) ═════════
// Gardé en mémoire uniquement (non enregistré), un par étage.
function drawBgPlan(){
    const bg=bgByFloor[activeFloor];
    $('#bgToggle').style.display=$('#bgMoveBtn').style.display=bg?'':'none';
    if(!bg||!$('#bgChk').checked)return;
    add('image',{class:'bg-plan',href:bg.url,x:pxX(bg.x),y:pxY(bg.y),width:pxX(bg.w),height:pxY(bg.h),preserveAspectRatio:'none',opacity:.45});
}
$('#bgChk').onchange=render;

// Photo ou PDF affiché sous le dessin, sans passer par l'IA
$('#bgBtn').onclick=()=>$('#bgFile').click();
$('#bgFile').onchange=async e=>{
    const f=e.target.files[0];e.target.value='';if(!f)return;
    if(f.size>25*1024*1024){toast(__t('Fichier trop lourd (25 Mo max)'));return;}
    toast(__t('Préparation de l\'image…'));
    try{
        const url=await fileToImage(f),img=new Image();
        await new Promise((ok,ko)=>{img.onload=ok;img.onerror=ko;img.src=url;});
        const ratio=img.naturalHeight/img.naturalWidth;
        const empty=!state.qrcodes.length&&state.floors.every(x=>!x.rooms.length)&&!Object.keys(bgByFloor).length;
        if(empty){state.building.depth_m=r2(bw()*ratio);updateViewBox();pushDims();}   // plan vierge : le cadre prend la forme de l'image
        const w=Math.min(bw(),bd()/ratio),h=w*ratio;
        bgByFloor[activeFloor]={url,x:pX((bw()-w)/2),y:pY((bd()-h)/2),w:pX(w),h:pY(h)};
        $('#bgChk').checked=true;fitView();render();setTool('calib');
        toast(__t('Image placée. Réglez maintenant l\'échelle.'));
    }catch(err){toast(__t('Image illisible'));}
};
$('#bgMoveBtn').onclick=()=>setTool(tool==='bgmove'?'select':'bgmove');

// ═════════ Régler l'échelle : deux points + distance réelle ═════════
$('#calibBtn').onclick=()=>setTool(tool==='calib'?'select':'calib');
const calibLen=()=>Math.hypot(calibPts[0].x-calibPts[1].x,calibPts[0].y-calibPts[1].y)/S;
function addCalibPoint(p){
    if(calibPts.length>=2)calibPts=[];
    calibPts.push(p);draw();
    if(calibPts.length<2)return;
    if(calibLen()<.05){calibPts.pop();draw();return;}
    const hasBg=!!bgByFloor[activeFloor]&&$('#bgChk').checked,drawn=state.floors.some(f=>f.rooms.length)||state.qrcodes.length;
    $('#calibScope').style.display=hasBg&&drawn?'':'none';
    document.querySelector(`input[name=calibScope][value=${hasBg&&drawn?'bg':'all'}]`).checked=true;
    $('#calibNow').textContent=__t('Sur le plan, cette longueur mesure actuellement :n m.',{n:fmt(calibLen())});
    $('#calibDist').value='';$('#calibOverlay').classList.add('show');$('#calibDist').focus();
}
function drawCalib(){
    if(!calibPts.length)return;
    if(calibPts.length===2)add('line',{x1:calibPts[0].x,y1:calibPts[0].y,x2:calibPts[1].x,y2:calibPts[1].y,stroke:'var(--warn)','stroke-width':2.5,'pointer-events':'none'});
    calibPts.forEach(p=>add('circle',{cx:p.x,cy:p.y,r:5*view.u,fill:'var(--warn)',stroke:'var(--bg2)','stroke-width':1.5,'pointer-events':'none'}));
}
function closeCalib(){$('#calibOverlay').classList.remove('show');setTool('select');}
$('#calibCancel').onclick=closeCalib;
$('#calibForm').onsubmit=e=>{
    e.preventDefault();
    const real=parseFloat($('#calibDist').value),k=real/calibLen();
    if(!(real>0))return;
    if(document.querySelector('input[name=calibScope]:checked').value==='bg'){
        const b=bgByFloor[activeFloor],x=pcX(calibPts[0].x),y=pcY(calibPts[0].y);
        b.x=x+(b.x-x)*k;b.y=y+(b.y-y)*k;b.w*=k;b.h*=k;
        toast(__t('Image mise à l\'échelle'));
    }else{
        const nw=bw()*k,nd=bd()*k;
        if(nw<1||nd<1||nw>5000||nd>5000){toast(__t('Cette distance donnerait un bâtiment de :w × :d m. Vérifiez-la.',{w:fmt(nw),d:fmt(nd)}));return;}
        // Tout change d'échelle ensemble : les % restent valables, donc les tracés aussi
        state.building.width_m=Math.round(nw*1000)/1000;state.building.depth_m=Math.round(nd*1000)/1000;
        updateViewBox();pushDims();fitView();
        toast(__t('Échelle réglée : bâtiment de :w × :d m',{w:fmt(bw()),d:fmt(bd())}));
    }
    closeCalib();render();syncProps();
};

// ═════════ Lecture de plan par l'IA ═════════
let visionImage=null;
const PDFJS='https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/';

function loadScript(src){return new Promise((ok,ko)=>{const s=document.createElement('script');s.src=src;s.onload=ok;s.onerror=()=>ko(new Error('Chargement impossible : '+src));document.head.appendChild(s);});}

// Image réduite (côté max 2000 px, JPEG) : envoi plus rapide, lecture suffisante
function canvasToJpeg(c){
    const k=Math.min(1,2000/Math.max(c.width,c.height));
    if(k===1)return c.toDataURL('image/jpeg',0.85);
    const o=document.createElement('canvas');o.width=Math.round(c.width*k);o.height=Math.round(c.height*k);
    const g=o.getContext('2d');g.fillStyle='#fff';g.fillRect(0,0,o.width,o.height);g.drawImage(c,0,0,o.width,o.height);
    return o.toDataURL('image/jpeg',0.85);
}
async function fileToImage(file){
    if(file.type==='application/pdf'){
        if(!window.pdfjsLib){await loadScript(PDFJS+'pdf.min.js');pdfjsLib.GlobalWorkerOptions.workerSrc=PDFJS+'pdf.worker.min.js';}
        const pdf=await pdfjsLib.getDocument({data:await file.arrayBuffer()}).promise;
        const page=await pdf.getPage(1);
        const v1=page.getViewport({scale:1});
        const vp=page.getViewport({scale:Math.min(4,2000/Math.max(v1.width,v1.height))});
        const c=document.createElement('canvas');c.width=vp.width;c.height=vp.height;
        const g=c.getContext('2d');g.fillStyle='#fff';g.fillRect(0,0,c.width,c.height);
        await page.render({canvasContext:g,viewport:vp}).promise;
        return canvasToJpeg(c);
    }
    const url=URL.createObjectURL(file);
    try{
        const img=await new Promise((ok,ko)=>{const i=new Image();i.onload=()=>ok(i);i.onerror=()=>ko(new Error('Image illisible'));i.src=url;});
        const c=document.createElement('canvas');c.width=img.naturalWidth;c.height=img.naturalHeight;
        const g=c.getContext('2d');g.fillStyle='#fff';g.fillRect(0,0,c.width,c.height);g.drawImage(img,0,0);
        return canvasToJpeg(c);
    }finally{URL.revokeObjectURL(url);}
}

function openVision(){
    visionImage=null;$('#visionFile').value='';$('#visionPreview').style.display='none';
    $('#visionDropTxt').textContent=__t('Choisir une image ou un PDF (1re page)');
    $('#visionStatus').textContent='';$('#visionWarn').innerHTML='';$('#visionRun').disabled=true;
    $('#visionOverlay').classList.add('show');
}
function closeVision(){$('#visionOverlay').classList.remove('show');}
$('#visionBtn').onclick=openVision;

// ═════════ Compléter français ⇄ anglais par l'IA ═════════
// Chaque nom peut être saisi en français OU en anglais (clients francophones et anglophones).
// - champ principal rempli, champ anglais vide : l'IA détecte la langue ;
//     saisi en français → elle remplit l'anglais ;
//     saisi en anglais  → l'anglais passe dans le champ anglais et le champ principal reçoit le français ;
// - seul le champ anglais est rempli : le champ principal reçoit le français.
// Ne touche jamais une paire déjà complète. Rien n'est enregistré : l'admin relit puis clique sur « Enregistrer ».
function collectToTranslate(){
    const items=[], apply={};
    // get/set : accès au texte principal (français) et au texte anglais d'un même nom
    const pair=(getMain,setMain,getEn,setEn)=>{
        const m=(getMain()||'').trim(), e=(getEn()||'').trim();
        if(m&&e)return;                       // déjà complet
        const text=m||e;if(!text)return;
        const k='t'+items.length;items.push({key:k,text});
        apply[k]=r=>{
            if(!m){setMain(r.fr);return 'fr';}          // seul l'anglais était saisi
            if(r.lang==='en'){setMain(r.fr);setEn(m);return 'swap';}
            setEn(r.en);return 'en';
        };
    };
    state.floors.forEach(f=>{
        pair(()=>f.label,v=>f.label=v,()=>f.label_en,v=>f.label_en=v);
        f.rooms.forEach(r=>{
            pair(()=>r.name,v=>r.name=v,()=>r.name_en,v=>r.name_en=v);
            if(r._dest){
                pair(()=>r._dest.label,v=>r._dest.label=v,()=>r._dest.label_en,v=>r._dest.label_en=v);
                pair(()=>r._dest.description,v=>r._dest.description=v,()=>r._dest.description_en,v=>r._dest.description_en=v);
            }
        });
    });
    state.qrcodes.forEach(q=>pair(()=>q.label,v=>q.label=v,()=>q.label_en,v=>q.label_en=v));
    return {items,apply};
}
async function translateAll(){
    const {items,apply}=collectToTranslate();
    if(!items.length){toast(__t('Tous les noms existent déjà en français et en anglais'));return;}
    const btn=$('#translateBtn');btn.disabled=true;const prev=btn.textContent;btn.textContent=__t('Traduction…')+' ('+items.length+')';
    try{
        const res=await fetch(window.__URLS__.translate,{
            method:'POST',
            headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
            body:JSON.stringify({items,context:[state.site.name,state.building.name].filter(Boolean).join(' — ')}),
        });
        const data=await res.json().catch(()=>({}));
        if(!res.ok)throw new Error(data.message||('Erreur '+res.status));
        let toEn=0,toFr=0;
        Object.entries(data.translations||{}).forEach(([k,r])=>{
            if(!apply[k]||!r||typeof r!=='object')return;
            const how=apply[k](r);if(how==='en')toEn++;else toFr++;
        });
        syncProps();render();renderFloors();updateFloorPill();
        const parts=[];if(toEn)parts.push(__t(':n en anglais',{n:toEn}));if(toFr)parts.push(__t(':n en français',{n:toFr}));
        toast((parts.join(', ')||__t('Aucun texte'))+' — '+__t('relisez, puis cliquez sur Enregistrer'));
    }catch(e){toast(__t('Traduction impossible :')+' '+e.message);}
    finally{btn.disabled=false;btn.textContent=prev;}
}
$('#translateBtn').onclick=translateAll;
$('#visionClose').onclick=$('#visionCancel').onclick=closeVision;

$('#visionFile').onchange=async e=>{
    const f=e.target.files[0];if(!f)return;
    if(f.size>25*1024*1024){toast(__t('Fichier trop lourd (25 Mo max)'));return;}
    $('#visionStatus').textContent=__t('Préparation de l\'image…');$('#visionRun').disabled=true;
    try{
        visionImage=await fileToImage(f);
        $('#visionPreview').src=visionImage;$('#visionPreview').style.display='block';
        $('#visionDropTxt').textContent=f.name;
        $('#visionStatus').textContent=__t('Prêt. La lecture prend en général 20 à 60 secondes.');
        $('#visionRun').disabled=false;
    }catch(err){visionImage=null;$('#visionStatus').textContent=__t('Erreur :')+' '+err.message;}
};

$('#visionRun').onclick=async()=>{
    if(!visionImage)return;
    const mode=document.querySelector('input[name="visionMode"]:checked').value;
    if(mode==='replace'&&floor().rooms.length&&!confirm(__t('Remplacer les :n pièces de cet étage ?',{n:floor().rooms.length})))return;
    const btn=$('#visionRun');btn.disabled=true;
    $('#visionStatus').textContent=__t('Le modèle lit le plan…');$('#visionWarn').innerHTML='';
    try{
        const res=await fetch(window.__URLS__.vision,{
            method:'POST',
            headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
            body:JSON.stringify({image:visionImage,level:floor().level,hint:$('#visionHint').value||null}),
        });
        const data=await res.json().catch(()=>({}));
        if(!res.ok)throw new Error(data.message||('Erreur '+res.status));
        applyVision(data,mode);
    }catch(err){$('#visionStatus').textContent=__t('Échec :')+' '+err.message;}
    finally{btn.disabled=false;}
};

function applyVision(data,mode){
    const rooms=Array.isArray(data.rooms)?data.rooms:[];
    if(!rooms.length){
        $('#visionStatus').textContent=__t('Aucune pièce détectée.');
        $('#visionWarn').innerHTML=(data.warnings||[]).map(w=>'⚠ '+escHtml(w)).join('<br>');
        return;
    }
    if(mode==='replace'){
        const ids=new Set(floor().rooms.map(r=>r._id));
        floor().rooms=[];
        if(sel&&ids.has(sel.id))sel=null;
    }
    rooms.forEach(r=>{
        const room={_id:uid(),id:nextRoomId(),name:r.name||'',x:+r.x,y:+r.y,w:+r.w,h:+r.h,shape:'rect'};
        const ds=loadDoors(r);if(ds.length)room.doors=ds;
        floor().rooms.push(room);
    });
    // Dimensions réelles : seulement si le modèle a pu les lire (cotes, échelle)
    const b=data.building||{};
    if(b.width_m)state.building.width_m=b.width_m;
    if(b.depth_m)state.building.depth_m=b.depth_m;
    if(b.width_m||b.depth_m){pushSiteToInputs();updateViewBox();}
    // bbox = contour du bâtiment dans l'image (en %) : ce contour recouvre exactement le bâtiment
    const bb=data.bbox||{x:0,y:0,w:100,h:100};
    bgByFloor[activeFloor]={url:visionImage,x:-bb.x*100/bb.w,y:-bb.y*100/bb.h,w:1e4/bb.w,h:1e4/bb.h};
    $('#bgChk').checked=true;
    closeVision();fitView();render();syncProps();
    const warns=(data.warnings||[]).length;
    toast(__t(':n pièce(s) importée(s)',{n:rooms.length})+(warns?' — '+__t(':n point(s) à vérifier',{n:warns}):'')+'. '+__t('Corrigez en vous aidant du plan en fond.'));
    if(warns)setTimeout(()=>alertWarnings(data.warnings),400);
}
function alertWarnings(list){$('#stageHint').textContent=__t('À vérifier :')+' '+list.join(' · ');}
function escHtml(s){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}

updateViewBox();resetPathT();
if(window.__INITIAL__){
    try{ loadFrom(window.__INITIAL__); }catch(e){ console.error(e); }
}

renderFloors();updateFloorPill();fitView();render();syncProps();setTool('select');resetHistory();
new ResizeObserver(()=>draw()).observe(svg);
</script>
</body>
</html>