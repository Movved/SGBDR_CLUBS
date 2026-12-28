@extends('layouts.app')
@section('title', 'Mes activités')

@section('topbar_actions')
    <a class="btn" href="{{ route('club.activites.create') }}">Proposer une activité</a>
@endsection

@section('content')
<div class="card">
    <div class="flex-between">
        <div>
            <h1>Mes activités</h1>
            <p class="legende" style="margin:0">{{ $mandat->organisation->nom }} — Mandat en cours</p>
        </div>
        <a class="btn" href="{{ route('club.activites.create') }}">Nouvelle activité</a>
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('club.activites.index') }}" class="flex-row" style="margin-bottom:1.25rem">
        <select name="statut" style="width:auto;min-width:220px" onchange="this.form.submit()" aria-label="Filtrer par statut">
            <option value="">Tous les statuts</option>
            @foreach(['BROUILLON' => 'Brouillon', 'SOUMISE' => 'Soumise (Parrain)', 'VALIDEE_PARRAIN' => 'Validée Parrain', 'VALIDEE_RESPONSABLE' => 'Validée Responsable', 'VALIDEE' => 'Validée', 'REFUSEE' => 'Refusée', 'REALISEE' => 'Réalisée', 'ARCHIVEE' => 'Archivée'] as $code => $libelle)
                <option value="{{ $code }}" @selected($statut === $code)>{{ $libelle }}</option>
            @endforeach
        </select>
        <button type="submit">Filtrer</button>
        @if($statut)
            <a class="btn btn-secondaire" href="{{ route('club.activites.index') }}">Réinitialiser</a>
        @endif
    </form>

    @if($activites->isEmpty())
        <p class="legende" style="margin:0">Aucune activité enregistrée pour le moment.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Activité</th>
                        <th>Dates</th>
                        <th>Participants</th>
                        <th>Budget</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activites as $act)
                        <tr>
                            <td><strong>{{ $act->titre }}</strong></td>
                            <td class="legende">
                                {{ \Carbon\Carbon::parse($act->date_debut)->format('d/m/Y H:i') }}
                                <br>{{ \Carbon\Carbon::parse($act->date_fin)->format('d/m/Y H:i') }}
                            </td>
                            <td>{{ $act->nb_participants_prevus }}</td>
                            <td>{{ number_format((float) $act->budget, 2, ',', ' ') }} MAD</td>
                            <td><x-statut-badge :statut="$act->statut" /></td>
                            <td>
                                <div class="flex-row">
                                    <a class="btn btn-secondaire" href="{{ route('club.activites.show', $act->id_activite) }}">Suivi</a>
                                    @if($act->statut === 'BROUILLON')
                                        <a class="btn btn-secondaire" href="{{ route('club.activites.edit', $act->id_activite) }}">Modifier</a>
                                    @endif
                                    @if(in_array($act->statut, ['VALIDEE', 'REALISEE'], true))
                                        <a class="btn btn-secondaire" href="{{ route('club.activites.bilan.edit', $act->id_activite) }}">Bilan</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
