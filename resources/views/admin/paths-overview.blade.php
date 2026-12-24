{{-- resources/views/admin/paths-overview.blade.php — tous les tracés d'un QR, étage par étage --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('partials.favicon')
<title>{{ __('QRMap — Tous les tracés') }}</title>
<script>
    window.__CFG__ = {
        origins: @json($origins),
        allUrl:  "{{ route('paths.all') }}",
        saveUrl: "{{ route('paths.batch') }}",
        v3:      @json(config('qrmap.pathfinder') !== 'v2'),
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
        --text:#f0f2f5;--muted:#8892a4;--soft:rgba(79,255,176,.12);
        --head:'Syne',sans-serif;--body:'DM Sans',sans-serif;--mono:'DM Mono',monospace;
        --grid:rgba(255,255,255,.05);
        --room:rgba(79,159,255,.10);--room-stroke:rgba(79,159,255,.4);
        --open:rgba(79,255,176,.07);--open-stroke:rgba(79,255,176,.35);
        color-scheme:dark;
    }
    :root[data-theme="light"]{
        --bg:#f3f5f9;--bg2:#ffffff;--bg3:#eef1f6;--bg4:#e2e7ef;
        --border:rgba(20,28,45,.10);--border2:rgba(20,28,45,.18);
        --accent:#0aab6e;--accent2:#2f7fff;--warn:#c77b00;--danger:#d64545;
        --text:#141c2d;--muted:#5b6577;--soft:rgba(10,171,110,.10);
        --grid:rgba(20,28,45,.06);
        --room:rgba(47,127,255,.10);--room-stroke:rgba(47,127,255,.40);
        --open:rgba(10,171,110,.08);--open-stroke:rgba(10,171,110,.35);
        color-scheme:light;
    }
    /* bascule des icônes lune/soleil */
    .moon{display:block}.sun{display:none}
    :root[data-theme="light"] .moon{display:none}
    :root[data-theme="light"] .sun{display:block}
    .tbtn{width:36px;height:36px;border-radius:8px;border:1px solid var(--border);background:var(--bg3);color:var(--text);display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0}
    .tbtn:hover{border-color:var(--border2)}
    .tbtn svg{width:17px;height:17px}
    body{background:var(--bg);color:var(--text);font-family:var(--body);height:100vh;overflow:hidden;font-size:14px}
    .app{display:grid;grid-template-columns:300px 1fr;grid-template-rows:56px 1fr;height:100vh}
    .topbar{grid-column:1/-1;display:flex;align-items:center;justify-content:space-between;padding:0 18px;background:var(--bg2);border-bottom:1px solid var(--border)}
    .brand{font-family:var(--head);font-weight:800;font-size:16px;color:var(--accent);display:flex;align-items:center;gap:9px}
    .brand::before{content:'';width:9px;height:9px;background:var(--accent);border-radius:2px;transform:rotate(45deg)}
    .brand small{font-family:var(--body);font-weight:500;color:var(--muted);font-size:12px}
    .top-actions{display:flex;gap:8px;align-items:center}
    .panel{background:var(--bg2);border-right:1px solid var(--border);padding:16px;overflow-y:auto}
    .stage{background:var(--bg);display:flex;flex-direction:column;overflow:hidden}
    .sec{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin:18px 0 9px}
    .sec:first-child{margin-top:0}
    label.f{display:block;font-size:11px;color:var(--muted);margin:9px 0 4px;font-weight:500}
    select.f{width:100%;background:var(--bg3);border:1px solid var(--border);border-radius:7px;color:var(--text);padding:8px 10px;font-size:13px;outline:none}
    select.f:focus{border-color:var(--accent)}
    button{font-family:var(--body);cursor:pointer;border:none;border-radius:7px;font-size:13px;font-weight:600;transition:all .15s}
    .btn{padding:9px 12px;background:var(--bg3);color:var(--text);border:1px solid var(--border);width:100%;margin-top:8px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:6px}
    .btn:hover{border-color:var(--border2)}
    .btn.accent{background:var(--accent);color:var(--bg);border-color:var(--accent)}
    .btn.accent:hover{filter:brightness(1.08)}
    .btn.ghost{background:transparent}
    .btn.danger{color:var(--danger);border-color:transparent;background:transparent}
    .btn.danger:hover{background:rgba(255,111,111,.1)}
    .btn[disabled]{opacity:.5;cursor:not-allowed}
    .row{display:flex;gap:8px}.row .btn{margin-top:0}
    .chk{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text);cursor:pointer;user-select:none;margin-top:12px}
    .chk input{accent-color:var(--accent);width:16px;height:16px}
    .help{font-size:11.5px;color:var(--muted);line-height:1.6;margin-top:10px}
    .help b{color:var(--text);font-weight:600}
    .help kbd{font-family:var(--mono);font-size:10px;background:var(--bg3);border:1px solid var(--border);border-radius:4px;padding:1px 5px}
    .stage-bar{height:44px;display:flex;align-items:center;gap:12px;padding:0 16px;border-bottom:1px solid var(--border);background:var(--bg2);flex-shrink:0;font-size:12px;color:var(--muted)}
    .pill{font-family:var(--mono);font-size:11px;color:var(--accent);background:var(--soft);border-radius:20px;padding:3px 10px}
    .canvas-wrap{flex:1;display:flex;align-items:center;justify-content:center;padding:22px;overflow:hidden}
    svg.editor{background:var(--bg2);border:1px solid var(--border);border-radius:10px;width:100%;max-width:940px;height:auto;touch-action:none;box-shadow:0 18px 50px -24px rgba(0,0,0,.6)}
    .room .body{stroke-width:1.4}
    .room.salle .body{fill:var(--room);stroke:var(--room-stroke)}
    .room.open .body{fill:var(--open);stroke:var(--open-stroke);stroke-dasharray:4 3}
    .door{fill:var(--accent);stroke:var(--bg2);stroke-width:2;pointer-events:none}
    .door-main{fill:none;stroke:var(--accent);stroke-width:2;pointer-events:none}
    .door-snap{fill:none;stroke:var(--accent);stroke-width:2;stroke-dasharray:3 3;pointer-events:none}
    .room .lbl{font-family:var(--head);font-weight:600;fill:var(--muted);text-anchor:middle;dominant-baseline:middle;pointer-events:none;font-size:11px}
    .path-halo{fill:none;stroke:rgba(79,255,176,.25);stroke-width:7;stroke-linecap:round;stroke-linejoin:round;pointer-events:none}
    .path-line{fill:none;stroke:var(--accent);stroke-width:3.5;stroke-linecap:round;stroke-linejoin:round;pointer-events:none}
    .seg-hit{stroke:transparent;stroke-width:16;fill:none;cursor:copy}
    .anchor{fill:var(--bg);stroke:var(--accent);stroke-width:2.5;cursor:grab}
    .anchor.sel{fill:var(--accent)}
    .endpoint{stroke-width:3}
    .ep-start{fill:var(--accent2)}.ep-end{fill:var(--accent)}
    .ep-conn rect{fill:var(--accent2)}
    .ep-label{font-family:var(--mono);font-size:8px;fill:var(--bg);text-anchor:middle;dominant-baseline:central;font-weight:700;pointer-events:none}
    .add-dot{fill:var(--accent);opacity:0;cursor:copy;transition:opacity .1s}
    .seg-group:hover .add-dot{opacity:.9}
    /* sélecteur de tronçon */
    .legs{display:flex;flex-direction:column;gap:6px}
    .leg{display:flex;align-items:center;gap:9px;padding:9px 11px;border-radius:8px;background:var(--bg3);border:1px solid var(--border);cursor:pointer;font-size:12.5px}
    .leg.on{background:var(--soft);border-color:var(--accent)}
    .leg .ln{width:22px;height:22px;border-radius:6px;background:var(--bg);display:flex;align-items:center;justify-content:center;font-family:var(--mono);font-size:11px;color:var(--muted);flex-shrink:0}
    .leg.on .ln{color:var(--accent)}
    .leg .lt{flex:1;line-height:1.3}
    .leg .lt small{color:var(--muted);font-size:11px}
    .leg .edited{width:7px;height:7px;border-radius:50%;background:var(--warn);flex-shrink:0}
    .toast{position:fixed;bottom:20px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--bg4);border:1px solid var(--border2);color:var(--text);padding:10px 16px;border-radius:9px;font-size:13px;opacity:0;pointer-events:none;transition:all .25s;z-index:60}
    .toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
    .stat{font-family:var(--mono);font-size:11px;color:var(--muted)}
    ::-webkit-scrollbar{width:10px}::-webkit-scrollbar-thumb{background:var(--bg4);border-radius:6px;border:2px solid var(--bg2)}

    .canvas-wrap{position:relative;padding:0;min-height:0;display:block}
    svg.editor{position:absolute;inset:0;width:100%;height:100%;max-width:none;border:none;border-radius:0;box-shadow:none;background:var(--bg);cursor:grab;user-select:none;-webkit-user-select:none}
    svg.editor *{vector-effect:non-scaling-stroke}
    svg.editor.panning{cursor:grabbing}
    .room{pointer-events:none}.room .lbl{font-size:inherit}
    .slab{fill:var(--bg2);stroke:var(--muted);stroke-width:2.5;stroke-linejoin:round;pointer-events:none}
    .tr{fill:none;stroke-linecap:round;stroke-linejoin:round;pointer-events:none}
    .tabs{display:flex;gap:6px;overflow-x:auto}
    .tab{flex:none;padding:5px 12px;border-radius:20px;background:transparent;border:1px solid var(--border);color:var(--muted);font-size:12px}
    .tab.on{border-color:var(--accent);color:var(--text);background:var(--soft)}
    .lines{display:flex;flex-direction:column;gap:4px;margin-top:8px}
    .ln-row{display:flex;align-items:center;gap:8px;padding:7px 9px;border-radius:8px;border:1px solid transparent;cursor:pointer;font-size:12.5px;line-height:1.3}
    .ln-row:hover{background:var(--bg3)}
    .ln-row.on{background:var(--soft);border-color:var(--accent)}
    .ln-row.off{opacity:.45}
    .ln-row input{accent-color:var(--accent);width:15px;height:15px;flex:none}
    .ln-row .sw{width:14px;height:4px;border-radius:3px;flex:none}
    .ln-row .nm{flex:1;min-width:0;overflow-wrap:anywhere}
    .ln-row small{display:block;color:var(--muted);font-size:11px}
    .ln-row .dot{width:7px;height:7px;border-radius:50%;background:var(--warn);flex:none}
    .zoombar{position:absolute;right:14px;bottom:14px;display:flex;gap:6px}
    .zoombar .btn{width:auto;min-width:36px;height:36px;margin:0;padding:0 11px;background:var(--bg2)}
    .hd{cursor:move;fill:var(--bg2);stroke-width:2.5}
    .hd.mid{fill:var(--bg2);opacity:.85;cursor:copy;stroke-width:1.5}
    .hd.on{fill:var(--warn)}
    .busy{position:absolute;inset:0;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,.35);font-size:14px;color:#fff}
    .busy.show{display:flex}
