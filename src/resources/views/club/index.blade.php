@extends('layouts.app')
@section('title', 'Activités du club')

@section('content')
<div class="card">
    <h1>Bonjour {{ $user->prenom }}</h1>
    <p class="legende" style="margin:0">Suivi des activités de votre club (membre du bureau).</p>
</div>

<div class="grille">
    <div class="card"><div class="chiffre">{{ $activites->count() }}</div><div class="legende">Activités totales</div></div>
    <div class="card"><div class="chiffre">{{ $activites->whereIn('statut', ['SOUMISE', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE'])->count() }}</div><div class="legende">En attente</div></div>
    <div class="card"><div class="chiffre">{{ $activites->where('statut', 'VALIDEE')->count() }}</div><div class="legende">Validées</div></div>
    <div class="card"><div class="chiffre">{{ $activites->where('statut', 'REALISEE')->count() }}</div><div class="legende">Réalisées</div></div>
</div>

<div class="card">
    <h2>Activités de mon club</h2>
    @if($activites->isEmpty())
        <p class="legende" style="margin:0">Aucune activité enregistrée pour le moment.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Activité</th>
                        <th>Club</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activites as $act)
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
