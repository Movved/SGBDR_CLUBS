@extends('layouts.app')
@section('title', 'Demandes d\'activités')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('administration.reservations') }}">Réservation des salles</a>
@endsection

@section('content')
@php
    $etapesLabels = [
        'VICE_DIRECTEUR' => 'Vice-Directeur',
        'SECRETAIRE_GENERALE' => 'Secrétaire Générale',
    ];
@endphp

<div class="card">
    <div class="flex-between">
        <div>
            <h1>Bonjour {{ $user->prenom }}</h1>
            <p class="legende" style="margin:0">
                Administration ({{ $etapesLabels[$maEtape] ?? $maEtape }}) — Confirmation des salles et validation finale par double signature.
            </p>
        </div>
        <span class="badge statut-realisee">{{ $etapesLabels[$maEtape] ?? $maEtape }}</span>
    </div>
</div>

<div class="grille">
    <div class="card">
        <div class="chiffre">{{ $stats['demandes_en_attente'] }}</div>
        <div class="legende">Demandes à valider</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['a_ma_signature'] }}</div>
        <div class="legende">En attente de ma signature</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['reservations_en_attente'] }}</div>
        <div class="legende">Réservations à confirmer</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['validees'] }}</div>
        <div class="legende">Activités validées</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['realisees'] }}</div>
        <div class="legende">Activités réalisées</div>
    </div>
</div>

<div class="card">
    <div class="flex-between" style="margin-bottom:.75rem">
        <h2 style="margin:0">Demandes en attente de validation finale</h2>
        @if($stats['reservations_en_attente'] > 0)
            <a class="btn btn-secondaire" href="{{ route('administration.reservations', ['statut' => 'EN_ATTENTE']) }}">
                {{ $stats['reservations_en_attente'] }} réservation(s) en attente
            </a>
        @endif
    </div>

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
                        <th>Salles</th>
                        <th>Vice-Directeur</th>
                        <th>Secrétaire Générale</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($demandes as $act)
                        @php
                            $decVd = $act->decisions->firstWhere('etape', 'VICE_DIRECTEUR');
                            $decSg = $act->decisions->firstWhere('etape', 'SECRETAIRE_GENERALE');
                            $nbConf = $act->reservations->where('statut', 'CONFIRMEE')->count();
                            $nbAtt = $act->reservations->where('statut', 'EN_ATTENTE')->count();
                            $jaiSigne = $act->decisions->contains('etape', $maEtape);
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $act->titre }}</strong>
                                <div class="legende" style="font-size:13px">{{ $act->nb_participants_prevus }} participants</div>
                            </td>
                            <td>{{ $act->mandat?->organisation?->nom ?? '—' }}</td>
                            <td class="legende">{{ \Carbon\Carbon::parse($act->date_debut)->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($nbConf > 0)
                                    <span class="badge statut-validee">{{ $nbConf }} confirmée(s)</span>
                                @elseif($nbAtt > 0)
                                    <span class="badge statut-attente">{{ $nbAtt }} en attente</span>
                                @else
                                    <span class="badge statut-brouillon">Aucune</span>
                                @endif
                            </td>
                            <td>
                                @if($decVd)
                                    <span class="badge {{ $decVd->resultat === 'VALIDEE' ? 'statut-validee' : 'statut-refusee' }}">
                                        {{ $decVd->resultat === 'VALIDEE' ? 'Validée' : 'Refusée' }}
                                    </span>
                                @else
                                    <span class="badge statut-attente">En attente</span>
                                @endif
                            </td>
                            <td>
                                @if($decSg)
                                    <span class="badge {{ $decSg->resultat === 'VALIDEE' ? 'statut-validee' : 'statut-refusee' }}">
                                        {{ $decSg->resultat === 'VALIDEE' ? 'Validée' : 'Refusée' }}
                                    </span>
                                @else
                                    <span class="badge statut-attente">En attente</span>
                                @endif
                            </td>
                            <td>
                                <a class="btn {{ $jaiSigne ? 'btn-secondaire' : '' }}" href="{{ route('administration.demandes.show', $act->id_activite) }}">
                                    {{ $jaiSigne ? 'Consulter' : 'Examiner' }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="card">
    <div class="flex-between" style="margin-bottom:.75rem">
        <h2 style="margin:0">Dernières activités validées et réalisées</h2>
        <a class="legende" href="{{ route('administration.historique') }}">Voir l'historique complet →</a>
    </div>

    @if($demandesTraitees->isEmpty())
        <p class="legende" style="margin:0">Aucune activité validée ou réalisée pour le moment.</p>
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
                    @foreach($demandesTraitees as $act)
                        <tr>
                            <td><strong>{{ $act->titre }}</strong></td>
                            <td>{{ $act->mandat?->organisation?->nom ?? '—' }}</td>
                            <td class="legende">{{ \Carbon\Carbon::parse($act->date_debut)->format('d/m/Y H:i') }}</td>
                            <td><x-statut-badge :statut="$act->statut" /></td>
                            <td>
                                <a class="btn btn-secondaire" href="{{ route('administration.demandes.show', $act->id_activite) }}">Détail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