</style>
    @include('partials.js-i18n')
    @include('partials.qrmap-outline')
    @include('partials.qrmap-pathfinder')
</head>
<body>
<div class="app">
    <div class="topbar">
        <div class="brand">QRMap <small>{{ __('Tous les tracés') }} · {{ $site->name }}</small></div>
        <div class="top-actions">
            @include('partials.lang-switch', ['style' => 'margin-right:6px'])
            <button class="tbtn" onclick="toggleTheme()" aria-label="{{ __('Basculer le thème') }}" title="{{ __('Thème clair / sombre') }}" style="margin-right:4px">
                <svg class="moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                <svg class="sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.2" y1="4.2" x2="5.6" y2="5.6"/><line x1="18.4" y1="18.4" x2="19.8" y2="19.8"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.2" y1="19.8" x2="5.6" y2="18.4"/><line x1="18.4" y1="5.6" x2="19.8" y2="4.2"/></svg>
            </button>
            <a class="btn" href="{{ route('paths.editor', $site) }}" style="width:auto;margin:0;padding:9px 14px">{{ __('Un seul trajet') }}</a>
            <a class="btn" href="{{ route('plan-editor.index') }}" style="width:auto;margin:0;padding:9px 14px">{{ __('← Plans') }}</a>
            <button class="btn accent" id="saveBtn" style="width:auto;margin:0;padding:9px 18px" disabled>{{ __('Enregistrer') }}</button>
        </div>
    </div>

    <div class="panel">
        <label class="f" for="qrSel" style="margin-top:0">{{ __('QR code de départ') }}</label>
        <select class="f" id="qrSel"></select>

        <div class="sec">{{ __('Tracés de l\'étage') }} <span id="lineCount"></span></div>
        <label class="chk" style="margin-top:0"><input type="checkbox" id="allChk" checked> {{ __('Tout afficher') }}</label>
        <div class="lines" id="lineList"></div>

        <div id="selBlock" style="display:none">
            <div class="sec">{{ __('Tracé choisi') }}</div>
            <div class="stat" id="selInfo"></div>
            <label class="chk"><input type="checkbox" id="smoothChk"> {{ __('Lisser la courbe') }}</label>
            <button class="btn" id="autoBtn">{{ __('Revenir au calcul automatique') }}</button>
        </div>

        <div class="sec">{{ __('Ajustement') }}</div>
        <label class="chk" style="margin-top:0"><input type="checkbox" id="linkChk" checked> {{ __('Déplacer ensemble les tracés qui passent au même endroit') }}</label>
        <div class="help">
            {{ __('Cliquez un tracé, puis glissez un point. Le petit rond au milieu d\'un segment ajoute un point. Suppr retire le point choisi.') }}<br>
            {{ __('Cliquez encore au même endroit pour passer au tracé situé dessous.') }}
        </div>
    </div>

    <div class="stage">
        <div class="stage-bar"><div class="tabs" id="tabs"></div><span id="hint" style="margin-left:auto"></span></div>
        <div class="canvas-wrap">
            <svg class="editor" id="svg"></svg>
            <div class="zoombar">
                <button class="btn" id="undoBtn" title="{{ __('Annuler (Ctrl+Z)') }}" aria-label="{{ __('Annuler (Ctrl+Z)') }}" disabled>↶</button>
                <button class="btn" id="zoomOutBtn" title="{{ __('Dézoomer') }}" aria-label="{{ __('Dézoomer') }}">−</button>
                <button class="btn" id="zoomInBtn" title="{{ __('Zoomer') }}" aria-label="{{ __('Zoomer') }}">+</button>
                <button class="btn" id="fitBtn">{{ __('Tout voir') }}</button>
            </div>
            <div class="busy" id="busy"></div>
        </div>
    </div>
