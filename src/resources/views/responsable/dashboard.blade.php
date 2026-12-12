@extends('layouts.app')
@section('title', 'Tableau de bord Vie estudiantine')

@section('content')
<div class="card">
    <h1>Bonjour {{ $user->prenom }}</h1>
    <p class="legende" style="margin:0">Responsable de la Vie estudiantine — Suivi des activités validées par les parrains.</p>
</div>

<div class="grille">
    <div class="card"><div class="chiffre">{{ $stats['a_valider'] }}</div><div class="legende">À valider (Validées Parrain)</div></div>
    <div class="card"><div class="chiffre">{{ $stats['en_direction'] }}</div><div class="legende">En attente Direction</div></div>
    <div class="card"><div class="chiffre">{{ $stats['validees'] }}</div><div class="legende">Validées</div></div>
    <div class="card"><div class="chiffre">{{ $stats['realisees'] }}</div><div class="legende">Réalisées</div></div>
    <div class="card"><div class="chiffre">{{ $stats['prix'] }}</div><div class="legende">Prix remportés</div></div>
</div>

<div class="card">
    <h2>Demandes à examiner</h2>
    @php $aValider = $activites->where('statut', 'VALIDEE_PARRAIN'); @endphp
    @if($aValider->isEmpty())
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
                    @foreach($aValider as $act)
                        <tr>
                            <td><strong>{{ $act->titre }}</strong></td>
                            <td>{{ $act->mandat?->organisation?->nom ?? '—' }}</td>
                            <td class="legende">{{ \Carbon\Carbon::parse($act->date_debut)->format('d/m/Y H:i') }}</td>
                            <td><x-statut-badge :statut="$act->statut" /></td>
                            <td><a class="btn" href="{{ route('responsable.demandes.show', $act->id_activite) }}">Examiner</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
