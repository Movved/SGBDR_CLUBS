@extends('layouts.app')
@php
    $edition = $user->exists;
    $libelleRole = $edition ? $user->role->libelle : null;
    $estEtudiant = $edition && $libelleRole === 'ETUDIANT';
    $estMoiMeme = $edition && $user->is(auth()->user());
    $clubParraine = $edition ? $user->personnel?->organisationParrainee : null;
    $peutChangerRole = $edition && ! $estEtudiant && ! $estMoiMeme && ! ($libelleRole === 'PARRAIN' && $clubParraine);
    $rolesEditables = $roles->where('libelle', '!=', 'ETUDIANT');
    $init = $edition ? mb_strtoupper(mb_substr($user->prenom, 0, 1).mb_substr($user->nom, 0, 1)) : '';
    $motDePasseTemp = session('mot_de_passe_temporaire');
@endphp
@section('title', $edition ? 'Modifier un utilisateur' : 'Nouvel utilisateur')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('admin.utilisateurs.index') }}">Retour à la liste</a>
@endsection

@section('content')

@if($motDePasseTemp)
    <div class="card" style="max-width:720px;border-color:var(--turquoise);background:#F0FDFA">
        <h2 style="margin-bottom:.35rem;color:var(--turquoise)">Mot de passe temporaire généré</h2>
        <p class="legende" style="margin:0 0 .75rem;color:var(--texte)">
            Communiquez ce mot de passe à l'utilisateur : il ne sera plus affiché après le rechargement de cette page.
        </p>
        <div class="flex-row">
            <code id="tempPassword"
                  style="padding:.55rem .9rem;background:var(--blanc);border:1px solid var(--bordure);border-radius:8px;font-size:16px;font-weight:600;color:var(--bleu-nuit);letter-spacing:.04em;user-select:all">{{ $motDePasseTemp }}</code>
            <button type="button" class="btn-secondaire" id="copyTempPassword">Copier</button>
        </div>
    </div>
@endif

