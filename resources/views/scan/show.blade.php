<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<meta name="robots" content="noindex">
@include('partials.favicon')
<title>{{ $qrcode->location_label }} — QRMap</title>
@include('partials.scan-i18n')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    :root{
        --bg:#0d0f14;--bg2:#13161e;--bg3:#1a1e28;--bg4:#222735;
        --border:rgba(255,255,255,.08);--border2:rgba(255,255,255,.14);
        --accent:#4fffb0;--accent-strong:#1fcf8a;--accent2:#4f9fff;--danger:#ff6f6f;
        --accent-soft:rgba(79,255,176,.10);--accent-soft2:rgba(79,255,176,.22);
        --text:#f0f2f5;--muted:#8892a4;
        --room:rgba(79,159,255,.10);--room-stroke:rgba(79,159,255,.40);
        --open:rgba(79,255,176,.07);--open-stroke:rgba(79,255,176,.30);
        --head:'Syne',sans-serif;--body:'DM Sans',sans-serif;color-scheme:dark;
    }
    :root[data-theme="light"]{
        --bg:#f3f5f9;--bg2:#fff;--bg3:#eef1f6;--bg4:#e7ebf2;
        --border:rgba(15,23,42,.08);--border2:rgba(15,23,42,.16);
        --accent:#16a34a;--accent-strong:#15803d;--accent2:#2563eb;--danger:#dc2626;
        --accent-soft:rgba(22,163,74,.08);--accent-soft2:rgba(22,163,74,.18);
        --text:#0f172a;--muted:#64748b;
        --room:rgba(37,99,235,.08);--room-stroke:rgba(37,99,235,.4);
        --open:rgba(22,163,74,.07);--open-stroke:rgba(22,163,74,.4);
        color-scheme:light;
    }
    html,body{overscroll-behavior-y:contain}
    body{background:var(--bg);color:var(--text);font-family:var(--body);min-height:100vh;min-height:100dvh;font-size:15px;-webkit-tap-highlight-color:transparent}
    .wrap{max-width:520px;margin:0 auto;min-height:100vh;min-height:100dvh;display:flex;flex-direction:column}

    /* Header */
    .hd{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--border);background:var(--bg2)}
    .logo{font-family:var(--head);font-weight:800;font-size:15px;color:var(--accent);display:flex;align-items:center;gap:8px}
    .logo::before{content:'';width:8px;height:8px;background:var(--accent);border-radius:2px;transform:rotate(45deg)}
    .tbtn{width:36px;height:36px;border-radius:10px;border:1px solid var(--border);background:var(--bg3);color:var(--text);display:flex;align-items:center;justify-content:center;cursor:pointer}
    .tbtn svg{width:17px;height:17px}
    .moon{display:block}.sun{display:none}
    .hd-actions{display:flex;gap:8px}
    .langbtn{width:auto;padding:0 11px;font-family:var(--body);font-weight:700;font-size:12px;letter-spacing:.06em}
    :root[data-theme="light"] .moon{display:none}:root[data-theme="light"] .sun{display:block}

    /* ===== A : ACCUEIL (destination d'abord) ===== */
    .home{flex:1;display:flex;flex-direction:column;padding:20px 18px}
    .here{display:flex;align-items:center;gap:10px;font-size:13px;color:var(--muted);margin-bottom:6px}
    .here .dot{width:9px;height:9px;border-radius:50%;background:var(--accent);box-shadow:0 0 0 4px var(--accent-soft);flex-shrink:0}
    .h1{font-family:var(--head);font-size:1.55rem;font-weight:700;line-height:1.15;margin-bottom:18px}
    .search{display:flex;align-items:center;gap:10px;background:var(--bg2);border:1px solid var(--border);border-radius:14px;padding:13px 15px;margin-bottom:18px}
    .search:focus-within{border-color:var(--accent)}
    .search svg{width:19px;height:19px;color:var(--muted);flex-shrink:0}
    .search input{flex:1;background:none;border:none;outline:none;color:var(--text);font-family:var(--body);font-size:15px}
    .search input::placeholder{color:var(--muted)}
    .chips{display:flex;gap:10px;overflow-x:auto;padding-bottom:6px;margin-bottom:22px;scrollbar-width:none}
    .chips::-webkit-scrollbar{display:none}
    .chip{display:flex;flex-direction:column;align-items:center;gap:6px;min-width:64px;cursor:pointer;background:none;border:none}
    .chip .ci{width:50px;height:50px;border-radius:15px;background:var(--bg3);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;transition:all .15s}
    .chip.on .ci{background:var(--accent-soft);border-color:var(--accent)}
    .chip .ci svg{width:22px;height:22px;color:var(--accent)}
    .chip span{font-size:11px;color:var(--muted)}
    .chip.on span{color:var(--accent-strong)}
    .grp{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin:8px 0 10px}
    .dest{display:flex;align-items:center;gap:13px;padding:13px 15px;background:var(--bg2);border:1px solid var(--border);border-radius:14px;margin-bottom:9px;cursor:pointer;transition:all .15s}
    .dest:active{transform:scale(.98)}
    .dest:hover{border-color:var(--accent-soft2)}
    .dest .di{width:40px;height:40px;border-radius:11px;background:var(--accent-soft);color:var(--accent2);display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0}
    .dest .dt{flex:1;min-width:0}
    .dest .dt .l{font-size:15px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .dest .dt .m{font-size:12px;color:var(--muted)}
    .dest .ch{color:var(--muted);font-size:18px;flex-shrink:0}
    .empty{text-align:center;color:var(--muted);font-size:14px;padding:2.5rem 1rem}

    /* ===== B : NAVIGATION (turn-by-turn) ===== */
    .nav{flex:1;display:none;flex-direction:column}
    .nav.show{display:flex;animation:screenIn .28s cubic-bezier(.16,1,.3,1)}
    @keyframes screenIn{from{opacity:0;transform:translateX(36px)}to{opacity:1;transform:none}}
    .home{animation:homeIn .25s ease}
    @keyframes homeIn{from{opacity:0}to{opacity:1}}
    .instr.anim{animation:stepIn .22s cubic-bezier(.16,1,.3,1)}
    @keyframes stepIn{from{opacity:.4;transform:translateY(8px) scale(.985)}to{opacity:1;transform:none}}
    .navtop{padding:14px 18px 0}
    .navtop-row{display:flex;align-items:center;gap:10px;margin-bottom:14px}
    .navtop-row .x{width:34px;height:34px;border-radius:10px;border:1px solid var(--border);background:var(--bg3);color:var(--text);display:flex;align-items:center;justify-content:center;cursor:pointer}
    .navtop-row .x svg{width:17px;height:17px}
    .navtop-row .vbtn.on{border-color:var(--accent);color:var(--accent-strong);background:var(--accent-soft)}
    .navtop-row .to{flex:1;text-align:center;font-size:14px;color:var(--muted)}
    .navtop-row .to b{color:var(--text);font-weight:600}
    .prog{display:flex;gap:5px;margin-bottom:16px}
    .prog i{flex:1;height:4px;border-radius:2px;background:var(--bg3)}
    .prog i.done{background:var(--accent)}

    .instr{margin:0 18px;background:var(--accent-soft);border:1px solid var(--accent-soft2);border-radius:18px;padding:20px 18px;display:flex;align-items:center;gap:16px}
    .instr .ic{width:62px;height:62px;border-radius:17px;background:var(--accent);color:var(--bg);display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .instr .ic svg{width:34px;height:34px}
    .instr .tx .t{font-size:1.25rem;font-weight:600;line-height:1.15;font-family:var(--head)}
    .instr .tx .d{font-size:13px;color:var(--muted);margin-top:4px;line-height:1.4}
    .instr .tx .dist{font-size:13px;color:var(--accent-strong);margin-top:7px;display:inline-flex;align-items:center;gap:5px;font-weight:600}

    .planbox{margin:16px 18px 0;border-radius:14px;overflow:hidden;border:1px solid var(--border);background:var(--bg3);position:relative}
    .planbox > svg{width:100%;height:auto;display:block;touch-action:none;cursor:grab}
    .planbox > svg:active{cursor:grabbing}
    .plan-reset{position:absolute;top:8px;right:8px;width:34px;height:34px;border-radius:10px;border:1px solid var(--border2);background:var(--bg2);color:var(--text);display:none;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,.25);z-index:2}
    .plan-reset.show{display:flex}
    .plan-reset svg{width:16px;height:16px;touch-action:auto;cursor:pointer}
    .plan-reset{width:auto!important;padding:0 10px;gap:6px;font-size:12px;font-weight:600;font-family:var(--body)}
    .floorbadge{display:flex;align-items:center;justify-content:space-between;padding:10px 14px;font-size:12px;color:var(--muted);border-top:1px solid var(--border)}
    .floorbadge b{color:var(--accent-strong)}

    .navctl{display:flex;gap:10px;padding:16px 18px;margin-top:auto}
    .navctl button{padding:14px;border-radius:13px;font-size:15px;font-weight:600;font-family:var(--body);cursor:pointer;border:none}
    .navctl .prev{flex:1;background:var(--bg3);border:1px solid var(--border);color:var(--text)}
    .navctl .next{flex:2;background:var(--accent);color:var(--bg)}
    .navctl .next:disabled{opacity:.5}

    .steps{padding:0 18px 18px}
    .steps summary{font-size:13px;color:var(--muted);cursor:pointer;padding:8px 0;list-style:none;display:flex;align-items:center;gap:6px}
    .steps summary::-webkit-details-marker{display:none}
    .steprow{display:flex;align-items:center;gap:12px;padding:10px 0;border-top:1px solid var(--border);font-size:14px}
    .steprow .n{width:26px;height:26px;border-radius:8px;background:var(--bg3);display:flex;align-items:center;justify-content:center;font-size:13px;color:var(--muted);flex-shrink:0}
    .steprow.cur .n{background:var(--accent);color:var(--bg)}
    .steprow.cur{color:var(--text);font-weight:600}
    .steprow.done{color:var(--muted)}


    /* ===== Navigation : la carte en vue principale, l'interface par-dessus ===== */
    .nav.show{position:fixed;inset:0;z-index:30;display:block;max-width:520px;margin:0 auto;overflow:hidden;background:var(--bg)}
    .nav .planbox{position:absolute;inset:0;margin:0;border:none;border-radius:0;background:transparent}
    .nav .planbox > svg{width:100%;height:100%}
    .navhud-top{position:absolute;top:0;left:0;right:0;z-index:3;pointer-events:none;padding-top:env(safe-area-inset-top)}
    .navhud-top > *,.navhud-bottom > *{pointer-events:auto}
    .navhud-top .navtop{background:var(--bg);padding:12px 14px 8px;box-shadow:0 8px 16px -10px rgba(0,0,0,.35)}
    .navhud-top .instr{margin-top:10px!important}
    .navhud-top .navtop-row{margin-bottom:10px}
    .navhud-top .prog{margin-bottom:6px}
    .navhud-top .instr{margin:0 12px;background:var(--bg2);border:1px solid var(--accent-soft2);box-shadow:0 12px 30px rgba(0,0,0,.28);padding:14px 16px;border-radius:18px}
    .navhud-top .instr .ic{width:54px;height:54px;border-radius:15px}
    .navhud-top .instr .ic svg{width:30px;height:30px}
    .maprow{display:flex;align-items:center;justify-content:space-between;gap:8px;margin:10px 12px 0;pointer-events:none!important}
    .maprow > *{pointer-events:auto}
    .maprow .floorbadge{border:1px solid var(--border2);background:var(--bg2);border-radius:999px;padding:7px 12px;gap:10px;box-shadow:0 4px 14px rgba(0,0,0,.2);white-space:nowrap;min-width:0;overflow:hidden;text-overflow:ellipsis}
    /* « Étape 6 / 6 » doit rester entier sur les petits téléphones */
    @media(max-width:480px){.maprow .lv{display:none}}
    @media(max-width:380px){.maprow .floorbadge{padding:7px 9px;gap:6px;font-size:11px}.maprow button{padding-left:9px;padding-right:9px;font-size:11px;gap:5px}}
    .maprow .plan-reset{position:static;height:34px;border-radius:999px;padding:0 12px;white-space:nowrap;flex-shrink:0}
    .navhud-bottom{position:absolute;left:0;right:0;bottom:0;z-index:3;pointer-events:none;padding:28px 12px calc(12px + env(safe-area-inset-bottom));background:linear-gradient(transparent,var(--bg) 34%)}
    .navhud-bottom .steps{padding:0;margin:0 0 10px;background:var(--bg2);border:1px solid var(--border);border-radius:14px;max-height:38vh;overflow:auto;box-shadow:0 6px 20px rgba(0,0,0,.2)}
    .navhud-bottom .steps summary{padding:10px 14px}
    .navhud-bottom #stepsList{padding:0 14px 6px}
    .navhud-bottom .navctl{padding:0;margin:0}
    .toast{position:fixed;bottom:20px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--bg4);border:1px solid var(--border2);color:var(--text);padding:10px 16px;border-radius:9px;font-size:13px;opacity:0;pointer-events:none;transition:all .25s;z-index:60}
    .toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
