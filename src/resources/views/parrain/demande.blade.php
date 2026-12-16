@extends('layouts.app')
@section('title', 'Détail de la demande')

@section('content')
<div style="margin-bottom: 1rem;">
    <a href="{{ route('parrain.index') }}" class="legende" style="text-decoration:none;">← Retour aux demandes à examiner</a>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:1rem; flex-wrap:wrap;">
        <div>
            <h1 style="margin-bottom:.25rem;">{{ $activite->titre }}</h1>
            <p class="legende" style="margin:0;">
                Club : <strong>{{ $activite->mandat?->organisation?->nom ?? '—' }}</strong>
                · Déposée par : <strong>{{ $activite->deposant?->utilisateur?->nom_complet ?? '—' }}</strong>
            </p>
        </div>
        <x-statut-badge :statut="$activite->statut" />
    </div>
</div>

<div class="card">
    <h2>Informations générales</h2>
    <p><strong>Objectif :</strong> {{ $activite->objectif ?? '—' }}</p>
    <p><strong>Description :</strong> {{ $activite->description ?? '—' }}</p>
    <p>
        <strong>Période :</strong>
        du {{ \Carbon\Carbon::parse($activite->date_debut)->format('d/m/Y H:i') }}
        au {{ \Carbon\Carbon::parse($activite->date_fin)->format('d/m/Y H:i') }}
    </p>
    <p>
        <strong>Participants prévus :</strong> {{ $activite->nb_participants_prevus ?? '—' }}
        · <strong>Budget :</strong> {{ $activite->budget !== null ? number_format($activite->budget, 2, ',', ' ') . ' DH' : '—' }}
    </p>
    @if($activite->affiche)
        <p><strong>Affiche :</strong> <a href="{{ asset('storage/' . $activite->affiche) }}" target="_blank">Voir l'affiche</a></p>
    @endif
</div>

<div class="card">
    <h2>Salles demandées</h2>
    @if($activite->reservations->isEmpty())
        <p class="legende" style="margin:0;">Aucune réservation de salle associée à cette activité.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Salle</th>
                        <th>Date</th>
                        <th>Horaire</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activite->reservations as $res)
                        <tr>
                            <td><strong>{{ $res->salle?->nom ?? '—' }}</strong></td>
                            <td class="legende">{{ \Carbon\Carbon::parse($res->date_utilisation)->format('d/m/Y') }}</td>
                            <td class="legende">{{ $res->heure_debut }} - {{ $res->heure_fin }}</td>
                            <td>{{ $res->statut }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@if($activite->statut === 'SOUMISE')
<div class="card">
    <h2>Décision du parrain</h2>

    @if($errors->any())
        <p class="erreur" style="margin-bottom:.75rem;">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('parrain.demandes.decider', $activite->id_activite) }}" style="margin-bottom:1.25rem;">
        @csrf
        <input type="hidden" name="resultat" value="VALIDEE">
        <button type="submit" class="btn">Valider la demande</button>
    </form>

    <form method="POST" action="{{ route('parrain.demandes.decider', $activite->id_activite) }}">
        @csrf
        <input type="hidden" name="resultat" value="REFUSEE">
        <label for="motif">Motif du refus (obligatoire en cas de refus)</label>
        <textarea id="motif" name="motif" rows="3" required style="width:100%; padding:.5rem; border:1px solid #cbd5e1; border-radius:6px; font-family:inherit; margin-bottom:.75rem;">{{ old('motif') }}</textarea>
        <button type="submit" class="btn" style="background:#991B1B;">Refuser la demande</button>
    </form>
</div>
@endif
@endsection
