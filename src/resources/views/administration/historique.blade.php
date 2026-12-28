@extends('layouts.app')
@section('title', 'Historique administratif')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('administration.index') }}">Retour aux demandes</a>
@endsection

@section('content')
@php
    $etapesLabels = [
        'VICE_DIRECTEUR' => 'Vice-Directeur',
        'SECRETAIRE_GENERALE' => 'Secrétaire Générale',
    ];
    $resStatuts = [
        'CONFIRMEE' => ['classe' => 'statut-validee', 'libelle' => 'Confirmée'],
        'REFUSEE' => ['classe' => 'statut-refusee', 'libelle' => 'Refusée'],
    ];
@endphp

<div class="card">
    <h1>Historique administratif</h1>
    <p class="legende" style="margin:0">
        Journal des décisions finales (Vice-Directeur et Secrétaire Générale) et des réservations de salles traitées.
    </p>
</div>

<div class="grille">
    <div class="card">
        <div class="chiffre">{{ $stats['total'] }}</div>
        <div class="legende">Total des décisions</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['validees'] }}</div>
        <div class="legende">Validées</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['refusees'] }}</div>
        <div class="legende">Refusées</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['mes_decisions'] }}</div>
        <div class="legende">Mes décisions</div>
    </div>
</div>

<div class="card">
    <h2 style="margin-bottom:1rem">Décisions sur les demandes d'activités</h2>

    <form method="GET" action="{{ route('administration.historique') }}" class="flex-row" style="align-items:flex-end; margin-bottom:1.25rem">
        <div>
            <label for="etape" style="margin-top:0">Signataire</label>
            <select id="etape" name="etape" style="width:auto; min-width:210px">
                <option value="">Tous</option>
                <option value="VICE_DIRECTEUR" @selected($etape === 'VICE_DIRECTEUR')>Vice-Directeur</option>
                <option value="SECRETAIRE_GENERALE" @selected($etape === 'SECRETAIRE_GENERALE')>Secrétaire Générale</option>
            </select>
        </div>
        <div>
            <label for="resultat" style="margin-top:0">Décision</label>
            <select id="resultat" name="resultat" style="width:auto; min-width:170px">
                <option value="">Toutes</option>
                <option value="VALIDEE" @selected($resultat === 'VALIDEE')>Validée</option>
                <option value="REFUSEE" @selected($resultat === 'REFUSEE')>Refusée</option>
            </select>
        </div>
        <button type="submit" class="btn">Filtrer</button>
        @if($etape || $resultat)
            <a class="btn btn-secondaire" href="{{ route('administration.historique') }}">Réinitialiser</a>
        @endif
    </form>

    @if($decisions->isEmpty())
        <p class="legende" style="margin:0">Aucune décision administrative enregistrée pour ces critères.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Activité</th>
                        <th>Club</th>
                        <th>Étape</th>
                        <th>Décideur</th>
                        <th>Résultat</th>
                        <th>Motif / Observation</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($decisions as $d)
                        <tr>
                            <td class="legende">{{ \Carbon\Carbon::parse($d->date_decision)->format('d/m/Y H:i') }}</td>
                            <td><strong>{{ $d->activite?->titre ?? '—' }}</strong></td>
                            <td>{{ $d->activite?->mandat?->organisation?->nom ?? '—' }}</td>
                            <td class="legende">{{ $etapesLabels[$d->etape] ?? $d->etape }}</td>
                            <td>{{ $d->personnel?->utilisateur?->nom_complet ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $d->resultat === 'VALIDEE' ? 'statut-validee' : 'statut-refusee' }}">
                                    {{ $d->resultat === 'VALIDEE' ? 'Validée' : 'Refusée' }}
                                </span>
                            </td>
                            <td>{{ $d->motif ?: '—' }}</td>
                            <td>
                                @if($d->activite)
                                    <a class="btn btn-secondaire" href="{{ route('administration.demandes.show', $d->activite->id_activite) }}">Voir</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($decisions->hasPages())
            <div style="margin-top:1rem">
                {{ $decisions->links() }}
            </div>
        @endif
    @endif
</div>

<div class="card">
    <div class="flex-between" style="margin-bottom:.75rem">
        <h2 style="margin:0">Dernières réservations traitées</h2>
        <a class="legende" href="{{ route('administration.reservations') }}">Gérer les réservations →</a>
    </div>

    @if($reservationsTraitees->isEmpty())
        <p class="legende" style="margin:0">Aucune réservation confirmée ou refusée pour le moment.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Salle</th>
                        <th>Activité</th>
                        <th>Club</th>
                        <th>Date & horaire</th>
                        <th>Statut</th>
                        <th>Traitée par</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservationsTraitees as $r)
                        @php $rs = $resStatuts[$r->statut] ?? ['classe' => 'statut-brouillon', 'libelle' => $r->statut]; @endphp
                        <tr>
                            <td><strong>{{ $r->salle?->nom ?? '—' }}</strong></td>
                            <td>{{ $r->activite?->titre ?? '—' }}</td>
                            <td class="legende">{{ $r->activite?->mandat?->organisation?->nom ?? '—' }}</td>
                            <td class="legende">
                                {{ \Carbon\Carbon::parse($r->date_utilisation)->format('d/m/Y') }}
                                · {{ substr((string) $r->heure_debut, 0, 5) }} - {{ substr((string) $r->heure_fin, 0, 5) }}
                            </td>
                            <td><span class="badge {{ $rs['classe'] }}">{{ $rs['libelle'] }}</span></td>
                            <td>{{ $r->confirmeur?->utilisateur?->nom_complet ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
