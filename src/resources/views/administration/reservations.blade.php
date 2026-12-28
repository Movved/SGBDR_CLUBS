@extends('layouts.app')
@section('title', 'Réservation des salles')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('administration.index') }}">Retour aux demandes</a>
@endsection

@section('content')
@php
    $resStatuts = [
        'EN_ATTENTE' => ['classe' => 'statut-attente', 'libelle' => 'En attente'],
        'CONFIRMEE' => ['classe' => 'statut-validee', 'libelle' => 'Confirmée'],
        'REFUSEE' => ['classe' => 'statut-refusee', 'libelle' => 'Refusée'],
    ];
@endphp

<div class="card">
    <h1>Réservation des salles</h1>
    <p class="legende" style="margin:0">
        Consultez la disponibilité des salles et confirmez ou refusez les réservations demandées pour les activités validées par le Parrain et le Responsable.
    </p>
</div>

<div class="grille">
    <div class="card">
        <div class="chiffre">{{ $stats['en_attente'] }}</div>
        <div class="legende">À confirmer</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['confirmees'] }}</div>
        <div class="legende">Confirmées</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['refusees'] }}</div>
        <div class="legende">Refusées</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['salles'] }}</div>
        <div class="legende">Salles actives</div>
    </div>
</div>

<div class="card">
    <div class="flex-between" style="margin-bottom:1rem">
        <h2 style="margin:0">Demandes de réservation</h2>
    </div>

    <form method="GET" action="{{ route('administration.reservations') }}" class="flex-row" style="align-items:flex-end; margin-bottom:1.25rem">
        <div>
            <label for="salle" style="margin-top:0">Salle</label>
            <select id="salle" name="salle" style="width:auto; min-width:210px">
                <option value="">Toutes les salles</option>
                @foreach($salles as $s)
                    <option value="{{ $s->id_salle }}" @selected((string) $salleId === (string) $s->id_salle)>
                        {{ $s->nom }} ({{ $s->capacite }} places)
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="statut" style="margin-top:0">Statut</label>
            <select id="statut" name="statut" style="width:auto; min-width:180px">
                <option value="">Tous les statuts</option>
                <option value="EN_ATTENTE" @selected($statut === 'EN_ATTENTE')>En attente</option>
                <option value="CONFIRMEE" @selected($statut === 'CONFIRMEE')>Confirmée</option>
                <option value="REFUSEE" @selected($statut === 'REFUSEE')>Refusée</option>
            </select>
        </div>
        <button type="submit" class="btn">Filtrer</button>
        @if($statut || $salleId)
            <a class="btn btn-secondaire" href="{{ route('administration.reservations') }}">Réinitialiser</a>
        @endif
    </form>

    @if($reservations->isEmpty())
        <p class="legende" style="margin:0">Aucune réservation ne correspond aux critères sélectionnés.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Activité / Club</th>
                        <th>Salle</th>
                        <th>Date & horaire</th>
                        <th>Participants / Capacité</th>
                        <th>Statut</th>
                        <th>Traitée par</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $res)
                        @php
                            $rs = $resStatuts[$res->statut] ?? ['classe' => 'statut-brouillon', 'libelle' => $res->statut];
                            $act = $res->activite;
                            $salle = $res->salle;
                            $capaciteInsuffisante = $salle && $act && $salle->capacite < $act->nb_participants_prevus;
                            $conflitTitre = $conflitsIds[$res->id_reservation] ?? null;
                            $peutConfirmer = $res->statut === 'EN_ATTENTE' && $act && in_array($act->statut, ['VALIDEE_RESPONSABLE', 'VALIDEE'], true);
                        @endphp
                        <tr>
                            <td>
                                @if($act)
                                    <a href="{{ route('administration.demandes.show', $act->id_activite) }}" style="font-weight:600; text-decoration:none">
                                        {{ $act->titre }}
                                    </a>
                                    <div class="legende" style="font-size:13px">{{ $act->mandat?->organisation?->nom ?? '—' }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <strong>{{ $salle?->nom ?? '—' }}</strong>
                                <div class="legende" style="font-size:13px">{{ $salle?->type_salle ?? '' }}</div>
                            </td>
                            <td>
                                <div>{{ \Carbon\Carbon::parse($res->date_utilisation)->format('d/m/Y') }}</div>
                                <div class="legende" style="font-size:13px">
                                    {{ substr((string) $res->heure_debut, 0, 5) }} - {{ substr((string) $res->heure_fin, 0, 5) }}
                                </div>
                            </td>
                            <td>
                                {{ $act?->nb_participants_prevus ?? '—' }} / {{ $salle?->capacite ?? '—' }}
                                @if($capaciteInsuffisante)
                                    <div class="erreur" style="font-size:12px">Capacité insuffisante (R9)</div>
                                @endif
                                @if($conflitTitre)
                                    <div class="erreur" style="font-size:12px">Conflit avec « {{ $conflitTitre }} »</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $rs['classe'] }}">{{ $rs['libelle'] }}</span>
                            </td>
                            <td class="legende">
                                {{ $res->confirmeur?->utilisateur?->nom_complet ?? '—' }}
                            </td>
                            <td>
                                @if($peutConfirmer)
                                    <div class="flex-row" style="gap:.4rem; flex-wrap:nowrap">
                                        <form method="POST" action="{{ route('administration.reservations.decider', $res->id_reservation) }}" style="margin:0">
                                            @csrf
                                            <input type="hidden" name="statut" value="CONFIRMEE">
                                            <button type="submit" class="btn" style="padding:.4rem .8rem; font-size:13px">Confirmer</button>
                                        </form>
                                        <form method="POST" action="{{ route('administration.reservations.decider', $res->id_reservation) }}" style="margin:0">
                                            @csrf
                                            <input type="hidden" name="statut" value="REFUSEE">
                                            <button type="submit" class="btn btn-danger" style="padding:.4rem .8rem; font-size:13px">Refuser</button>
                                        </form>
                                    </div>
                                @elseif($res->statut === 'EN_ATTENTE')
                                    <span class="legende" style="font-size:13px">En attente de validation préalable</span>
                                @else
                                    <span class="legende" style="font-size:13px">Traitée</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="card">
    <h2>Salles disponibles et dates réservées</h2>
    <p class="legende" style="margin-top:0">Réservations confirmées à venir par salle.</p>

    @if($salles->isEmpty())
        <p class="legende" style="margin:0">Aucune salle active enregistrée.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Salle</th>
                        <th>Type</th>
                        <th>Capacité</th>
                        <th>Localisation</th>
                        <th>Créneaux confirmés à venir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($salles as $s)
                        <tr>
                            <td>
                                <strong>{{ $s->nom }}</strong>
                                @if($s->equipements)
                                    <div class="legende" style="font-size:13px">{{ $s->equipements }}</div>
                                @endif
                            </td>
                            <td class="legende">{{ $s->type_salle }}</td>
                            <td>{{ $s->capacite }} places</td>
                            <td class="legende">{{ $s->localisation ?: '—' }}</td>
                            <td>
                                @if($s->reservations->isEmpty())
                                    <span class="badge statut-validee">Libre</span>
                                @else
                                    <div style="display:flex; flex-direction:column; gap:.3rem">
                                        @foreach($s->reservations as $r)
                                            <div style="font-size:14px">
                                                <span class="badge statut-realisee">
                                                    {{ \Carbon\Carbon::parse($r->date_utilisation)->format('d/m/Y') }}
                                                    · {{ substr((string) $r->heure_debut, 0, 5) }}–{{ substr((string) $r->heure_fin, 0, 5) }}
                                                </span>
                                                <span class="legende" style="font-size:13px; margin-left:.25rem">
                                                    {{ $r->activite?->titre ?? '—' }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