</div>
<div class="toast" id="toast"></div>
@verbatim
<script>
function applyTheme(t){document.documentElement.setAttribute('data-theme',t);try{localStorage.setItem('qrmap-theme',t);}catch(e){}}
function toggleTheme(){applyTheme((document.documentElement.getAttribute('data-theme')||'dark')==='dark'?'light':'dark');draw();}
(function(){let t='dark';try{t=localStorage.getItem('qrmap-theme')||'dark';}catch(e){}applyTheme(t);})();

const $=s=>document.querySelector(s),NS='http://www.w3.org/2000/svg',svg=$('#svg'),CFG=window.__CFG__,PF=window.QRMapPathfinder;
const CSRF=document.querySelector('meta[name="csrf-token"]').content;
const esc=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
function toast(m){const t=$('#toast');t.textContent=m;t.classList.add('show');clearTimeout(t._t);t._t=setTimeout(()=>t.classList.remove('show'),2200);}
const EN=document.documentElement.lang==='en',lbl=(o,k)=>(EN&&o[k+'_en'])||o[k];
const r2=v=>Math.round(v*100)/100,clamp=(v,a,b)=>Math.max(a,Math.min(b,v));

// ── Données ─────────────────────────────────────────────────────────────
// item : une destination. segs : ses tronçons { floor_id, role, pts, smooth, end_point, manual, auto }
//        manual = tracé fixé à la main ; auto = trajet calculé (pour y revenir)
// line : ce qui est dessiné sur l'étage ; plusieurs destinations peuvent partager
//        exactement le même tronçon (vers l'ascenseur) → une seule ligne.
let hover=null,data=null,items=[],lines=[],floorId=null,sel=null,selPt=-1,dirty=new Set(),undoStack=[],W=40,D=25;
const toPts=p=>(p||[]).map(q=>Array.isArray(q)?[+q[0],+q[1]]:[+q.x,+q.y]);
const floorOf=id=>data.floors[id];
const roomOf=(f,id)=>(f.rooms||[]).find(r=>String(r.id)===String(id));