@if($edition)
    <div class="card" style="max-width:720px">
        <div class="flex-between">
            <div class="flex-row" style="gap:1.15rem">
                @if($user->photo)
                    <img src="{{ asset($user->photo) }}" alt="{{ $user->nom_complet }}" class="trombi-photo" style="margin:0;width:68px;height:68px">
                @else
                    <div class="trombi-initiales" style="margin:0;width:68px;height:68px;font-size:22px">{{ $init }}</div>
                @endif
                <div>
                    <h1 style="margin-bottom:.25rem;font-size:24px">{{ $user->nom_complet }}</h1>
                    <div class="flex-row" style="gap:.5rem">
                        <span class="legende">{{ $user->email }}</span>
                        <span class="badge">{{ str_replace('_', ' ', $libelleRole) }}</span>
                        <span class="badge {{ $user->actif ? 'statut-validee' : 'statut-refusee' }}">
                            {{ $user->actif ? 'Actif' : 'Désactivé' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="meta-grille">
            @if($estEtudiant)
                <div>
                    <div class="meta-label">CNE</div>
                    <div class="meta-valeur">{{ $user->etudiant?->cne ?: '—' }}</div>
                </div>
                <div>
                    <div class="meta-label">Filière</div>
                    <div class="meta-valeur">{{ $user->etudiant?->filiere ?: '—' }}</div>
                </div>
            @else
                <div>
                    <div class="meta-label">Département</div>
                    <div class="meta-valeur">{{ $user->personnel?->departement ?: '—' }}</div>
                </div>
                @if($clubParraine)
                    <div>
                        <div class="meta-label">Club parrainé</div>
                        <div class="meta-valeur">{{ $clubParraine->nom }}</div>
                    </div>
                @endif
            @endif
        </div>
    </div>
@endif

<div class="card" style="max-width:720px">
    <h2>{{ $edition ? 'Informations du compte' : 'Nouvel utilisateur' }}</h2>

    @if($errors->any())
        <div class="alert alert-erreur">
            <ul style="margin:0;padding-left:1.25rem">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $edition ? route('admin.utilisateurs.update', $user) : route('admin.utilisateurs.store') }}">
        @csrf
        @if($edition) @method('PUT') @endif

        <label for="id_role">Rôle</label>
        @if($edition && ! $peutChangerRole)
            <input id="id_role" type="text" value="{{ str_replace('_', ' ', $libelleRole) }}" disabled>
            <p class="legende" style="font-size:13px;margin:.3rem 0 0">
                @if($estMoiMeme)
                    Vous ne pouvez pas modifier votre propre rôle ADMINISTRATEUR.
                @elseif($estEtudiant)
                    Un compte étudiant ne peut pas basculer vers un rôle du personnel. Les fonctions (Président, ADE, etc.) se gèrent depuis les mandats et bureaux.
                @elseif($clubParraine)
                    Cet utilisateur est actuellement parrain de « {{ $clubParraine->nom }} ». Réassignez d'abord un autre parrain à ce club avant de modifier son rôle.
                @endif
            </p>
        @else
            <select name="id_role" id="id_role" required>
                @foreach(($edition ? $rolesEditables : $roles) as $r)
                    <option value="{{ $r->id_role }}"
                            data-etudiant="{{ $r->libelle === 'ETUDIANT' ? 1 : 0 }}"
                            @selected((string) old('id_role', $user->id_role) === (string) $r->id_role)>
                        {{ str_replace('_', ' ', $r->libelle) }}
                    </option>
                @endforeach
            </select>
            @error('id_role') <div class="erreur">{{ $message }}</div> @enderror
            @if(! $edition)
                <p class="legende" style="font-size:13px;margin:.3rem 0 0">
                    Pour un président de club ou un membre de l'ADE, créez un compte <strong>ETUDIANT</strong> puis affectez-le à un bureau depuis la gestion des mandats.
                </p>
            @endif
        @endif

        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:0 1rem">
            <div>
                <label for="nom">Nom</label>
                <input id="nom" type="text" name="nom" value="{{ old('nom', $user->nom) }}" required>
                @error('nom') <div class="erreur">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="prenom">Prénom</label>
                <input id="prenom" type="text" name="prenom" value="{{ old('prenom', $user->prenom) }}" required>
                @error('prenom') <div class="erreur">{{ $message }}</div> @enderror
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:0 1rem">
            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="erreur">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="telephone">Téléphone</label>
                <input id="telephone" type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}" placeholder="Ex. 06 12 34 56 78">
                @error('telephone') <div class="erreur">{{ $message }}</div> @enderror
            </div>
        </div>

        @if(! $edition)
            <label for="password_create">Mot de passe initial (8 caractères minimum)</label>
            <input id="password_create" type="password" name="password" minlength="8" required autocomplete="new-password">
            @error('password') <div class="erreur">{{ $message }}</div> @enderror
        @endif

        <div id="bloc-etudiant">
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:0 1rem">
                <div>
                    <label for="cne">CNE</label>
                    <input id="cne" type="text" name="cne" value="{{ old('cne', $user->etudiant?->cne) }}">
                    @error('cne') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="filiere">Filière</label>
                    <input id="filiere" type="text" name="filiere" value="{{ old('filiere', $user->etudiant?->filiere) }}">
                    @error('filiere') <div class="erreur">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div id="bloc-personnel">
            <label for="departement">Département</label>
            <input id="departement" type="text" name="departement" value="{{ old('departement', $user->personnel?->departement) }}">
            @error('departement') <div class="erreur">{{ $message }}</div> @enderror
        </div>

        <label style="font-weight:500;display:flex;align-items:center;gap:.5rem;margin-top:1.1rem">
            @if($estMoiMeme)
                <input type="hidden" name="actif" value="1">
                <input type="checkbox" checked disabled> Compte actif
                <span class="legende" style="font-size:13px;font-weight:400">(vous ne pouvez pas désactiver votre propre compte)</span>
            @else
                <input type="hidden" name="actif" value="0">
                <input type="checkbox" name="actif" value="1" @checked(old('actif', $user->actif))> Compte actif
            @endif
        </label>

        <div class="flex-row" style="margin-top:1.5rem">
            <button type="submit">{{ $edition ? 'Enregistrer les modifications' : 'Créer le compte' }}</button>
            <a class="btn btn-secondaire" href="{{ route('admin.utilisateurs.index') }}">Annuler</a>
        </div>
    </form>
