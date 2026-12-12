@extends('layouts.app')
@section('title', 'Mon profil')

@section('content')
@php
    $init = mb_strtoupper(mb_substr($user->prenom, 0, 1).mb_substr($user->nom, 0, 1));
@endphp

<div class="card">
    <div class="flex-row" style="gap:1.25rem">
        @if($user->photo)
            <img src="{{ asset($user->photo) }}" alt="{{ $user->nom_complet }}" class="trombi-photo" style="margin:0;width:80px;height:80px">
        @else
            <div class="trombi-initiales" style="margin:0;width:80px;height:80px;font-size:24px">{{ $init }}</div>
        @endif
        <div>
            <h1>{{ $user->nom_complet }}</h1>
            <p class="legende" style="margin:0">
                {{ $user->email }} — <span class="badge">{{ str_replace('_', ' ', $user->role->libelle) }}</span>
            </p>
        </div>
    </div>

    <div class="meta-grille">
        @if($user->etudiant)
            <div>
                <div class="meta-label">CNE</div>
                <div class="meta-valeur">{{ $user->etudiant->cne }}</div>
            </div>
            <div>
                <div class="meta-label">Filière</div>
                <div class="meta-valeur">{{ $user->etudiant->filiere }}</div>
            </div>
        @elseif($user->personnel)
            <div>
                <div class="meta-label">Département</div>
                <div class="meta-valeur">{{ $user->personnel->departement ?: '—' }}</div>
            </div>
        @endif

        @if($occupations->isNotEmpty())
            <div>
                <div class="meta-label">Fonctions de bureau en cours</div>
                <div class="meta-valeur">
                    @foreach($occupations as $occ)
                        <div>
                            {{ $occ->fonction }} —
                            <a href="{{ route('organisations.trombinoscope', $occ->id_organisation) }}">{{ $occ->organisation }}</a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<div class="card" style="max-width:640px">
    <h2>Modifier mes informations</h2>
    <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="telephone">Téléphone</label>
        <input id="telephone" type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}" placeholder="Ex. 06 12 34 56 78">
        @error('telephone') <div class="erreur">{{ $message }}</div> @enderror

        <label for="photo">Photo de profil (JPG, PNG ou WebP, max 2 Mo)</label>
        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
        @error('photo') <div class="erreur">{{ $message }}</div> @enderror

        <hr style="border:0;border-top:1px solid var(--bordure);margin:1.5rem 0">
        <h2>Changer de mot de passe</h2>
        <p class="legende" style="margin-top:0">Laissez ces champs vides si vous ne souhaitez pas modifier votre mot de passe.</p>

        <label for="mot_de_passe_actuel">Mot de passe actuel</label>
        <input id="mot_de_passe_actuel" type="password" name="mot_de_passe_actuel" autocomplete="current-password">
        @error('mot_de_passe_actuel') <div class="erreur">{{ $message }}</div> @enderror

        <label for="password">Nouveau mot de passe (8 caractères minimum)</label>
        <input id="password" type="password" name="password" autocomplete="new-password">
        @error('password') <div class="erreur">{{ $message }}</div> @enderror

        <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">

        <p style="margin-top:1.5rem;margin-bottom:0">
            <button type="submit">Enregistrer les modifications</button>
        </p>
    </form>
</div>
@endsection