async function loadQr(id){
    $('#busy').textContent=__t('Calcul des tracés…');$('#busy').classList.add('show');
    try{
        const res=await fetch(CFG.allUrl+'?qr_code_id='+encodeURIComponent(id),{headers:{Accept:'application/json'}});
        if(!res.ok)throw new Error('HTTP '+res.status);
        data=await res.json();
        W=+data.building.width_m||40;D=+data.building.depth_m||25;
        items=[];dirty.clear();undoStack=[];sel=null;selPt=-1;
        const dests=data.destinations.flatMap(g=>g.destinations);
        for(let i=0;i<dests.length;i++){
            const d=dests[i],ov=(data.overrides||{})[d.id]||null;
            const calc=o=>PF.route({floors:data.floors,qr:data.qr,dest:d,override:o,building:CFG.v3?data.building:null});
            const cur=calc(ov),auto=ov?calc(null):cur;
            if(!cur)continue;
            const saved=ov?((ov.segments&&ov.segments.length)?ov.segments:[ov]):[];
            items.push({id:d.id,pid:data.public_ids[d.id],dest:d,segs:cur.segments.map((s,k)=>({
                floor_id:s.floor_id,role:s.role,pts:toPts(s.path),smooth:!!s.smooth,
                end_point:(saved[k]&&saved[k].end_point)||null,
                manual:!!(saved[k]&&saved[k].waypoints&&saved[k].waypoints.length>=2),
                auto:toPts(auto.segments[k].path),
            }))});
            if(i%8===7){$('#busy').textContent=__t('Calcul des tracés…')+' '+(i+1)+' / '+dests.length;await new Promise(r=>setTimeout(r));}
        }
        floorId=data.qr.floor_id;buildTabs();setFloor(floorId);
    }catch(e){toast(__t('Échec :')+' '+e.message);}
    finally{$('#busy').classList.remove('show');}
}
function buildTabs(){
    const ids=[...new Set(items.flatMap(i=>i.segs.map(s=>s.floor_id)).concat(data.qr.floor_id))].sort((a,b)=>floorOf(a).level-floorOf(b).level);
    $('#tabs').innerHTML=ids.map(id=>`<button class="tab" data-f="${esc(id)}">${esc(lbl(floorOf(id),'label'))}</button>`).join('');
    document.querySelectorAll('.tab').forEach(b=>b.onclick=()=>setFloor(ids.find(i=>String(i)===b.dataset.f)));
}
function setFloor(id){
    floorId=id;sel=null;selPt=-1;hover=null;
    document.querySelectorAll('.tab').forEach(b=>b.classList.toggle('on',b.dataset.f===String(id)));
    buildLines();fit();
}
function buildLines(){
    const hidden=new Set(lines.filter(l=>l.hidden).map(l=>l.key)),groups=new Map();
    items.forEach(it=>it.segs.forEach((s,k)=>{
        if(String(s.floor_id)!==String(floorId))return;
        const lift=s.role==='vers_connecteur';
        const key=lift?'lift:'+s.smooth+JSON.stringify(s.pts):'d'+it.id;
        if(!groups.has(key))groups.set(key,{key,lift,members:[]});
        groups.get(key).members.push({it,s,k});
    }));
    lines=[...groups.values()].map((g,i)=>{
        const m=g.members[0],conn=g.lift?PF.findConnectorRoom(floorOf(floorId).rooms,{x:m.s.pts[0][0],y:m.s.pts[0][1]}):null;
        g.color=`hsl(${(i*137)%360} 78% ${document.documentElement.getAttribute('data-theme')==='light'?40:62}%)`;
        g.name=g.lift?'↕ '+((conn&&lbl(conn,'name'))||__t('ascenseur / escalier')):lbl(m.it.dest,'label');
        g.hidden=hidden.has(g.key);
        return g;
    });
    list();draw();
}
const main=l=>l.members[0].s;
const len=p=>{let m=0;for(let i=1;i<p.length;i++)m+=Math.hypot((p[i][0]-p[i-1][0])/100*W,(p[i][1]-p[i-1][1])/100*D);return m;};
const lineDirty=l=>l.members.some(m=>dirty.has(m.it.id));

