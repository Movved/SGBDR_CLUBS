<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title') · Plannit</title>
    <link rel="icon" href="{{ asset('images/plannit-icon.png') }}">
    @vite('resources/css/app.css')
    <style>
        body{font-family:"Inter","Inter Variable",system-ui,sans-serif}
        h1,h2,h3,strong{color:#172B4D}
        h2,h3{font-size:20px;font-weight:600}
        .panel{background:white;border:1px solid #e2e8f0;border-radius:16px;padding:clamp(16px,2vw,26px);min-width:0}
        .action,button{display:inline-flex;align-items:center;justify-content:center;gap:8px;font-size:15px;font-weight:600;border-radius:9px;padding:10px 16px;cursor:pointer}
        .action{color:white;background:#0F766E}
        .action:hover{background:#115e59}
        input,select,textarea{border:1px solid #cbd5e1;border-radius:9px;padding:10px 12px;min-width:0;max-width:100%;background:white}
        :focus-visible{outline:3px solid #0d9488;outline-offset:3px}
        th,td{text-align:left;padding:15px 12px;border-bottom:1px solid #e2e8f0}
        th,small,time{font-size:14px;font-weight:500;color:#475569}
        th{background:#F5F7FA}table{width:100%}
        .link{color:#0F766E;font-weight:600;font-size:15px}
        .link:hover{text-decoration:underline}
        @media print{aside,header,form,.no-print,button{display:none!important}main{padding:0!important}body{background:white!important}.panel{break-inside:avoid}}
            body{margin:0;background:#F5F7FA}
        #pl-shell{--side:256px;--navy:#172B4D;--line:rgba(255,255,255,.11)}
        #pl-side,.pl-head,#pl-directory{box-sizing:border-box;line-height:1.4}
        #pl-side{position:fixed;inset:0 auto 0 0;z-index:40;width:var(--side);display:flex;flex-direction:column;background:var(--navy);color:white;overflow:auto;scrollbar-width:thin;scrollbar-color:#526580 transparent}
        #pl-side a,#pl-side button{color:inherit;text-decoration:none}
        #pl-side svg,.pl-head svg{width:18px;height:18px;flex:none;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
        .pl-brand,.pl-head,.pl-brand a,.pl-item,.pl-user{display:flex;align-items:center}
        .pl-brand,.pl-head{height:64px;flex:none}
        .pl-brand{padding:0 16px 0 20px;justify-content:space-between;border-bottom:1px solid var(--line)}
        .pl-brand a{gap:12px;font-size:16px;font-weight:700}
        .pl-brand img{width:32px;height:32px;object-fit:contain}
        #pl-toggle,#pl-open{padding:0;width:30px;height:30px;border:1px solid rgba(255,255,255,.16);border-radius:6px;background:transparent;color:#d2dbe8}
        #pl-toggle svg{width:15px}
        #pl-side nav{flex:1 0 auto;padding:4px 12px 16px}
        .pl-group{margin-top:24px}
        .pl-group p{margin:0 12px 8px;color:#9caec5;text-transform:uppercase;font-size:12px;font-weight:700;letter-spacing:.035em}
        .pl-item{min-height:44px;gap:12px;padding:0 13px;border-radius:8px;font-size:15px;font-weight:600;margin-top:3px;white-space:nowrap}
        #pl-side .pl-item:hover,#pl-toggle:hover{background:#ffffff16}
        #pl-side .pl-item[aria-current]{background:#CCFBF1;color:var(--navy)}
        #pl-side footer{padding:14px 12px 12px;border-top:1px solid var(--line)}
        .pl-user{gap:10px;margin-bottom:12px;font-size:14px;font-weight:600}
        .pl-avatar{display:grid;place-items:center;flex:none;width:36px;height:36px;background:#ffffff24;border-radius:8px;font-size:13px}
        .pl-id{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .pl-id small{display:block;color:#b5c2d7;text-transform:uppercase;font-size:12px;margin-top:2px}
        #pl-side footer button{width:100%;background:#ffffff1a;border:1px solid #ffffff26;padding:7px;border-radius:8px;font-size:14px}
        #pl-side footer button:hover{background:#ffffff2b}
        #pl-side footer svg,#pl-open{display:none}
        #pl-shell main{margin-left:var(--side);min-width:0}
        .pl-head{background:white;color:var(--navy);padding:0 28px;border-bottom:1px solid #e5e7eb;gap:12px;text-transform:uppercase;font-size:14px;font-weight:600;letter-spacing:.055em}
        #pl-clock{margin-left:auto;text-align:right;white-space:nowrap;letter-spacing:0;font-variant-numeric:tabular-nums;line-height:1.25}
        #pl-clock b{display:block;color:var(--navy);font-size:14px}
        #pl-clock span{font-size:12px;color:#64748b}
        #pl-directory{margin:auto;width:min(92vw,420px);max-height:75vh;padding:20px;border:0;border-radius:14px;color:#172B4D;background:white}
        #pl-directory form{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
        #pl-directory a{display:block;padding:12px;border-top:1px solid #e2e8f0;color:#0F766E;font-weight:600}
        #pl-directory a:hover{background:#CCFBF1}
        #pl-directory::backdrop,#pl-shade{background:#172b4d75}
        #pl-shade{position:fixed;inset:0;z-index:39}
        @media(min-width:961px){
            #pl-shell.compact{--side:72px}
            .compact .pl-brand{padding:0;justify-content:center}
            .compact .pl-brand a,.compact .pl-group p,.compact .pl-item span,.compact .pl-id,.compact footer button span{display:none}
            .compact #pl-toggle svg{transform:rotate(180deg)}
            .compact .pl-item,.compact .pl-user{justify-content:center}
            .compact #pl-side footer svg{display:block}
        }
        @media(max-width:960px){
            #pl-shell main{margin-left:0}
            #pl-side{display:none;max-width:90vw}
            #pl-shell.open #pl-side{display:flex}
            #pl-open{display:inline-flex;color:#172B4D;border-color:#cbd5e1;flex:none}
            .pl-head{padding:0 14px;font-size:12px;letter-spacing:.02em}
            #pl-clock span{font-size:10px}
        }
        @media print{#pl-shell .pl-head,#pl-shell #pl-side,#pl-shade,#pl-directory{display:none!important}#pl-shell main{margin:0}}
    </style>
</head>
<body class="min-h-screen bg-[#F5F7FA] text-base text-[#334155]">
@php
    $account = auth()->user();
    $fullName = trim(($account->prenom ?? '').' '.($account->nom ?? '')) ?: ($account->name ?? $account->email ?? 'Responsable');
    $initials = collect(preg_split('/\s+/u', $fullName))->take(2)->map(fn($word)=>mb_substr($word,0,1))->implode('');
    $pending = request()->routeIs('responsable.demandes.show') || (request()->routeIs('responsable.activites') && request('statut')==='VALIDEE_PARRAIN');
    $groups = [
        'Responsable'=>[
            ['responsable.dashboard','Accueil responsable','M3 10 12 2l9 8v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Z'],
            ['responsable.activites','Activités','M5 3h14q2 0 2 2v14q0 2-2 2H5q-2 0-2-2V5q0-2 2-2ZM3 9h18'],
            ['pending','Demandes à examiner','M8 4H4v17h16V4h-4M8 2h8v5H8z M8 14l3 3 5-6'],
            ['responsable.documents','Documents','M2 5h8l2 3h10v12H2z'],
            ['responsable.historique','Historique','M3 11a9 9 0 1 1 2 7M3 5v6h6m3-4v6l4 2'],
            ['responsable.statistiques','Statistiques','M4 20V10m8 10V4m8 16v-7'],
        ],
        'Partagé'=>[
            ['calendrier.index','Calendrier','M5 5h14q2 0 2 2v12q0 2-2 2H5q-2 0-2-2V7q0-2 2-2ZM7 2v6m10-6v6M3 11h18'],
            ['directory','Trombinoscope','M15 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M8.5 3a4 4 0 1 1 0 8 4 4 0 1 1 0-8M16 3a4 4 0 0 1 0 8M22 21v-2a4 4 0 0 0-4-4'],
            ['notifications.index','Notifications','M4 17h16c-2-2-2-5-2-8a6 6 0 0 0-12 0c0 3 0 6-2 8M10 21q2 2 4 0'],
            ['profil.edit','Mon profil','M4 21v-2q0-5 5-5h6q5 0 5 5v2M12 2a4 4 0 1 1 0 8 4 4 0 1 1 0-8'],
        ],
    ];
    $organisations = \Illuminate\Support\Facades\DB::table('organisations')->get()->sortBy(fn($o)=>$o->nom ?? $o->nom_organisation ?? '');
@endphp
<div id="pl-shell">
<aside id="pl-side" aria-label="Menu Plannit">
    <div class="pl-brand">
        <a href="{{ route('responsable.dashboard') }}" aria-label="Plannit — Accueil responsable">
            <img src="{{ asset('images/plannit-icon.png') }}" alt="" width="32" height="32">
            <span>Plannit</span>
        </a>
        <button id="pl-toggle" type="button" aria-controls="pl-side" aria-label="Réduire le menu" aria-expanded="true">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4m7-7-7 7 7 7"/></svg>
        </button>
    </div>
    <nav aria-label="Navigation principale">
        @foreach($groups as $group=>$entries)
            <div class="pl-group">
                <p>{{ $group }}</p>
                @foreach($entries as [$key,$label,$path])
                    @php
                        $active = $key==='pending' ? $pending : (!$pending && request()->routeIs($key));
                        $url = match($key) {
                            'pending'=>route('responsable.activites',['statut'=>'VALIDEE_PARRAIN']),
                            'directory'=>'#pl-directory',
                            default=>route($key),
                        };
                    @endphp
                    <a class="pl-item" href="{{ $url }}" aria-label="{{ $label }}" title="{{ $label }}"
                       @if($active) aria-current="page" @endif
                       @if($key==='directory') id="pl-directory-open" aria-haspopup="dialog" @endif>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"/></svg>
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>
    <footer>
        <a class="pl-user" href="{{ route('profil.edit') }}" title="{{ $fullName }}">
            <span class="pl-avatar">{{ mb_strtoupper($initials) }}</span>
            <span class="pl-id">{{ $fullName }}<small>Responsable</small></span>
        </a>
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <button type="submit" title="Déconnexion" aria-label="Déconnexion">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 3H4v18h6M9 12h12m-5-5 5 5-5 5"/></svg>
                <span>Déconnexion</span>
            </button>
        </form>
    </footer>
</aside>
<div id="pl-shade" hidden></div>
<dialog id="pl-directory" aria-labelledby="pl-directory-title">
    <form method="dialog"><h2 id="pl-directory-title">Trombinoscope</h2><button type="submit" class="link">Fermer</button></form>
    @forelse($organisations as $org)
        @php
            $orgId = $org->id_organisation ?? $org->id ?? null;
        @endphp
        @if($orgId)
            <a href="{{ route('organisations.trombinoscope',['id'=>$orgId]) }}">{{ $org->nom ?? $org->nom_organisation ?? $org->libelle ?? 'Organisation '.$orgId }}</a>
        @endif
    @empty
        <p>Aucune organisation disponible.</p>
    @endforelse
</dialog>
<main>
    <header class="pl-head">
        <button id="pl-open" type="button" aria-label="Ouvrir le menu" aria-controls="pl-side" aria-expanded="false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
        </button>
        <div>@if(request()->routeIs('responsable.dashboard'))Accueil responsable@else @yield('title') @endif</div>
        <time id="pl-clock"><b></b><span></span></time>
    </header>
    <div class="mx-auto max-w-screen-2xl space-y-6 p-4 sm:p-7">
        <div class="panel"><h1 class="text-[28px] font-bold tracking-tight">@yield('title')</h1>
            <p class="mt-1 text-slate-600">@yield('subtitle')</p></div>
        @if(session('success'))
            <p role="status" class="rounded-xl bg-[#DCFCE7] p-4 text-[#166534]">{{ session('success') }}</p>
        @endif
        @if($errors->any())
            <div role="alert" class="rounded-xl bg-[#FEE2E2] p-4 text-[#991B1B]">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif
        @yield('content')
    </div>
</main>
</div>
<script>
(() => {
    const byId = id => document.getElementById('pl-' + id);
    const shell = byId('shell'), open = byId('open'), toggle = byId('toggle');
    const mobile = matchMedia('(max-width:960px)');
    const clock = byId('clock');
    const formatTime = new Intl.DateTimeFormat('fr-FR',{timeZone:'Africa/Casablanca',hour:'2-digit',minute:'2-digit',second:'2-digit'});
    const formatDate = new Intl.DateTimeFormat('fr-FR',{timeZone:'Africa/Casablanca',weekday:'short',day:'2-digit',month:'short'});
    function tick() {
        const now = new Date();
        clock.dateTime = now.toISOString();
        clock.querySelector('b').textContent = formatTime.format(now);
        clock.querySelector('span').textContent = formatDate.format(now);
    }
    tick();
    setInterval(tick,1000);
    function drawer(show) {
        shell.classList.toggle('open',show);
        byId('shade').hidden = !show;
        shell.querySelector('main').inert = show;
        open.setAttribute('aria-expanded',String(show));
        if (show) toggle.focus();
        else if (mobile.matches) open.focus();
    }
    function sync() {
        const compact = !mobile.matches && shell.classList.contains('compact');
        toggle.setAttribute('aria-expanded',String(!compact));
        toggle.setAttribute('aria-label',mobile.matches?'Fermer le menu':compact?'Développer le menu':'Réduire le menu');
        toggle.title = toggle.getAttribute('aria-label');
    }
    open.onclick = () => drawer(true);
    byId('shade').onclick = () => drawer(false);
    toggle.onclick = () => {
        if (mobile.matches) drawer(false);
        else shell.classList.toggle('compact');
        sync();
    };
    mobile.addEventListener('change',()=>{ drawer(false); sync(); });
    document.addEventListener('keydown',e=>{
        if (e.key==='Escape' && shell.classList.contains('open') && !byId('directory').open) drawer(false);
    });
    byId('directory-open').onclick = e => {
        e.preventDefault();
        byId('directory').showModal();
    };
    sync();
})();
</script>
</body>
</html>