</div>

@if($edition)
    <div class="card" style="max-width:720px">
        <h2>Réinitialiser le mot de passe</h2>
        <p class="legende" style="margin-top:0">
            L'utilisateur sera notifié de la réinitialisation et sa session « Se souvenir de moi » sera révoquée.
        </p>

        <form method="POST" action="{{ route('admin.utilisateurs.reset-password', $user) }}"
              data-confirm="Générer un nouveau mot de passe temporaire pour {{ $user->nom_complet }} ?"
              style="margin-bottom:1.25rem">
            @csrf
            @method('PATCH')
            <input type="hidden" name="generer" value="1">
            <button type="submit" class="btn-secondaire">Générer un mot de passe temporaire aléatoire</button>
        </form>

        <hr style="border:0;border-top:1px solid var(--bordure);margin:1.25rem 0">

        <form method="POST" action="{{ route('admin.utilisateurs.reset-password', $user) }}">
            @csrf
            @method('PATCH')
            <p class="legende" style="margin-top:0">Ou définissez un nouveau mot de passe manuellement :</p>

            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:0 1rem">
                <div>
                    <label for="reset_password">Nouveau mot de passe (8 caractères min.)</label>
                    <input id="reset_password" type="password" name="password" minlength="8" required autocomplete="new-password">
                    @error('password') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="reset_password_confirmation">Confirmer le mot de passe</label>
                    <input id="reset_password_confirmation" type="password" name="password_confirmation" minlength="8" required autocomplete="new-password">
                </div>
            </div>

            <div style="margin-top:1.25rem">
                <button type="submit">Réinitialiser le mot de passe</button>
            </div>
        </form>
    </div>

    @if(! $estMoiMeme)
        <div class="card" style="max-width:720px">
            <h2>Statut du compte</h2>
            @if($user->actif)
                <p class="legende" style="margin-top:0">
                    Un compte désactivé ne peut plus se connecter à la plateforme.
                    @if($clubParraine && $clubParraine->actif)
                        <strong style="color:var(--danger)">Attention : cet utilisateur est parrain du club actif « {{ $clubParraine->nom }} ».</strong>
                    @endif
                </p>
                <form method="POST" action="{{ route('admin.utilisateurs.desactiver', $user) }}"
                      data-confirm="Désactiver le compte de {{ $user->nom_complet }} ?" style="margin:0">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-danger">Désactiver ce compte</button>
                </form>
            @else
                <p class="legende" style="margin-top:0">
                    Ce compte est actuellement désactivé. Vous pouvez le réactiver pour autoriser de nouveau la connexion.
                </p>
                <form method="POST" action="{{ route('admin.utilisateurs.reactiver', $user) }}" style="margin:0">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Réactiver ce compte</button>
                </form>
            @endif
        </div>
    @endif
@endif

<script>
    // Affiche les champs CNE/Filière pour un étudiant, Département pour le personnel.
    (function () {
        const select = document.getElementById('id_role');
        const etu = document.getElementById('bloc-etudiant');
        const per = document.getElementById('bloc-personnel');

        function maj() {
            const estEtudiant = (select && select.tagName === 'SELECT')
                ? select.selectedOptions[0].dataset.etudiant === '1'
                : {{ $estEtudiant ? 'true' : 'false' }};
            etu.style.display = estEtudiant ? '' : 'none';
            per.style.display = estEtudiant ? 'none' : '';
        }

        if (select && select.tagName === 'SELECT') {
            select.addEventListener('change', maj);
        }
        maj();

        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (! window.confirm(form.dataset.confirm)) {
                    event.preventDefault();
                }
            });
        });

        const copyBtn = document.getElementById('copyTempPassword');
        const tempEl = document.getElementById('tempPassword');
        if (copyBtn && tempEl && navigator.clipboard) {
            copyBtn.addEventListener('click', function () {
                navigator.clipboard.writeText(tempEl.textContent.trim()).then(function () {
                    const initial = copyBtn.textContent;
                    copyBtn.textContent = 'Copié !';
                    setTimeout(function () { copyBtn.textContent = initial; }, 1800);
                });
            });
        }
    })();
</script>
@endsection