function list(){
    hover=null;                                                      // les lignes sont recréées : « mouseleave » ne viendra pas
    $('#lineCount').textContent=lines.length?'('+lines.length+')':'';
    $('#allChk').checked=lines.every(l=>!l.hidden);
    $('#lineList').innerHTML=lines.length?lines.map((l,i)=>`<div class="ln-row ${l===sel?'on':''} ${l.hidden?'off':''}" data-i="${i}">
        <input type="checkbox" ${l.hidden?'':'checked'} aria-label="${esc(l.name)}"><span class="sw" style="background:${l.color}"></span>
        <span class="nm">${esc(l.name)}<small>${Math.round(len(main(l).pts))} m · ${main(l).manual?__t('ajusté à la main'):__t('automatique')}${l.members.length>1?' · '+__t(':n destinations',{n:l.members.length}):''}</small></span>
        ${lineDirty(l)?`<span class="dot" title="${__t('modifié')}"></span>`:''}</div>`).join(''):'<div class="help">'+__t('Aucun tracé sur cet étage.')+'</div>';
    document.querySelectorAll('.ln-row').forEach(r=>{
        const l=lines[+r.dataset.i];
        r.querySelector('input').onclick=e=>{e.stopPropagation();l.hidden=!e.target.checked;if(l.hidden&&sel===l)select(null);else{list();draw();}};
        r.onclick=()=>{l.hidden=false;select(l===sel?null:l);};
        r.onmouseenter=()=>{hover=l;draw();};r.onmouseleave=()=>{hover=null;draw();};
    });
    $('#selBlock').style.display=sel?'':'none';
    if(sel){const s=main(sel);$('#selInfo').textContent=sel.name+' — '+s.pts.length+' '+__t('points');$('#smoothChk').checked=s.smooth;$('#autoBtn').disabled=!s.manual;}
    $('#saveBtn').disabled=!dirty.size;
    $('#saveBtn').textContent=dirty.size?__t('Enregistrer (:n)',{n:dirty.size}):__t('Enregistrer');
    $('#undoBtn').disabled=!undoStack.length;
}
function select(l){sel=l;selPt=-1;list();draw();}

// ── Vue (en mètres × 20) ────────────────────────────────────────────────
const S=20,view={cx:0,cy:0,u:1};
const X=p=>p/100*W*S,Y=p=>p/100*D*S;
const size=()=>{const r=svg.getBoundingClientRect();return {w:Math.max(50,r.width),h:Math.max(50,r.height),l:r.left,t:r.top};};
function fit(){const z=size();view.u=Math.max(W*S/Math.max(60,z.w-70),D*S/Math.max(60,z.h-110));view.cx=W*S/2;view.cy=D*S/2;draw();}
function zoomAt(x,y,f){const z=size(),dx=x-z.l-z.w/2,dy=y-z.t-z.h/2,n=clamp(view.u/f,S/600,Math.max(W,D)*S/60);view.cx+=dx*(view.u-n);view.cy+=dy*(view.u-n);view.u=n;draw();}
function pt(e){const z=size();return [(view.cx+(e.clientX-z.l-z.w/2)*view.u)/S/W*100,(view.cy+(e.clientY-z.t-z.h/2)*view.u)/S/D*100];}
const px=(a,b)=>Math.hypot((a[0]-b[0])/100*W,(a[1]-b[1])/100*D)*S/view.u;       // distance à l'écran
const mt=(a,b)=>Math.hypot((a[0]-b[0])/100*W,(a[1]-b[1])/100*D);                 // distance en mètres
function onSeg(p,a,b){const s=[W/100,D/100],ax=a[0]*s[0],ay=a[1]*s[1],dx=b[0]*s[0]-ax,dy=b[1]*s[1]-ay,t=clamp(((p[0]*s[0]-ax)*dx+(p[1]*s[1]-ay)*dy)/(dx*dx+dy*dy||1),0,1);return [(ax+t*dx)/s[0],(ay+t*dy)/s[1]];}

