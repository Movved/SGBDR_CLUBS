@extends('layouts.app')
@section('title', 'Tableau de bord Vie estudiantine')

@section('content')
@php
    require resource_path('views/responsable/lecture.php');
    $attente = $activites->filter(fn($a) => $statut($a) === 'VALIDEE_PARRAIN');
@endphp

<div class="card">
    <h1>Bonjour {{ $user->prenom }}</h1>
    <p class="legende" style="margin:0">Suivi des activités ayant obtenu l'accord du parrain.</p>
</div>

<div class="grille">
    <div class="card"><div class="chiffre">{{ $activites->count() }}</div><div class="legende">Activités suivies</div></div>
    <div class="card"><div class="chiffre">{{ $stats['a_valider'] }}</div><div class="legende">À examiner</div></div>
    <div class="card"><div class="chiffre">{{ $stats['en_direction'] }}</div><div class="legende">En direction</div></div>
    <div class="card"><div class="chiffre">{{ $stats['validees'] }}</div><div class="legende">Validées</div></div>
    <div class="card"><div class="chiffre">{{ $stats['realisees'] }}</div><div class="legende">Réalisées</div></div>
    <div class="card"><div class="chiffre">{{ $stats['prix'] }}</div><div class="legende">Prix (tous les bilans)</div></div>
</div>

<div class="card">
    <div class="flex-between" style="margin-bottom:1rem">
        <h2 style="margin:0">Demandes à examiner</h2>
        <a href="{{ route('responsable.activites', ['statut' => 'VALIDEE_PARRAIN']) }}">Voir la liste</a>
    </div>

    @if($attente->isEmpty())
        <p class="legende" style="margin:0">Aucune demande en attente de votre examen.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Activité</th>
                        <th>Club</th>
                        <th>Dépôt</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attente->take(5) as $a)
                        <tr>
                            <td><strong>{{ $titre($a) }}</strong></td>
                            <td>{{ $club($a) }}</td>
                            <td class="legende">{{ $dateFr($a->date_depot) }}</td>
                            <td><x-statut-badge :statut="$statut($a)" /></td>
                            <td><a class="btn" href="{{ route('responsable.demandes.show', $a->getKey()) }}">Examiner</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
