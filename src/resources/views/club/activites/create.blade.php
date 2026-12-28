@extends('layouts.app')
@section('title', 'Nouvelle activité')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('club.activites.index') }}">Retour à mes activités</a>
@endsection

@section('content')
<div class="card" style="max-width:760px">
    <h1>Proposer une nouvelle activité</h1>
    <p class="legende" style="margin-top:0">
        {{ $mandat->organisation->nom }} — L'activité est d'abord enregistrée en brouillon avant dépôt.
    </p>

    <form method="POST" action="{{ route('club.activites.store') }}" enctype="multipart/form-data">
        @csrf

        <label for="titre">Titre de l'activité</label>
        <input id="titre" type="text" name="titre" value="{{ old('titre') }}" required>
        @error('titre') <div class="erreur">{{ $message }}</div> @enderror

        <label for="objectif">Objectif</label>
        <textarea id="objectif" name="objectif" rows="3" placeholder="Quel est l'objectif pédagogique ou associatif de cette activité ?">{{ old('objectif') }}</textarea>
        @error('objectif') <div class="erreur">{{ $message }}</div> @enderror

        <label for="description">Description détaillée</label>
        <textarea id="description" name="description" rows="4" placeholder="Programme, intervenants, déroulement...">{{ old('description') }}</textarea>
        @error('description') <div class="erreur">{{ $message }}</div> @enderror

        <div class="grille" style="margin-top:.5rem">
            <div>
                <label for="date_debut">Date et heure de début</label>
                <input id="date_debut" type="datetime-local" name="date_debut" value="{{ old('date_debut') }}" required>
                @error('date_debut') <div class="erreur">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="date_fin">Date et heure de fin</label>
                <input id="date_fin" type="datetime-local" name="date_fin" value="{{ old('date_fin') }}" required>
                @error('date_fin') <div class="erreur">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="grille">
            <div>
                <label for="nb_participants_prevus">Participants prévus</label>
                <input id="nb_participants_prevus" type="number" name="nb_participants_prevus" min="1" value="{{ old('nb_participants_prevus', 30) }}" required>
                @error('nb_participants_prevus') <div class="erreur">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="budget">Budget prévisionnel (MAD)</label>
                <input id="budget" type="number" name="budget" step="0.01" min="0" value="{{ old('budget', 0) }}" required>
                @error('budget') <div class="erreur">{{ $message }}</div> @enderror
            </div>
        </div>

        <label for="affiche">Affiche (JPG, PNG ou WebP, max 4 Mo — optionnel)</label>
        <input id="affiche" type="file" name="affiche" accept="image/jpeg,image/png,image/webp">
        @error('affiche') <div class="erreur">{{ $message }}</div> @enderror

        <div class="flex-row" style="margin-top:1.5rem">
            <button type="submit">Enregistrer en brouillon</button>
            <a class="btn btn-secondaire" href="{{ route('club.activites.index') }}">Annuler</a>
        </div>
    </form>
</div>
@endsection
