<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Accueil') - Plannit</title>
    <link rel="icon" type="image/png" href="{{ asset('images/plannit-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
</head>
<body>
@auth
    @php
        $u = auth()->user();
        $initiales = mb_strtoupper(mb_substr($u->prenom, 0, 1).mb_substr($u->nom, 0, 1));
        $nbNotifsNonLues = $u->notifications()->where('lue', false)->count();
        $premierOrgId = \Illuminate\Support\Facades\DB::table('organisations')->where('actif', true)->orderBy('id_organisation')->value('id_organisation');
    @endphp
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a class="sidebar-brand" href="{{ route('dashboard') }}">
                    <img src="{{ asset('images/plannit-icon.png') }}" alt="Plannit" class="sidebar-logo-img">
                    <span class="brand-text">Plannit</span>
                </a>
                <button type="button" class="sidebar-toggle" id="sidebarToggle" title="Réduire le menu" aria-label="Réduire le menu">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5"></path>
                        <path d="M12 19l-7-7 7-7"></path>
                    </svg>
                </button>
            </div>

            <nav class="sidebar-nav">
                {{-- PRÉSIDENT DU CLUB --}}
                @if($u->estPresidentClub())
                    <div class="sidebar-section">Mon club</div>
                    <a href="{{ route('club.dashboard') }}" class="nav-link {{ request()->routeIs('club.dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path></svg>
                        <span class="nav-text">Accueil club</span>
                    </a>
                    <a href="{{ route('club.activites.index') }}" class="nav-link {{ request()->routeIs('club.activites.index', 'club.activites.show', 'club.activites.edit', 'club.activites.reservations.*', 'club.activites.bilan.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        <span class="nav-text">Mes activités</span>
                    </a>
                    <a href="{{ route('club.activites.create') }}" class="nav-link {{ request()->routeIs('club.activites.create') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                        <span class="nav-text">Nouvelle activité</span>
                    </a>
                    <a href="{{ route('club.bureau.index') }}" class="nav-link {{ request()->routeIs('club.bureau.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <span class="nav-text">Mon club et bureau</span>
                    </a>
                    <a href="{{ route('club.documents.index') }}" class="nav-link {{ request()->routeIs('club.documents.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                        <span class="nav-text">Documents</span>
                    </a>
                @elseif($u->estMembreClub())
                    {{-- MEMBRE DU BUREAU (non président) --}}
                    <div class="sidebar-section">Mon club</div>
                    <a href="{{ route('club.index') }}" class="nav-link {{ request()->routeIs('club.index') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        <span class="nav-text">Activités du club</span>
                    </a>
                @endif

                {{-- ADE --}}
                @if($u->estMembreAde())
                    <div class="sidebar-section">ADE</div>
                    <a href="{{ route('ade.index') }}" class="nav-link {{ request()->routeIs('ade.index') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                        <span class="nav-text">Accueil ADE</span>
                    </a>
                    <a href="{{ route('ade.clubs') }}" class="nav-link {{ request()->routeIs('ade.clubs') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                        <span class="nav-text">Clubs et membres</span>
                    </a>
                    <a href="{{ route('ade.activites') }}" class="nav-link {{ request()->routeIs('ade.activites') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        <span class="nav-text">Activités</span>
                    </a>
                @endif

                {{-- PARRAIN --}}
                @if($u->aLeRole('PARRAIN'))
                    <div class="sidebar-section">Parrainage</div>
                    <a href="{{ route('parrain.index') }}" class="nav-link {{ request()->routeIs('parrain.index', 'parrain.demandes.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                        <span class="nav-text">Demandes à examiner</span>
                    </a>
                    <a href="{{ route('parrain.historique') }}" class="nav-link {{ request()->routeIs('parrain.historique') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span class="nav-text">Historique</span>
                    </a>
                @endif

                {{-- RESPONSABLE DE LA VIE ESTUDIANTINE --}}
                @if($u->aLeRole('RESPONSABLE_VIE_ESTUDIANTINE'))
                    <div class="sidebar-section">Vie estudiantine</div>
                    <a href="{{ route('responsable.dashboard') }}" class="nav-link {{ request()->routeIs('responsable.dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path></svg>
                        <span class="nav-text">Suivi global</span>
                    </a>
                    <a href="{{ route('responsable.activites') }}" class="nav-link {{ request()->routeIs('responsable.activites', 'responsable.demandes.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                        <span class="nav-text">Gestion des activités</span>
                    </a>
                    <a href="{{ route('responsable.documents') }}" class="nav-link {{ request()->routeIs('responsable.documents') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                        <span class="nav-text">Documents</span>
                    </a>
                    <a href="{{ route('responsable.historique') }}" class="nav-link {{ request()->routeIs('responsable.historique') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span class="nav-text">Historique</span>
                    </a>
                    <a href="{{ route('responsable.statistiques') }}" class="nav-link {{ request()->routeIs('responsable.statistiques') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                        <span class="nav-text">Statistiques</span>
                    </a>
                @endif

                {{-- ADMINISTRATION (VICE-DIRECTEUR & SECRÉTAIRE GÉNÉRALE) --}}
                @if($u->aLeRole('VICE_DIRECTEUR', 'SECRETAIRE_GENERALE'))
                    <div class="sidebar-section">Administration</div>
                    <a href="{{ route('administration.index') }}" class="nav-link {{ request()->routeIs('administration.index', 'administration.demandes.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                        <span class="nav-text">Demandes d'activités</span>
                    </a>
                    <a href="{{ route('administration.reservations') }}" class="nav-link {{ request()->routeIs('administration.reservations*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"></path><path d="M5 21V7l8-4v18"></path><path d="M19 21V11l-6-4"></path></svg>
                        <span class="nav-text">Réservation des salles</span>
                    </a>
                    <a href="{{ route('administration.historique') }}" class="nav-link {{ request()->routeIs('administration.historique') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span class="nav-text">Historique</span>
                    </a>
                @endif

                {{-- ADMINISTRATEUR (compte technique) --}}
                @if($u->aLeRole('ADMINISTRATEUR'))
                    <div class="sidebar-section">Administration</div>
                    <a href="{{ route('admin.utilisateurs.index') }}" class="nav-link {{ request()->routeIs('admin.utilisateurs.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                        <span class="nav-text">Utilisateurs</span>
                    </a>
                    <a href="{{ route('admin.organisations.index') }}" class="nav-link {{ request()->routeIs('admin.organisations.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        <span class="nav-text">Organisations</span>
                    </a>
                    <a href="{{ route('admin.mandats.index') }}" class="nav-link {{ request()->routeIs('admin.mandats.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line></svg>
                        <span class="nav-text">Mandats</span>
                    </a>
                    <a href="{{ route('admin.salles.index') }}" class="nav-link {{ request()->routeIs('admin.salles.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"></path><path d="M5 21V7l8-4v18"></path><path d="M19 21V11l-6-4"></path></svg>
                        <span class="nav-text">Salles</span>
                    </a>
                    <a href="{{ route('admin.historique') }}" class="nav-link {{ request()->routeIs('admin.historique') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span class="nav-text">Historique global</span>
                    </a>
                @endif

                {{-- PAGES PARTAGÉES (tous les utilisateurs connectés) --}}
                <div class="sidebar-section">Partagé</div>
                <a href="{{ route('calendrier.index') }}" class="nav-link {{ request()->routeIs('calendrier.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <span class="nav-text">Calendrier</span>
                </a>
                @if($premierOrgId)
                    <a href="{{ route('organisations.trombinoscope', $premierOrgId) }}" class="nav-link {{ request()->routeIs('organisations.trombinoscope') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <span class="nav-text">Trombinoscope</span>
                    </a>
                @endif
                <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                    <span class="nav-text">Notifications</span>
                    @if($nbNotifsNonLues > 0)
                        <span class="nav-badge nav-text">{{ $nbNotifsNonLues }}</span>
                    @endif
                </a>
                <a href="{{ route('profil.edit') }}" class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    <span class="nav-text">Mon profil</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user">
                    @if($u->photo)
                        <img src="{{ asset($u->photo) }}" alt="{{ $u->nom_complet }}" class="user-avatar-img">
                    @else
                        <span class="user-avatar">{{ $initiales }}</span>
                    @endif
                    <div class="user-meta">
                        <div class="user-name">{{ $u->nom_complet }}</div>
                        <div class="user-role">{{ str_replace('_', ' ', $u->role->libelle) }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                    @csrf
                    <button class="btn-logout" type="submit">Déconnexion</button>
                </form>
            </div>
        </aside>

        <div class="app-main-wrap">
            <header class="topbar">
                <div class="topbar-title">@yield('title', 'Tableau de bord')</div>
                <div class="topbar-right">
                    @yield('topbar_actions')
                    <div class="topbar-clock">
                        <div class="topbar-clock-time" id="topbarTime"></div>
                        <div class="topbar-clock-date" id="topbarDate"></div>
                    </div>
                </div>
            </header>

            <main class="app-content">
                @if(session('ok'))
                    <div class="alert alert-ok">{{ session('ok') }}</div>
                @endif
                @if(session('erreur'))
                    <div class="alert alert-erreur">{{ session('erreur') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            var sidebar = document.getElementById('sidebar');
            var toggle = document.getElementById('sidebarToggle');
            if (sidebar && toggle) {
                if (localStorage.getItem('sidebar_collapsed') === '1') {
                    sidebar.classList.add('collapsed');
                }
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('collapsed');
                    localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('collapsed') ? '1' : '0');
                });
            }

            var timeEl = document.getElementById('topbarTime');
            var dateEl = document.getElementById('topbarDate');
            function updateClock() {
                if (!timeEl || !dateEl) return;
                var now = new Date();
                timeEl.textContent = now.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                dateEl.textContent = now.toLocaleDateString('fr-FR', { weekday: 'short', day: 'numeric', month: 'short' });
            }
            updateClock();
            setInterval(updateClock, 1000);
        })();
    </script>
@else
    <header class="guest-header">
        <a class="sidebar-brand" href="{{ route('home') }}">
            <img src="{{ asset('images/plannit-icon.png') }}" alt="Plannit" class="sidebar-logo-img">
            <span>Plannit</span>
        </a>
        @if(!request()->routeIs('login'))
            <a class="btn" href="{{ route('login') }}">Se connecter</a>
        @endif
    </header>
    <main class="guest-main">
        @if(session('ok'))
            <div class="alert alert-ok">{{ session('ok') }}</div>
        @endif
        @yield('content')
    </main>
@endauth
</body>
</html>
