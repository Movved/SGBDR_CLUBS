@extends('layouts.app')
@section('title', 'Demandes à examiner')

@section('content')
<div class="card">
    <h1>Bonjour {{ $user->prenom }}</h1>
    <p class="legende" style="margin:0">Espace Parrain — Demandes soumises par votre club en attente de votre avis.</p>
</div>

<div class="grille">
    <div class="card"><div class="chiffre">{{ $stats['a_examiner'] }}</div><div class="legende">À examiner (Soumises)</div></div>
    <div class="card"><div class="chiffre">{{ $stats['validees'] }}</div><div class="legende">Validées</div></div>
    <div class="card"><div class="chiffre">{{ $stats['refusees'] }}</div><div class="legende">Refusées</div></div>
</div>

<div class="card">
    <h2>Demandes en attente de votre validation</h2>
    @if($aExaminer->isEmpty())
        <p class="legende" style="margin:0">Aucune demande en attente de votre validation pour le moment.</p>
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
                    @foreach($aExaminer as $act)
                        <tr>
                            <td><strong>{{ $act->titre }}</strong></td>
                            <td>{{ $act->mandat?->organisation?->nom ?? '—' }}</td>
                            <td class="legende">{{ \Carbon\Carbon::parse($act->date_debut)->format('d/m/Y H:i') }}</td>
                            <td><x-statut-badge :statut="$act->statut" /></td>
                            <td><a class="btn" href="{{ route('parrain.demandes.show', $act->id_activite) }}">Examiner</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
