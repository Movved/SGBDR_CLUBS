@extends('layouts.app')
@section('title', 'Tableau de bord du club')

@section('topbar_actions')
    <a class="btn" href="{{ route('club.activites.create') }}">Proposer une activité</a>
@endsection

@section('content')
<div class="card">
    <div class="flex-between">
        <div>
            <h1>Bonjour {{ $user->prenom }}</h1>
            <p class="legende" style="margin:0">
                Président — {{ $mandat?->organisation?->nom ?? 'Mon club' }}
            </p>
        </div>
        <a class="btn" href="{{ route('club.activites.create') }}">Proposer une activité</a>
    </div>
</div>

<div class="grille">
    <div class="card"><div class="chiffre">{{ $stats['total'] }}</div><div class="legende">Activités du mandat</div></div>
    <div class="card"><div class="chiffre">{{ $stats['brouillons'] }}</div><div class="legende">Brouillons</div></div>
    <div class="card"><div class="chiffre">{{ $stats['en_attente'] }}</div><div class="legende">En attente de validation</div></div>
    <div class="card"><div class="chiffre">{{ $stats['validees'] }}</div><div class="legende">Validées</div></div>
    <div class="card"><div class="chiffre">{{ $stats['realisees'] }}</div><div class="legende">Réalisées</div></div>
</div>

<div class="card">
    <h2>Activités récentes de mon club</h2>
    @if($activites->isEmpty())
        <p class="legende" style="margin:0">Aucune activité pour le mandat en cours.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Activité</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activites->take(5) as $act)
                        <tr>
                            <td><strong>{{ $act->titre }}</strong></td>
                            <td class="legende">{{ \Carbon\Carbon::parse($act->date_debut)->format('d/m/Y H:i') }}</td>
                            <td><x-statut-badge :statut="$act->statut" /></td>
                            <td><a class="btn btn-secondaire" href="{{ route('club.activites.show', $act->id_activite) }}">Suivi</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