</style>
</head>
<body>
<div class="wrap">
    <div class="hd">
        <div class="logo">QRMap</div>
        <div class="hd-actions">
        <button class="tbtn langbtn" id="langBtn" onclick="QRI18N.toggle()" data-i18n-aria="language" title="Français / English">EN</button>
        <button class="tbtn" onclick="toggleTheme()" aria-label="Thème" data-i18n-aria="theme">
            <svg class="moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            <svg class="sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.2" y1="4.2" x2="5.6" y2="5.6"/><line x1="18.4" y1="18.4" x2="19.8" y2="19.8"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.2" y1="19.8" x2="5.6" y2="18.4"/><line x1="18.4" y1="5.6" x2="19.8" y2="4.2"/></svg>
        </button>
        </div>
    </div>

    {{-- ===== A : ÉCRAN D'ACCUEIL ===== --}}
    <div class="home" id="home">
        <div class="here"><span class="dot"></span> <span data-i18n="here">Vous êtes à :</span> <b style="color:var(--text)" id="hereLabel" data-fr="{{ $qrcode->location_label }}" data-en="{{ $qrcode->location_label_en ?? '' }}">{{ $qrcode->location_label }}</b></div>
        <div class="h1" data-i18n="where_to">Où voulez-vous aller&nbsp;?</div>

        <div class="search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
            <input id="q" placeholder="Rechercher un service…" data-i18n-ph="search_ph" autocomplete="off">
        </div>

        <div class="chips" id="chips"></div>

        <div id="destList"><div class="empty" data-i18n="loading">Chargement des destinations…</div></div>
    </div>

    {{-- ===== B : ÉCRAN DE NAVIGATION ===== --}}
    <div class="nav" id="nav">
        <div class="planbox">
            <svg id="navSvg" viewBox="0 0 600 380" xmlns="http://www.w3.org/2000/svg"></svg>
        </div>

        <div class="navhud-top" id="navTop">
        <div class="navtop">
            <div class="navtop-row">
                <button class="x" onclick="exitNav()" aria-label="Quitter" data-i18n-aria="quit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg></button>
                <div class="to"><span data-i18n="to">Vers</span> <b id="navDest">—</b></div>
                <button class="x vbtn" id="voiceBtn" onclick="toggleVoice()" aria-label="Guidage vocal" data-i18n-aria="voice">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/></svg>
                </button>
                <button class="x vbtn" id="micBtn" onclick="toggleMic()" aria-label="Commandes vocales" data-i18n-aria="mic">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10a7 7 0 0 0 14 0"/><path d="M12 19v3"/></svg>
                </button>
            </div>
            <div class="prog" id="prog"></div>
        </div>
        <div class="instr">
            <div class="ic" id="instrIc"></div>
            <div class="tx">
                <div class="t" id="instrT">—</div>
                <div class="d" id="instrD"></div>
                <div class="dist" id="instrDist" style="display:none"></div>
            </div>
        </div>
            <div class="maprow">
                <div class="floorbadge"><span id="floorName">—</span><span id="stepCount"></span></div>
                <button class="plan-reset show" id="planReset" aria-label="Vue d'ensemble" data-i18n-aria="overview" onclick="togglePlanMode()"></button>
            </div>
        </div>

        <div class="navhud-bottom" id="navBottom">
        <details class="steps">
            <summary id="stepsSummary">▸ Toutes les étapes</summary>
            <div id="stepsList"></div>
        </details>
        <div class="navctl">
            <button class="prev" id="btnPrev" onclick="prevStep()" data-i18n="prev">Précédent</button>
            <button class="next" id="btnNext" onclick="nextStep()" data-i18n="next">Étape suivante</button>
        </div>
        </div>
    </div>
</div>
<div class="toast" id="toast"></div>

@isset($demoBundle) @include('partials.demo-shim') @endisset
@include('partials.room-types')
@include('partials.qrmap-pathfinder')
@include('partials.qrmap-outline')
@include('partials.qrmap-planview')

<script>
// ===== Contexte serveur =====
const QR_UUID = '{{ $qrcode->uuid }}';
const QR_POS  = { x: {{ $qrcode->pos_x ?? 'null' }}, y: {{ $qrcode->pos_y ?? 'null' }} };
const BW = {{ $building && $building->model_3d ? ($building->model_3d['width_m'] ?? 40) : 40 }};
const BD = {{ $building && $building->model_3d ? ($building->model_3d['depth_m'] ?? 25) : 25 }};
const floorsById = @json($allFloors->keyBy('id'));
const T = (k, p) => QRI18N.t(k, p);
const L = (o, k) => QRI18N.pick(o, k);
function applyLangChrome(){
    QRI18N.apply(document);
    document.getElementById('langBtn').textContent = QRI18N.lang === 'en' ? 'FR' : 'EN';
    document.getElementById('langBtn').title = T('switch_to');
    document.title = (document.getElementById('hereLabel').textContent || 'QRMap') + ' — QRMap';
}
applyLangChrome();

// ===== Thème =====
function applyTheme(t){document.documentElement.setAttribute('data-theme',t);localStorage.setItem('qrmap-theme',t);}
function toggleTheme(){const c=document.documentElement.getAttribute('data-theme')||'dark';applyTheme(c==='dark'?'light':'dark');if(curSteps.length)drawStep();}
(function(){const s=localStorage.getItem('qrmap-theme');if(s){applyTheme(s);return;}const l=window.matchMedia&&window.matchMedia('(prefers-color-scheme: light)').matches;applyTheme(l?'light':'dark');})();

function toast(m){const t=document.getElementById('toast');t.textContent=m;t.classList.add('show');clearTimeout(t._t);t._t=setTimeout(()=>t.classList.remove('show'),1800);}

// ===== Catégories (raccourcis) =====
const CATS=[
    {key:'medical',ic:'M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.7 0-3 .9-4.5 2.5C10.5 3.9 9.2 3 7.5 3A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7Z'},
    {key:'exit',ic:'M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9'},
    {key:'service',ic:'M18 8h1a4 4 0 0 1 0 8h-1M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4Z'},
    {key:'admin',ic:'M3 21h18M5 21V7l8-4v18M19 21V11l-6-4'},
    {key:'shop',ic:'M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4ZM3 6h18M16 10a4 4 0 0 1-8 0'},
];

// ===== État =====
let groups=[];        // destinations groupées (réponse serveur)
let activeCat=null;
let curSteps=[];      // étapes turn-by-turn
let curIdx=0;
let curDestLabel='';

// ===== Chargement destinations (écran A) =====
// Bundle de navigation : plan + destinations + tracés enregistrés, en un appel.
// Permet de calculer les itinéraires sur le téléphone (QRMapPathfinder).
let BUNDLE=null;
async function loadDestinations(){
    try{
        const res=await fetch(`/api/v1/scan/${QR_UUID}/bundle`,{headers:{'Accept':'application/json'}});
        if(!res.ok) throw new Error('HTTP '+res.status);
        BUNDLE=await res.json();
        Object.assign(floorsById, BUNDLE.floors||{});   // plan le plus récent (portes incluses)
        // Libellé anglais de l'emplacement du QR (le bundle est plus récent que la page en cache)
        if(BUNDLE.qr&&BUNDLE.qr.label_en){const h=document.getElementById('hereLabel');h.dataset.en=BUNDLE.qr.label_en;applyLangChrome();}
        groups=BUNDLE.destinations||[];
        renderChips();
        renderDestList();
        return;
    }catch(e){ BUNDLE=null; }
    // Repli : ancien endpoint
    try{
        const res=await fetch(`/api/v1/scan/${QR_UUID}/destinations`);
        const data=await res.json();
        groups=data.destinations||[];
        renderChips();
        renderDestList();
    }catch(e){
        document.getElementById('destList').innerHTML='<div class="empty">'+T('load_error')+'</div>';
    }
}
function renderChips(){
    const present=new Set();
    groups.forEach(g=>g.destinations.forEach(d=>present.add(d.category)));
    const box=document.getElementById('chips');box.innerHTML='';
    CATS.filter(c=>present.has(c.key)).forEach(c=>{
        const b=document.createElement('button');
        b.className='chip'+(activeCat===c.key?' on':'');
        b.innerHTML=`<span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="${c.ic}"/></svg></span><span>${T('cat_'+c.key)}</span>`;
        b.onclick=()=>{activeCat=activeCat===c.key?null:c.key;renderChips();renderDestList();};
        box.appendChild(b);
    });
}
function renderDestList(){
    const q=(document.getElementById('q').value||'').toLowerCase().trim();
    const box=document.getElementById('destList');box.innerHTML='';
    let total=0;
    groups.forEach(g=>{
        let items=g.destinations.filter(d=>{
            if(activeCat&&d.category!==activeCat)return false;
            // Recherche dans les deux langues : un anglophone peut taper le nom français affiché sur les murs
            const hay=[d.label,d.label_en,d.description,d.description_en].filter(Boolean).join(' ').toLowerCase();
            if(q&&!hay.includes(q))return false;
            return true;
        });
        if(!items.length)return;
        const h=document.createElement('div');h.className='grp';h.textContent=L(g,'floor_label');box.appendChild(h);
        items.forEach(d=>{
            total++;
            const el=document.createElement('div');el.className='dest';
            const desc=L(d,'description');
            el.innerHTML=`<div class="di">${d.icon??'📍'}</div>
                <div class="dt"><div class="l">${escapeXml(L(d,'label'))}</div><div class="m">${d.same_floor?T('this_floor'):escapeXml(L(g,'floor_label'))}${desc?' · '+escapeXml(desc):''}</div></div>
                <div class="ch">›</div>`;
            el.onclick=()=>startNavigation(d.id,d.label);
            box.appendChild(el);
        });
    });
    if(!total)box.innerHTML='<div class="empty">'+T('no_match')+'</div>';
}
document.getElementById('q').addEventListener('input',renderDestList);

// ===== Lancement navigation (A -> B) =====
// Itinéraire : calculé sur le téléphone si le bundle est là, sinon par le serveur.
async function computeRoute(destId){
    if(BUNDLE && window.QRMapPathfinder){
        try{
            let dest=null;
            (BUNDLE.destinations||[]).forEach(g=>g.destinations.forEach(d=>{ if(d.id===destId) dest=d; }));
            const r = dest && QRMapPathfinder.route({
                floors:   BUNDLE.floors,
                building: @json(config('qrmap.pathfinder') !== 'v2') ? BUNDLE.building : null,
                qr:       BUNDLE.qr,
                dest:     dest,
                override: (BUNDLE.overrides||{})[destId] || null,
            });
            if(r) return r;
        }catch(e){ console.warn('Calcul local impossible, repli serveur', e); }
    }
    const res=await fetch('/api/v1/navigate',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({uuid:QR_UUID,destination_id:destId})});
    if(!res.ok) throw new Error('HTTP '+res.status);
    return res.json();
}
let curDest=null;
async function startNavigation(destId,label){
    curDest=null;
    curDestRoomId=null;
    (groups||[]).forEach(g=>(g.destinations||[]).forEach(d=>{if(d.id===destId){curDest=d;curDestRoomId=d.room_id||null;}}));
    // Libellé dans la langue du visiteur (le guide IA envoie le libellé français)
    curDestLabel=curDest?L(curDest,'label'):label;
    try{
        const data=await computeRoute(destId);
        curSteps=buildSteps(data);
        curIdx=0;
        lastSpokenIdx=-1;
        document.getElementById('navDest').textContent=curDestLabel;
        document.getElementById('home').style.display='none';
        document.getElementById('nav').classList.add('show');
        drawStep();
    }catch(e){toast(T('route_error'));}
}
function exitNav(){
    try{speechSynthesis.cancel();}catch(e){}
    recogOn=false;stopRecog();
    const mb=document.getElementById('micBtn');if(mb)mb.classList.remove('on');
    document.getElementById('nav').classList.remove('show');
    document.getElementById('home').style.display='flex';
    curSteps=[];curIdx=0;
}

// ===== Génération des étapes turn-by-turn depuis les segments =====
function metersBetween(a,b){const dx=(b.x-a.x)/100*BW,dy=(b.y-a.y)/100*BD;return Math.hypot(dx,dy);}
function turnAngle(a,b,c){
    const v1x=b.x-a.x,v1y=b.y-a.y,v2x=c.x-b.x,v2y=c.y-b.y;
    const cross=v1x*v2y-v1y*v2x,dot=v1x*v2x+v1y*v2y;
    return Math.atan2(cross,dot)*180/Math.PI; // >0 = à droite (repère y vers le bas)
}
function roundDist(m){return Math.max(5,Math.round(m/5)*5);}

// ===== Réglages de génération des étapes =====
const TURN_MIN_ANGLE = 35;   // degrés : en-dessous, ce n'est pas un vrai virage
const SIMPLIFY_EPS   = 1.2;  // % : tolérance de simplification du tracé (Douglas-Peucker)
const MIN_STRAIGHT_M = 4;    // mètres : une ligne droite plus courte est fusionnée avec le virage
const JOG_M          = 8;    // mètres : deux virages opposés plus rapprochés = simple décalage

// Simplification Douglas-Peucker : élimine les micro-zigzags de la grille A*
function perpDist(p,a,b){
    const dx=b.x-a.x,dy=b.y-a.y;
    const l=Math.hypot(dx,dy);
    if(!l)return Math.hypot(p.x-a.x,p.y-a.y);
    return Math.abs(dy*p.x-dx*p.y+b.x*a.y-b.y*a.x)/l;
}
function simplifyPath(pts,eps){
    if(pts.length<3)return pts;
    let di=0,dm=0;
    const a=pts[0],b=pts[pts.length-1];
    for(let i=1;i<pts.length-1;i++){
        const d=perpDist(pts[i],a,b);
        if(d>dm){dm=d;di=i;}
    }
    if(dm>eps){
        const left=simplifyPath(pts.slice(0,di+1),eps);
        const right=simplifyPath(pts.slice(di),eps);
        return left.slice(0,-1).concat(right);
    }
    return [a,b];
}

function buildSteps(data){
    const segs=data.segments||[];
    const steps=[];
    segs.forEach((seg,si)=>{
        const pts=simplifyPath((seg.path||[]).map(p=>({x:+p.x,y:+p.y})), SIMPLIFY_EPS);
        const fid=seg.floor_id;
        if(pts.length>=2){
            // Distance cumulée le long du tracé
            const cum=[0];
            for(let i=1;i<pts.length;i++)cum[i]=cum[i-1]+metersBetween(pts[i-1],pts[i]);
            // Virages significatifs
            let corners=[];
            for(let i=1;i<pts.length-1;i++){
                const ang=turnAngle(pts[i-1],pts[i],pts[i+1]);
                if(Math.abs(ang)>TURN_MIN_ANGLE)corners.push({i,dir:ang>0?'right':'left'});
            }
            // Décalages : deux virages opposés à moins de JOG_M = on contourne un
            // obstacle, pas un changement de direction. Même règle que RouteDescriber
            // (texte du guide IA) pour que la voix et l'écran racontent la même chose.
            for(let k=0;k<corners.length-1;){
                const a=corners[k],b=corners[k+1];
                if(a.dir!==b.dir&&cum[b.i]-cum[a.i]<JOG_M){corners.splice(k,2);k=Math.max(0,k-1);}
                else k++;
            }
            let prev=0;
            corners.forEach(c=>{
                const d=cum[c.i]-cum[prev];
                // une ligne droite trop courte est fusionnée avec le virage
                if(d>=MIN_STRAIGHT_M)steps.push({type:'straight',dist:d,floorId:fid,at:pts[c.i],from:pts[prev],path:pts});
                steps.push({type:c.dir,floorId:fid,at:pts[c.i],from:pts[c.i],path:pts});
                prev=c.i;
            });
            const rest=cum[pts.length-1]-cum[prev];
            if(rest>=2)steps.push({type:'straight',dist:rest,floorId:fid,at:pts[pts.length-1],from:pts[prev],path:pts,lastOfSeg:true});
        }
        if(seg.role==='vers_connecteur'){
            const cname=(seg.connector&&seg.connector.name)?seg.connector.name:'ascenseur / escalier';
            steps.push({type:'connector',label:cname,floorId:fid,at:pts[pts.length-1]||null,path:pts,target:data.target_floor});
        }
    });
    steps.push({type:'arrive',label:curDestLabel,floorId:(segs[segs.length-1]||{}).floor_id,at:lastPoint(segs),path:lastPath(segs)});
    return steps;
}
function lastPoint(segs){const s=segs[segs.length-1];if(!s||!s.path||!s.path.length)return null;const p=s.path[s.path.length-1];return{x:+p.x,y:+p.y};}
function lastPath(segs){const s=segs[segs.length-1];return s&&s.path?s.path.map(p=>({x:+p.x,y:+p.y})):[];}

// ===== Rendu d'une étape (instruction + mini-plan) =====
const ICONS={
    straight:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg>',
    left:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14 4 9l5-5"/><path d="M20 20v-7a4 4 0 0 0-4-4H4"/></svg>',
    right:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 14 5-5-5-5"/><path d="M4 20v-7a4 4 0 0 1 4-4h12"/></svg>',
    connector:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 8l3-3 3 3M9 16l3 3 3-3"/></svg>',
    arrive:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22V4M4 4l13 0-3 5 3 5H4"/></svg>',
};
// Libellé d'un étage dans la langue du visiteur
function floorName(f){
    if(!f)return '';
    const full=(f.id!=null&&floorsById[f.id])?floorsById[f.id]:f;
    return L(full,'label')||f.label||T('level_n',{n:f.level});
}
const LABELS={
    straight:s=>[T('straight'),T('about_m',{m:roundDist(s.dist)})],
    left:()=>[T('left'),T('at_next')],
    right:()=>[T('right'),T('at_next')],
    connector:s=>[/escalier|stair/i.test(s.label)?T('take_stairs'):T('take_elevator'), s.target?T('up_to',{f:floorName(s.target)}):T('change_floor')],
    arrive:()=>[T('arrived'),T('in_front',{d:curDestLabel})],
};

function drawStep(){
    const s=curSteps[curIdx];if(!s)return;
    const [t,d]=LABELS[s.type](s);
    const instrEl=document.querySelector('.instr');
    if(instrEl){instrEl.classList.remove('anim');void instrEl.offsetWidth;instrEl.classList.add('anim');}
    document.getElementById('instrIc').innerHTML=ICONS[s.type];
    document.getElementById('instrT').textContent=t;
    document.getElementById('instrD').textContent=d;
    const distEl=document.getElementById('instrDist');
    if(s.type==='straight'){distEl.style.display='inline-flex';distEl.innerHTML=`<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 4v16M17 8l-4-4-4 4"/></svg> ${roundDist(s.dist)} m`;}
    else distEl.style.display='none';

    // progression
    const prog=document.getElementById('prog');prog.innerHTML='';
    curSteps.forEach((_,i)=>{const e=document.createElement('i');if(i<=curIdx)e.className='done';prog.appendChild(e);});

    // étage courant
    const fl=floorsById[s.floorId];
    document.getElementById('floorName').innerHTML=fl?('<span class="lv">'+T('level')+' </span><b>'+escapeXml(L(fl,'label')||('N'+fl.level))+'</b>'):'';
    document.getElementById('stepCount').textContent=T('step_of',{i:curIdx+1,n:curSteps.length});

    showPlanStep(s);
    renderStepsList();

    document.getElementById('btnPrev').disabled=curIdx===0;
    const next=document.getElementById('btnNext');
    next.textContent=curIdx===curSteps.length-1?T('finish'):T('next');
    if(voiceOn&&lastSpokenIdx!==curIdx){lastSpokenIdx=curIdx;speakCurrent();}
}

// ===== Mini-plan : rendu QRMapPlanView (public/js/qrmap-planview.js) =====
// Proportions réelles, style par zone, caméra qui suit l'étape, gestes fluides.
let planView=null, curDestRoomId=null;
const PLAN_BTN={
    follow:  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>',
    other:   '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>',
};
let planMode='follow';
function updatePlanBtn(mode){
    planMode=mode;
    const b=document.getElementById('planReset');if(!b)return;
    b.innerHTML=mode==='follow'?PLAN_BTN.follow+escapeXml(T('overview')):PLAN_BTN.other+escapeXml(T('follow'));
    b.setAttribute('aria-label',mode==='follow'?T('overview'):T('follow_step'));
}
function getPlanView(){
    if(!window.QRMapPlanView){
        // script du plan absent : on le dit au lieu d'afficher un plan vide
        const svg=document.getElementById('navSvg');
        if(svg&&!svg.dataset.err){svg.dataset.err='1';svg.setAttribute('viewBox','0 0 400 300');svg.innerHTML='<text x="200" y="150" text-anchor="middle" font-size="14" fill="currentColor">'+escapeXml(T('plan_unavailable'))+'</text>';}
        return null;
    }
    if(!planView){
        planView=QRMapPlanView.create(document.getElementById('navSvg'),{widthM:BW,depthM:BD,onModeChange:updatePlanBtn});
        updatePlanBtn('follow');
    }
    return planView;
}
function togglePlanMode(){const v=getPlanView();if(!v)return;if(v.mode==='follow')v.overview();else v.follow();}
function samePath(a,b){return a&&b&&a.length===b.length&&a.length>0&&a[0].x==b[0].x&&a[0].y==b[0].y&&a[a.length-1].x==b[b.length-1].x&&a[a.length-1].y==b[b.length-1].y;}
function navInsets(){
    const nav=document.getElementById('nav').getBoundingClientRect();
    const top=document.querySelector('#navTop .maprow').getBoundingClientRect().bottom-nav.top+8;
    const bottom=nav.bottom-document.querySelector('#navBottom .steps').getBoundingClientRect().top+8;
    return [top,bottom];
}
function relayoutPlan(){if(planView&&document.getElementById('nav').classList.contains('show')){const [t,b]=navInsets();planView.setInsets(t,b);}}
window.addEventListener('resize',relayoutPlan);
document.querySelector('#navBottom .steps').addEventListener('toggle',()=>setTimeout(relayoutPlan,30));
function showPlanStep(step){
    const v=getPlanView();if(!v)return;
    {const [t,b]=navInsets();v.setInsets(t,b,true);}
    const fl=floorsById[step.floorId]||{};
    const firstPath=curSteps.length?curSteps[0].path:null, lastPath=curSteps.length?curSteps[curSteps.length-1].path:null;
    v.show({
        floorKey:step.floorId, rooms:fl.rooms||[], outline:fl.outline||null,
        path:step.path||[], at:step.at, from:step.from||null, type:step.type,
        first:samePath(step.path,firstPath), last:samePath(step.path,lastPath),
        destLabel:curDestLabel, destRoomId:curDestRoomId,
    });
}

function nearestIdx(path,pt){let bi=0,bd=Infinity;path.forEach((p,i)=>{const d=Math.hypot(p.x-pt.x,p.y-pt.y);if(d<bd){bd=d;bi=i;}});return bi;}
function escapeXml(s){return String(s).replace(/[<>&'"]/g,c=>({'<':'&lt;','>':'&gt;','&':'&amp;',"'":'&apos;','"':'&quot;'}[c]));}

// ===== Liste repliable des étapes =====
function renderStepsList(){
    const box=document.getElementById('stepsList');box.innerHTML='';
    document.getElementById('stepsSummary').textContent=`▸ ${T('all_steps')} (${curSteps.length})`;
    curSteps.forEach((s,i)=>{
        const [t]=LABELS[s.type](s);
        const row=document.createElement('div');
        row.className='steprow'+(i===curIdx?' cur':(i<curIdx?' done':''));
        row.innerHTML=`<div class="n">${i+1}</div><div>${t}${s.type==='straight'?` · ${roundDist(s.dist)} m`:''}</div>`;
        row.onclick=()=>{curIdx=i;drawStep();};
        box.appendChild(row);
    });
}

// ===== Swipe gauche/droite pour naviguer entre les étapes =====
(function(){
    const navEl=document.getElementById('nav');
    let sx=null,sy=null;
    navEl.addEventListener('touchstart',e=>{
        if(e.touches.length!==1)return;
        // ne pas capturer les swipes démarrés sur les boutons ou la liste repliable
        if(e.target.closest('button')||e.target.closest('details')||e.target.closest('.planbox'))return;
        sx=e.touches[0].clientX;sy=e.touches[0].clientY;
    },{passive:true});
    navEl.addEventListener('touchend',e=>{
        if(sx===null)return;
        const dx=e.changedTouches[0].clientX-sx, dy=e.changedTouches[0].clientY-sy;
        sx=null;sy=null;
        if(Math.abs(dx)>60 && Math.abs(dx)>Math.abs(dy)*1.5){
            if(dx<0)nextStep(); else prevStep();
        }
    },{passive:true});
})();

// ===== Guidage vocal (synthèse) =====
let voiceOn=false, lastSpokenIdx=-1;
function speak(txt,force){
    if((!voiceOn&&!force)||!('speechSynthesis' in window))return;
    try{
        speechSynthesis.cancel();
        const u=new SpeechSynthesisUtterance(txt);
        u.lang=QRI18N.speech();u.rate=1;
        speechSynthesis.speak(u);
    }catch(e){}
}
function speakCurrent(force){
    const s=curSteps[curIdx];if(!s)return;
    // À l'arrivée, la voix ne cite pas la pièce : simple annonce de fin
    if(s.type==='arrive'){speak(T('arrived_voice'),force);return;}
    const [t,d]=LABELS[s.type](s);
    speak(t+'. '+d,force);
}
function toggleVoice(){
    voiceOn=!voiceOn;
    document.getElementById('voiceBtn').classList.toggle('on',voiceOn);
    if(voiceOn){lastSpokenIdx=curIdx;speakCurrent();toast(T('voice_on'));}
    else{try{speechSynthesis.cancel();}catch(e){}toast(T('voice_off'));}
}

// ===== Commandes vocales (reconnaissance) =====
const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
let recogOn=false, recog=null;
function handleVoiceCommand(txt){
    txt=(txt||'').toLowerCase();
    // Commandes comprises en français et en anglais, quelle que soit la langue choisie
    if(/suivant|prochain|avance|continue|\bnext\b|forward/.test(txt)){nextStep();return true;}
    if(/pr[ée]c[ée]dent|retour|arri[èe]re|previous|\bback\b/.test(txt)){prevStep();return true;}
    if(/r[ée]p[èe]te|r[ée]p[ée]ter|redis|repeat|again/.test(txt)){speakCurrent(true);return true;}
    if(/stop|quitter|annule|terminer?|\bquit\b|\bexit\b|cancel|finish/.test(txt)){exitNav();return true;}
    return false;
}
function startRecog(){
    try{
        recog=new SR();
        recog.lang=QRI18N.speech();recog.continuous=true;recog.interimResults=false;
        recog.onresult=e=>{
            const t=e.results[e.results.length-1][0].transcript;
            if(handleVoiceCommand(t))toast('« '+t.trim()+' »');
        };
        recog.onend=()=>{ if(recogOn){ try{recog.start();}catch(e){} } };
        recog.onerror=ev=>{
            if(ev.error==='not-allowed'||ev.error==='service-not-allowed'){
                recogOn=false;
                document.getElementById('micBtn').classList.remove('on');
                toast(T('mic_denied'));
            }
        };
        recog.start();
    }catch(e){recogOn=false;toast(T('mic_unavailable'));}
}
function stopRecog(){
    try{ if(recog){recog.onend=null;recog.stop();} }catch(e){}
    recog=null;
}
function toggleMic(){
    if(!SR){toast(T('mic_unsupported'));return;}
    recogOn=!recogOn;
    document.getElementById('micBtn').classList.toggle('on',recogOn);
    if(recogOn){startRecog();toast(T('mic_hint'));}
    else{stopRecog();toast(T('mic_off'));}
}
// masquer le bouton micro si l'API n'existe pas
if(!SR){const mb=document.getElementById('micBtn');if(mb)mb.style.display='none';}

function nextStep(){if(curIdx<curSteps.length-1){curIdx++;drawStep();}else{toast(T('arrived_toast'));exitNav();}}
function prevStep(){if(curIdx>0){curIdx--;drawStep();}}

// ===== Changement de langue (bouton FR/EN) : tout l'écran se met à jour =====
document.addEventListener('qrmap:lang',()=>{
    applyLangChrome();
    renderChips();renderDestList();
    updatePlanBtn(planMode);
    if(curDest)curDestLabel=L(curDest,'label');
    if(document.getElementById('nav').classList.contains('show')&&curSteps.length){
        document.getElementById('navDest').textContent=curDestLabel;
        lastSpokenIdx=-1;drawStep();
    }
    if(recogOn){stopRecog();startRecog();}
});

loadDestinations();
</script>
@include('partials.guide-ia')
</body>
</html>