@extends('layouts.app')
@section('title', 'Validation administrative')

@section('topbar_actions')
    <button type="button" class="btn-secondaire no-print" onclick="window.print()">Imprimer la demande</button>
@endsection

@section('content')
@php
    require resource_path('views/responsable/lecture.php');
    $a = $activite;
@endphp

<div class="no-print" style="margin-bottom:1rem">
    <a href="{{ route('responsable.activites') }}">Retour aux activités</a>
</div>

<div class="card">
    <div class="flex-between">
        <div>
            <h1>{{ $titre($a) }}</h1>
            <p class="legende" style="margin:0">Demande n° {{ $id }} — {{ $club($a) }}</p>
        </div>
        <x-statut-badge :statut="$statut($a)" />
    </div>

    <div class="meta-grille">
        <div>
            <div class="meta-label">Dépôt</div>
            <div class="meta-valeur">{{ $dateFr($a->date_depot) }}</div>
        </div>
        <div>
            <div class="meta-label">Début</div>
            <div class="meta-valeur">{{ $dateFr($debut($a), 'd/m/Y H:i') }}</div>
        </div>
        <div>
            <div class="meta-label">Fin</div>
            <div class="meta-valeur">{{ $dateFr($champ($a, ['date_fin', 'fin']), 'd/m/Y H:i') }}</div>
        </div>
        <div>
            <div class="meta-label">Participants prévus</div>
            <div class="meta-valeur">{{ $champ($a, ['nb_participants_prevus', 'nb_participants'], '—') }}</div>
        </div>
        <div>
            <div class="meta-label">Budget (MAD)</div>
            <div class="meta-valeur">{{ $champ($a, ['budget', 'budget_previsionnel'], '—') }}</div>
        </div>
        <div>
            <div class="meta-label">Étape</div>
            <div class="meta-valeur">{{ $etapes[$statut($a)] ?? $statut($a) }}</div>
        </div>
    </div>

    <div style="margin-top:1.25rem">
        <div class="meta-label">Objectif</div>
        <p style="margin:.25rem 0 0;white-space:pre-line">{{ $champ($a, ['objectif', 'objectifs', 'description'], 'Non renseigné') }}</p>
    </div>

    <div class="no-print" style="margin-top:1.25rem">
        <button type="button" class="btn-secondaire" onclick="window.print()">Imprimer la demande</button>
    </div>
</div>

@include('responsable.validation', ['item' => $a])

<div class="card">
    <h2>Décisions enregistrées</h2>
    @if(is_null($decisions))
        <p class="legende" style="margin:0">Liaison avec les décisions indisponible.</p>
    @else
        @php $listeDecisions = $decisions->get($id, collect()); @endphp
        @if($listeDecisions->isEmpty())
            <p class="legende" style="margin:0">Aucune décision enregistrée.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Étape</th>
                            <th>Résultat</th>
                            <th>Motif</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($listeDecisions as $d)
                            @php $res = $champ($d, ['resultat', 'decision', 'statut'], '—'); @endphp
                            <tr>
                                <td><strong>{{ $champ($d, ['etape', 'niveau'], 'Décision') }}</strong></td>
                                <td>
                                    <span class="badge {{ $res === 'VALIDEE' ? 'statut-validee' : 'statut-refusee' }}">
                                        {{ $res === 'VALIDEE' ? 'Validée' : ($res === 'REFUSEE' ? 'Refusée' : $res) }}
                                    </span>
                                </td>
                                <td>{{ $champ($d, ['motif', 'commentaire'], '—') }}</td>
                                <td class="legende">{{ $dateFr($champ($d, ['date_decision', 'created_at', 'date']), 'd/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif
</div>
@endsection
