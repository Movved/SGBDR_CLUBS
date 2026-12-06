<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Activités parauniversitaires') - {{ config('app.name') }}</title>
    <style>
        :root { --bleu:#1f3864; --gris:#f3f4f6; --bord:#d1d5db; --ok:#166534; --err:#b91c1c; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, sans-serif; background:var(--gris); color:#111827; }
        header { background:var(--bleu); color:#fff; padding:.75rem 1.5rem; display:flex; gap:1.5rem; align-items:center; }
        header a { color:#fff; text-decoration:none; }
        header .spacer { flex:1; }
        header form { margin:0; }
        main { max-width:960px; margin:1.5rem auto; padding:0 1rem; }
        .card { background:#fff; border:1px solid var(--bord); border-radius:8px; padding:1.25rem; margin-bottom:1rem; }
        h1 { margin-top:0; font-size:1.4rem; } h2 { font-size:1.1rem; }
        table { width:100%; border-collapse:collapse; } th,td { text-align:left; padding:.5rem; border-bottom:1px solid var(--bord); }
        label { display:block; margin:.75rem 0 .25rem; font-weight:600; }
        input[type=text], input[type=email], input[type=password], select { width:100%; padding:.5rem; border:1px solid var(--bord); border-radius:6px; }
        button, .btn { background:var(--bleu); color:#fff; border:0; border-radius:6px; padding:.5rem 1rem; cursor:pointer; text-decoration:none; display:inline-block; font-size:1rem; }
        button.lien { background:none; padding:0; text-decoration:underline; }
        .ok { color:var(--ok); } .erreur { color:var(--err); font-size:.9rem; }
        .grille { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:1rem; }
        .chiffre { font-size:2rem; font-weight:700; color:var(--bleu); }
        .badge { background:var(--gris); border:1px solid var(--bord); border-radius:999px; padding:.1rem .6rem; font-size:.85rem; }
    </style>
</head>
<body>
@auth
    <header>
        <strong>{{ config('app.name') }}</strong>
        <a href="{{ route('dashboard') }}">Tableau de bord</a>
        @if(auth()->user()->aLeRole('ADMINISTRATEUR'))
            <a href="{{ route('admin.utilisateurs.index') }}">Utilisateurs</a>
        @endif
        <span class="spacer"></span>
        <span>{{ auth()->user()->nom_complet }} <span class="badge" style="color:#111">{{ auth()->user()->role->libelle }}</span></span>
        <form method="POST" action="{{ route('logout') }}">@csrf <button class="lien" type="submit">Déconnexion</button></form>
    </header>
@endauth
<main>
    @if(session('ok')) <p class="ok">{{ session('ok') }}</p> @endif
    @yield('content')
</main>
</body>
</html>
