@extends('layouts.app')
@section('title', 'Accueil ADE')

@section('content')
<div class="card">
    <h1>Bonjour {{ $user->prenom }}</h1>
    <p class="legende" style="margin:0">Espace ADE — Suivi en consultation des clubs et des demandes d'activités.</p>
</div>

<div class="grille">
    <div class="card"><div class="chiffre">{{ $stats['clubs'] }}</div><div class="legende">Clubs actifs</div></div>
    <div class="card"><div class="chiffre">{{ $stats['en_attente'] }}</div><div class="legende">Demandes en cours</div></div>
    <div class="card"><div class="chiffre">{{ $stats['validees'] }}</div><div class="legende">Activités validées</div></div>
    <div class="card"><div class="chiffre">{{ $stats['realisees'] }}</div><div class="legende">Activités réalisées</div></div>
</div>

<div class="card">
    <h2>Demandes transmises par les clubs</h2>
    @if($activites->isEmpty())
        <p class="legende" style="margin:0">Aucune demande transmise pour le moment.</p>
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
                    @foreach($activites->take(10) as $act)
                        <tr>
                            <td><strong>{{ $act->titre }}</strong></td>
                            <td>{{ $act->mandat?->organisation?->nom ?? '—' }}</td>
                            <td class="legende">{{ \Carbon\Carbon::parse($act->date_debut)->format('d/m/Y H:i') }}</td>
                            <td><x-statut-badge :statut="$act->statut" /></td>
                            <td><a class="btn btn-secondaire" href="{{ route('activites.show', $act->id_activite) }}">Consulter</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
