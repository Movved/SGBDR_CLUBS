@extends('layouts.app')
@section('title', 'Bilan d\'activité')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('club.activites.show', $activite->id_activite) }}">Retour au suivi</a>
@endsection

@section('content')
<div class="card">
    <div class="flex-between">
        <div>
            <h1>Bilan post-activité</h1>
            <p class="legende" style="margin:0">{{ $activite->titre }}</p>
        </div>
        <x-statut-badge :statut="$activite->statut" />
    </div>
</div>

@if(! $estEligible && ! $activite->bilan)
    <div class="alert alert-erreur">
        Le bilan n'est possible que pour une activité validée et terminée (règle R11).
        Fin prévue : {{ \Carbon\Carbon::parse($activite->date_fin)->format('d/m/Y à H:i') }}.
    </div>
@endif

<div class="card" style="max-width:760px">
    <h2>{{ $activite->bilan ? 'Modifier le bilan' : 'Déposer le bilan' }}</h2>

    <form method="POST" action="{{ route('club.activites.bilan.store', $activite->id_activite) }}">
        @csrf

        <div class="grille">
            <div>
                <label for="nb_participants_reels">Nombre de participants réels</label>
                <input id="nb_participants_reels" type="number" name="nb_participants_reels" min="0"
                       value="{{ old('nb_participants_reels', $activite->bilan?->nb_participants_reels ?? $activite->nb_participants_prevus) }}" required>
                @error('nb_participants_reels') <div class="erreur">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="nb_prix">Nombre de prix remportés</label>
                <input id="nb_prix" type="number" name="nb_prix" min="0"
                       value="{{ old('nb_prix', $activite->bilan?->nb_prix ?? 0) }}" required>
                @error('nb_prix') <div class="erreur">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="date_bilan">Date du bilan</label>
                <input id="date_bilan" type="date" name="date_bilan"
                       value="{{ old('date_bilan', $activite->bilan?->date_bilan ?? now()->toDateString()) }}">
                @error('date_bilan') <div class="erreur">{{ $message }}</div> @enderror
            </div>
        </div>

        <label for="resume">Résumé de l'activité</label>
        <textarea id="resume" name="resume" rows="4" required placeholder="Déroulement, retours, résultats obtenus...">{{ old('resume', $activite->bilan?->resume) }}</textarea>
        @error('resume') <div class="erreur">{{ $message }}</div> @enderror

        <label for="difficultes">Difficultés rencontrées (optionnel)</label>
        <textarea id="difficultes" name="difficultes" rows="3" placeholder="Points d'amélioration pour les prochaines éditions...">{{ old('difficultes', $activite->bilan?->difficultes) }}</textarea>
        @error('difficultes') <div class="erreur">{{ $message }}</div> @enderror

        <label for="liens_medias">Liens médias / photos (optionnel)</label>
        <textarea id="liens_medias" name="liens_medias" rows="2" placeholder="Liens Drive, albums photos, articles...">{{ old('liens_medias', $activite->bilan?->liens_medias) }}</textarea>
        @error('liens_medias') <div class="erreur">{{ $message }}</div> @enderror

        <div class="flex-row" style="margin-top:1.5rem">
            <button type="submit" {{ (! $estEligible && ! $activite->bilan) ? 'disabled' : '' }}>
                Enregistrer le bilan
            </button>
            <a class="btn btn-secondaire" href="{{ route('club.activites.show', $activite->id_activite) }}">Annuler</a>
        </div>
    </form>
</div>
@endsection
