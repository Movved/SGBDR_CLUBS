@extends('layouts.app')
@section('title', 'Modifier une activité')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('club.activites.show', $activite->id_activite) }}">Retour au suivi</a>
@endsection

@section('content')
<div class="card" style="max-width:760px">
    <h1>Modifier le brouillon</h1>
    <p class="legende" style="margin-top:0">{{ $activite->titre }}</p>

    <form method="POST" action="{{ route('club.activites.update', $activite->id_activite) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="titre">Titre de l'activité</label>
        <input id="titre" type="text" name="titre" value="{{ old('titre', $activite->titre) }}" required>
        @error('titre') <div class="erreur">{{ $message }}</div> @enderror

        <label for="objectif">Objectif</label>
        <textarea id="objectif" name="objectif" rows="3">{{ old('objectif', $activite->objectif) }}</textarea>
        @error('objectif') <div class="erreur">{{ $message }}</div> @enderror

        <label for="description">Description détaillée</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $activite->description) }}</textarea>
        @error('description') <div class="erreur">{{ $message }}</div> @enderror

        <div class="grille" style="margin-top:.5rem">
            <div>
                <label for="date_debut">Date et heure de début</label>
                <input id="date_debut" type="datetime-local" name="date_debut"
                       value="{{ old('date_debut', \Carbon\Carbon::parse($activite->date_debut)->format('Y-m-d\TH:i')) }}" required>
                @error('date_debut') <div class="erreur">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="date_fin">Date et heure de fin</label>
                <input id="date_fin" type="datetime-local" name="date_fin"
                       value="{{ old('date_fin', \Carbon\Carbon::parse($activite->date_fin)->format('Y-m-d\TH:i')) }}" required>
                @error('date_fin') <div class="erreur">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="grille">
            <div>
                <label for="nb_participants_prevus">Participants prévus</label>
                <input id="nb_participants_prevus" type="number" name="nb_participants_prevus" min="1"
                       value="{{ old('nb_participants_prevus', $activite->nb_participants_prevus) }}" required>
                @error('nb_participants_prevus') <div class="erreur">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="budget">Budget prévisionnel (MAD)</label>
                <input id="budget" type="number" name="budget" step="0.01" min="0"
                       value="{{ old('budget', $activite->budget) }}" required>
                @error('budget') <div class="erreur">{{ $message }}</div> @enderror
            </div>
        </div>

        <label for="affiche">Nouvelle affiche (optionnel, remplace l'actuelle)</label>
        <input id="affiche" type="file" name="affiche" accept="image/jpeg,image/png,image/webp">
        @error('affiche') <div class="erreur">{{ $message }}</div> @enderror
        @if($activite->affiche)
            <p class="legende">Affiche actuelle : {{ basename($activite->affiche) }}</p>
        @endif

        <div class="flex-row" style="margin-top:1.5rem">
            <button type="submit">Enregistrer les modifications</button>
            <a class="btn btn-secondaire" href="{{ route('club.activites.show', $activite->id_activite) }}">Annuler</a>
        </div>
    </form>
</div>
@endsection