function add(t,a,p){const e=document.createElementNS(NS,t);for(const k in a)e.setAttribute(k,a[k]);(p||svg).appendChild(e);return e;}
function pathD(p,smooth){
    const P=p.map(q=>[X(q[0]),Y(q[1])]);
    if(!smooth||P.length<3)return 'M '+P.map(q=>q.join(' ')).join(' L ');
    let d='M '+P[0].join(' ');
    for(let i=0;i<P.length-1;i++){const a=P[i-1]||P[i],b=P[i],c=P[i+1],e=P[i+2]||c;d+=` C ${b[0]+(c[0]-a[0])/6} ${b[1]+(c[1]-a[1])/6}, ${c[0]-(e[0]-b[0])/6} ${c[1]-(e[1]-b[1])/6}, ${c[0]} ${c[1]}`;}
    return d;
}
function draw(){
    if(!data)return;
    const z=size(),u=view.u,f=floorOf(floorId);
    svg.setAttribute('viewBox',`${view.cx-z.w*u/2} ${view.cy-z.h*u/2} ${z.w*u} ${z.h*u}`);
    svg.innerHTML='';
    if(QRMapOutline.valid(f.outline))add('path',{class:'slab',d:QRMapOutline.path(f.outline,X,Y)});
    else add('rect',{class:'slab',x:0,y:0,width:W*S,height:D*S,style:'stroke-width:1'});
    (f.rooms||[]).forEach(r=>{
        const g=add('g',{class:'room '+(['circ','pass','conn'].includes(PF.zoneOf(r))?'open':'salle')}),x=X(r.x),y=Y(r.y),w=X(r.w),h=Y(r.h);
        if(r.shape==='circle')add('ellipse',{class:'body',cx:x+w/2,cy:y+h/2,rx:w/2,ry:h/2},g);
        else if(r.shape==='poly'&&Array.isArray(r.points)&&r.points.length>=3)add('polygon',{class:'body',points:r.points.map(q=>X(q[0])+','+Y(q[1])).join(' ')},g);
        else add('rect',{class:'body',x,y,width:w,height:h},g);
        const n=lbl(r,'name')||'',room=Math.floor((w/u-6)/6.4);
        if(n&&h/u>13&&room>=4)add('text',{class:'lbl',x:x+w/2,y:y+h/2,style:`font-size:${11*u}px`},g).textContent=n.length>room?n.slice(0,room-1)+'…':n;
        PF.doorsOf(r).forEach(d=>add('circle',{class:'door',cx:X(d.x),cy:Y(d.y),r:3.5*u},g));
    });
    const top=hover||sel;
    lines.forEach(l=>{if(!l.hidden&&l!==top&&l!==sel)trace(l,top?.28:.9,3);});
    if(sel&&sel!==top)trace(sel,.6,4);
    if(top&&!top.hidden)trace(top,1,5);
    // Départ
    const q=lines.length?main(lines[0]).pts[0]:null,onQr=String(floorId)===String(data.qr.floor_id);
    const st=onQr?[data.qr.pos_x,data.qr.pos_y]:q;
    if(st){add('circle',{cx:X(st[0]),cy:Y(st[1]),r:12*u,fill:'var(--accent2)',stroke:'var(--bg2)','stroke-width':2,'pointer-events':'none'});add('text',{x:X(st[0]),y:Y(st[1]),'text-anchor':'middle','dominant-baseline':'central','pointer-events':'none',style:`font:700 ${9*u}px var(--mono);fill:#fff`}).textContent=onQr?'QR':'↕';}
    if(sel&&!sel.hidden)handles();
}
function trace(l,o,w){
    const s=main(l),e=s.pts[s.pts.length-1],d=pathD(s.pts,s.smooth);
    if(o===1)add('path',{class:'tr',d,stroke:'var(--bg)','stroke-width':w+4,opacity:.7});
    add('path',{class:'tr',d,stroke:l.color,'stroke-width':w,opacity:o,'stroke-dasharray':s.manual?'none':'9 5'});
    add('circle',{cx:X(e[0]),cy:Y(e[1]),r:(o===1?6:4)*view.u,fill:l.color,opacity:o,'pointer-events':'none'});
}
function handles(){
    const s=main(sel),u=view.u,n=s.pts.length;
    for(let i=0;i<n-1;i++){const a=s.pts[i],b=s.pts[i+1];if(px(a,b)>34)add('circle',{class:'hd mid',cx:X((a[0]+b[0])/2),cy:Y((a[1]+b[1])/2),r:4.5*u,stroke:sel.color,'data-m':i});}
    s.pts.forEach((p,i)=>{
        if(i===0||(i===n-1&&sel.lift))return;                       // le QR et l'ascenseur ne bougent pas
        add('circle',{class:'hd'+(i===selPt?' on':''),cx:X(p[0]),cy:Y(p[1]),r:(i===n-1?9:7)*u,stroke:sel.color,'data-p':i});
    });
}

// ── Modifications ───────────────────────────────────────────────────────
const LINK=.7;                                                      // mètres : « au même endroit »
function snapshot(){undoStack.push(JSON.stringify({dirty:[...dirty],segs:items.map(i=>i.segs.map(s=>({pts:s.pts,smooth:s.smooth,manual:s.manual,end_point:s.end_point})))}));if(undoStack.length>50)undoStack.shift();}
function undo(){
    if(!undoStack.length||drag)return;
    const o=JSON.parse(undoStack.pop());dirty=new Set(o.dirty);
    items.forEach((it,i)=>it.segs.forEach((s,k)=>Object.assign(s,o.segs[i][k])));
    const id=sel&&sel.members[0].it.id;buildLines();sel=lines.find(l=>l.members.some(m=>m.it.id===id))||null;selPt=-1;list();draw();
}
/** Applique une modification à toutes les destinations de la ligne. */
function setLine(l,pts){l.members.forEach(m=>{m.s.pts=pts.map(p=>[...p]);m.s.manual=true;dirty.add(m.it.id);});}
const doorsFor=l=>{const m=l.members[0],r=roomOf(floorOf(floorId),m.it.dest.room_id);return l.lift||!r?[]:PF.doorsOf(r);};

