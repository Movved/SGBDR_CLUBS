@extends('layouts.app')
@section('title', 'Demandes d\'activités')

@section('content')
<div class="card">
    <h1>Bonjour {{ $user->prenom }}</h1>
    <p class="legende" style="margin:0">Administration — Validation finale des activités et confirmation des salles.</p>
</div>

<div class="grille">
    <div class="card"><div class="chiffre">{{ $stats['demandes_en_attente'] }}</div><div class="legende">Demandes à valider</div></div>
    <div class="card"><div class="chiffre">{{ $stats['reservations_en_attente'] }}</div><div class="legende">Réservations à confirmer</div></div>
    <div class="card"><div class="chiffre">{{ $stats['validees'] }}</div><div class="legende">Activités validées</div></div>
    <div class="card"><div class="chiffre">{{ $stats['realisees'] }}</div><div class="legende">Activités réalisées</div></div>
</div>

<div class="card">
    <h2>Demandes en attente de validation finale</h2>
    @if($demandes->isEmpty())
        <p class="legende" style="margin:0">Aucune demande validée par le Responsable en attente de décision finale.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Activité</th>
                        <th>Club</th>
                        <th>Date prévue</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($demandes as $act)
                        <tr>
                            <td><strong>{{ $act->titre }}</strong></td>
                            <td>{{ $act->mandat?->organisation?->nom ?? '—' }}</td>
                            <td class="legende">{{ \Carbon\Carbon::parse($act->date_debut)->format('d/m/Y H:i') }}</td>
                            <td><x-statut-badge :statut="$act->statut" /></td>
                            <td><a class="btn" href="{{ route('administration.demandes.show', $act->id_activite) }}">Examiner</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