let drag=null,pan=null,pinch=null;const ptrs=new Map();
/** Points des autres tracés visibles qui se trouvent au même endroit : ils suivront. */
function linked(p,insert){
    if(!$('#linkChk').checked)return [];
    const out=[];
    lines.forEach(l=>{
        if(l===sel||l.hidden)return;
        const pts=main(l).pts.map(q=>[...q]);
        let i=pts.findIndex((q,k)=>k>0&&k<pts.length-1&&mt(q,p)<LINK);
        if(i<0&&insert){
            // le tracé passe ici sans y avoir de point : on lui en ajoute un
            for(let k=0;k<pts.length-1;k++)if(mt(onSeg(p,pts[k],pts[k+1]),p)<LINK&&mt(pts[k],p)>LINK&&mt(pts[k+1],p)>LINK){pts.splice(k+1,0,[...p]);i=k+1;break;}
        }
        if(i>0)out.push({l,i,pts});
    });
    return out;
}
function near(p){                                                    // tracés sous le curseur, du plus proche au plus loin
    return lines.filter(l=>!l.hidden).map(l=>{const q=main(l).pts;let d=Infinity;for(let i=0;i<q.length-1;i++)d=Math.min(d,px(onSeg(p,q[i],q[i+1]),p));return {l,d};}).filter(o=>o.d<11).sort((a,b)=>a.d-b.d).map(o=>o.l);
}
const pinchState=()=>{const [a,b]=[...ptrs.values()];return {x:(a.x+b.x)/2,y:(a.y+b.y)/2,d:Math.max(10,Math.hypot(a.x-b.x,a.y-b.y))};};
svg.addEventListener('pointerdown',e=>{
    if(!data)return;
    ptrs.set(e.pointerId,{x:e.clientX,y:e.clientY});try{svg.setPointerCapture(e.pointerId);}catch(_){}
    if(ptrs.size>=2){drag=null;pan=null;if(ptrs.size===2)pinch=pinchState();return;}
    const h=e.target.dataset||{};
    if(e.button===0&&sel&&(h.p!==undefined||h.m!==undefined)){
        const mid=h.m!==undefined,i=mid?+h.m+1:+h.p;
        const pts=main(sel).pts.map(p=>[...p]);
        const at=mid?[(pts[i-1][0]+pts[i][0])/2,(pts[i-1][1]+pts[i][1])/2]:pts[i];
        if(mid)pts.splice(i,0,at);
        const last=i===pts.length-1;
        drag={i,pts,last,start:[e.clientX,e.clientY],moved:false,others:last?[]:linked(at,true)};
        selPt=mid?-1:i;draw();return;
    }
    pan={x:e.clientX,y:e.clientY,moved:false,at:pt(e)};
});
svg.addEventListener('pointermove',e=>{
    if(ptrs.has(e.pointerId))ptrs.set(e.pointerId,{x:e.clientX,y:e.clientY});
    if(pinch&&ptrs.size>=2){const n=pinchState();view.cx-=(n.x-pinch.x)*view.u;view.cy-=(n.y-pinch.y)*view.u;const f=n.d/pinch.d;pinch=n;zoomAt(n.x,n.y,f);return;}
    if(pan){
        const dx=e.clientX-pan.x,dy=e.clientY-pan.y;if(!pan.moved&&Math.hypot(dx,dy)<4)return;
        pan.moved=true;pan.x=e.clientX;pan.y=e.clientY;view.cx-=dx*view.u;view.cy-=dy*view.u;svg.classList.add('panning');draw();return;
    }
    if(!drag)return;
    if(!drag.moved){
        if(Math.hypot(e.clientX-drag.start[0],e.clientY-drag.start[1])<4)return;
        drag.moved=true;snapshot();selPt=drag.i;
        if(drag.others.length)$('#hint').textContent=__t(':n tracés déplacés ensemble',{n:drag.others.length+1});
    }
    let p=pt(e).map(v=>r2(clamp(v,0,100)));
    if(drag.last){const ds=doorsFor(sel).map(d=>[d.x,d.y]);if(ds.length)p=ds.reduce((a,b)=>mt(b,p)<mt(a,p)?b:a);}   // l'arrivée reste sur une porte
    else{                                                            // angle droit facile : s'aligne sur les points voisins
        const q=drag.pts,tol=7*view.u/S;
        [q[drag.i-1],q[drag.i+1]].forEach(n=>{if(!n)return;if(Math.abs(n[0]-p[0])/100*W<tol)p[0]=n[0];if(Math.abs(n[1]-p[1])/100*D<tol)p[1]=n[1];});
    }
    drag.pts[drag.i]=p;setLine(sel,drag.pts);
    if(drag.last)sel.members.forEach(m=>{m.s.end_point={x:p[0],y:p[1]};});
    drag.others.forEach(o=>{o.pts[o.i]=[...p];setLine(o.l,o.pts);});
    draw();
});
function up(e){
    ptrs.delete(e.pointerId);if(ptrs.size<2)pinch=null;
    if(pan){
        const p=pan;pan=null;svg.classList.remove('panning');
        if(!p.moved&&e.type==='pointerup'){const c=near(p.at),i=c.indexOf(sel);select(c.length?c[(i+1)%c.length]:null);}
        return;
    }
    if(drag){drag=null;$('#hint').textContent='';list();draw();}
}
svg.addEventListener('pointerup',up);svg.addEventListener('pointercancel',up);
svg.addEventListener('wheel',e=>{e.preventDefault();zoomAt(e.clientX,e.clientY,Math.exp(-clamp(e.deltaY*(e.deltaMode===1?16:1),-240,240)*(e.ctrlKey?.01:.0018)));},{passive:false});
function removePoint(){
    if(!sel||selPt<1||selPt>=main(sel).pts.length-1)return;
    const p=main(sel).pts[selPt],others=linked(p,false);snapshot();
    setLine(sel,main(sel).pts.filter((_,i)=>i!==selPt));
    others.forEach(o=>setLine(o.l,o.pts.filter((_,i)=>i!==o.i)));
    selPt=-1;list();draw();
}
document.addEventListener('keydown',e=>{
    if(/select|textarea/i.test(e.target.tagName))return;
    if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='z'){e.preventDefault();undo();}
    else if(e.key==='Delete'||e.key==='Backspace'){e.preventDefault();removePoint();}
    else if(e.key==='Escape')select(null);
});
$('#undoBtn').onclick=undo;$('#fitBtn').onclick=fit;
$('#zoomInBtn').onclick=()=>{const z=size();zoomAt(z.l+z.w/2,z.t+z.h/2,1.3);};$('#zoomOutBtn').onclick=()=>{const z=size();zoomAt(z.l+z.w/2,z.t+z.h/2,1/1.3);};
$('#allChk').onchange=e=>{lines.forEach(l=>l.hidden=!e.target.checked);if(!e.target.checked)sel=null;list();draw();};
$('#smoothChk').onchange=e=>{if(!sel)return;snapshot();const v=e.target.checked;setLine(sel,main(sel).pts);sel.members.forEach(m=>m.s.smooth=v);list();draw();};
$('#autoBtn').onclick=()=>{
    if(!sel)return;snapshot();
    sel.members.forEach(m=>{m.s.pts=m.s.auto.map(p=>[...p]);m.s.manual=false;m.s.smooth=false;m.s.end_point=null;dirty.add(m.it.id);});
    const id=sel.members[0].it.id;buildLines();sel=lines.find(l=>l.members.some(m=>m.it.id===id))||null;selPt=-1;list();draw();
};

// ── Enregistrement : seulement les destinations modifiées ───────────────
$('#saveBtn').onclick=async()=>{
    const b=$('#saveBtn');b.disabled=true;b.textContent=__t('Enregistrement…');
    const seg=s=>({floor_id:s.floor_id,role:s.role,smooth:!!s.smooth,end_point:s.end_point,waypoints:s.manual?s.pts.map(p=>({x:r2(p[0]),y:r2(p[1])})):null});
    try{
        const list0=items.filter(i=>dirty.has(i.id));
        const res=await fetch(CFG.saveUrl,{method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json','X-CSRF-TOKEN':CSRF},
            body:JSON.stringify({qr_code_id:$('#qrSel').value,items:list0.map(i=>({destination_id:i.pid,segments:i.segs.some(s=>s.manual||s.end_point)?i.segs.map(seg):null}))})});
        const j=await res.json().catch(()=>({}));
        if(!res.ok)throw new Error(j.message||'HTTP '+res.status);
        dirty.clear();undoStack=[];toast(__t(':n tracés enregistrés',{n:j.saved}));
    }catch(e){toast(__t('Échec :')+' '+e.message);}
    list();
};
window.addEventListener('beforeunload',e=>{if(dirty.size){e.preventDefault();e.returnValue='';}});

$('#qrSel').innerHTML=CFG.origins.map(o=>`<option value="${esc(o.id)}">${esc(o.label)} (N${esc(o.level)})</option>`).join('');
let curQr=$('#qrSel').value;
$('#qrSel').onchange=()=>{
    if(dirty.size&&!confirm(__t('Des tracés modifiés ne sont pas enregistrés. Continuer sans enregistrer ?'))){$('#qrSel').value=curQr;return;}
    curQr=$('#qrSel').value;loadQr(curQr);
};
new ResizeObserver(()=>draw()).observe(svg);
if(curQr)loadQr(curQr);else $('#lineList').innerHTML='<div class="help">'+__t('Posez d\'abord un QR code dans l\'éditeur de plan.')+'</div>';
</script>
@endverbatim
</body>
</html>
