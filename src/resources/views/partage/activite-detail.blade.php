@extends('layouts.app')
@section('title', 'Détail de l\'activité')

@section('topbar_actions')
    <a class="btn btn-secondaire no-print" href="{{ route('calendrier.index') }}">Retour au calendrier</a>
@endsection

@section('content')
@php
    $org = $activite->mandat?->organisation;
    $etapesLabels = [
        'PARRAIN' => 'Parrain',
        'RESPONSABLE' => 'Responsable Vie estudiantine',
        'VICE_DIRECTEUR' => 'Vice-Directeur',
        'SECRETAIRE_GENERALE' => 'Secrétaire Générale',
    ];
    $resStatuts = [
        'EN_ATTENTE' => ['classe' => 'statut-attente', 'libelle' => 'En attente'],
        'CONFIRMEE' => ['classe' => 'statut-validee', 'libelle' => 'Confirmée'],
        'REFUSEE' => ['classe' => 'statut-refusee', 'libelle' => 'Refusée'],
    ];
@endphp

<div class="card">
    <div class="flex-between">
        <div>
            <h1>{{ $activite->titre }}</h1>
            @if($org)
                <p class="legende" style="margin:0">
                    Club : <a href="{{ route('organisations.trombinoscope', $org->id_organisation) }}">{{ $org->nom }}</a>
                    @if($org->parrain?->utilisateur)
                        — Parrain : {{ $org->parrain->utilisateur->nom_complet }}
                    @endif
                </p>
            @endif
        </div>
        <x-statut-badge :statut="$activite->statut" />
    </div>

    <div class="meta-grille">
        <div>
            <div class="meta-label">Date de début</div>
            <div class="meta-valeur">{{ \Carbon\Carbon::parse($activite->date_debut)->format('d/m/Y à H:i') }}</div>
        </div>
        <div>
            <div class="meta-label">Date de fin</div>
            <div class="meta-valeur">{{ \Carbon\Carbon::parse($activite->date_fin)->format('d/m/Y à H:i') }}</div>
        </div>
        <div>
            <div class="meta-label">Participants prévus</div>
            <div class="meta-valeur">{{ $activite->nb_participants_prevus }}</div>
        </div>
        <div>
            <div class="meta-label">Budget prévisionnel</div>
            <div class="meta-valeur">{{ number_format((float) $activite->budget, 2, ',', ' ') }} MAD</div>
        </div>
        <div>
            <div class="meta-label">Déposant</div>
            <div class="meta-valeur">{{ $activite->deposant?->utilisateur?->nom_complet ?? 'Non déposée' }}</div>
        </div>
        <div>
            <div class="meta-label">Date de dépôt</div>
            <div class="meta-valeur">
                {{ $activite->date_depot ? \Carbon\Carbon::parse($activite->date_depot)->format('d/m/Y à H:i') : 'En brouillon' }}
            </div>
        </div>
    </div>

    @if($activite->objectif)
        <div style="margin-top:1.25rem">
            <div class="meta-label">Objectif</div>
            <p style="margin:.25rem 0 0">{{ $activite->objectif }}</p>
        </div>
    @endif

    @if($activite->description)
        <div style="margin-top:1rem">
            <div class="meta-label">Description</div>
            <p style="margin:.25rem 0 0">{{ $activite->description }}</p>
        </div>
    @endif

    @if($activite->affiche)
        <div style="margin-top:1.25rem">
            <div class="meta-label">Affiche</div>
            <img src="{{ asset($activite->affiche) }}" alt="Affiche de {{ $activite->titre }}"
                 style="max-width:340px;width:100%;border-radius:8px;border:1px solid var(--bordure);margin-top:.4rem">
        </div>
    @endif
</div>

<div class="card">
    <h2>Décisions et commentaires</h2>
    @if($activite->decisions->isEmpty())
        <p class="legende" style="margin:0">Aucune décision enregistrée pour le moment.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Étape</th>
                        <th>Décideur</th>
                        <th>Résultat</th>
                        <th>Commentaire / Motif</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activite->decisions as $d)
                        <tr>
                            <td>{{ $etapesLabels[$d->etape] ?? $d->etape }}</td>
                            <td>{{ $d->personnel?->utilisateur?->nom_complet ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $d->resultat === 'VALIDEE' ? 'statut-validee' : 'statut-refusee' }}">
                                    {{ $d->resultat === 'VALIDEE' ? 'Validée' : 'Refusée' }}
                                </span>
                            </td>
                            <td>{{ $d->motif ?: '—' }}</td>
                            <td class="legende">{{ \Carbon\Carbon::parse($d->date_decision)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="card">
    <h2>Réservations de salles</h2>
    @if($activite->reservations->isEmpty())
        <p class="legende" style="margin:0">Aucune demande de salle associée à cette activité.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Salle</th>
                        <th>Capacité</th>
                        <th>Date</th>
                        <th>Horaire</th>
                        <th>Statut</th>
                        <th>Confirmée par</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activite->reservations as $r)
                        @php $rs = $resStatuts[$r->statut] ?? ['classe' => 'statut-brouillon', 'libelle' => $r->statut]; @endphp
                        <tr>
                            <td>{{ $r->salle?->nom ?? '—' }}</td>
                            <td>{{ $r->salle?->capacite ?? '—' }} places</td>
                            <td>{{ \Carbon\Carbon::parse($r->date_utilisation)->format('d/m/Y') }}</td>
                            <td>{{ substr($r->heure_debut, 0, 5) }} - {{ substr($r->heure_fin, 0, 5) }}</td>
                            <td><span class="badge {{ $rs['classe'] }}">{{ $rs['libelle'] }}</span></td>
                            <td>{{ $r->confirmeur?->utilisateur?->nom_complet ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="card">
    <h2>Bilan post-activité</h2>
    @if(! $activite->bilan)
        <p class="legende" style="margin:0">Aucun bilan n'a encore été déposé pour cette activité.</p>
    @else
        <div class="meta-grille" style="margin-top:0">
            <div>
                <div class="meta-label">Participants réels</div>
                <div class="meta-valeur">{{ $activite->bilan->nb_participants_reels }}</div>
            </div>
            <div>
                <div class="meta-label">Prix remportés</div>
                <div class="meta-valeur">{{ $activite->bilan->nb_prix }}</div>
            </div>
            <div>
                <div class="meta-label">Date du bilan</div>
                <div class="meta-valeur">
                    {{ $activite->bilan->date_bilan ? \Carbon\Carbon::parse($activite->bilan->date_bilan)->format('d/m/Y') : '—' }}
                </div>
            </div>
        </div>
        @if($activite->bilan->resume)
            <div style="margin-top:1rem">
                <div class="meta-label">Résumé</div>
                <p style="margin:.25rem 0 0">{{ $activite->bilan->resume }}</p>
            </div>
        @endif
        @if($activite->bilan->difficultes)
            <div style="margin-top:1rem">
                <div class="meta-label">Difficultés rencontrées</div>
                <p style="margin:.25rem 0 0">{{ $activite->bilan->difficultes }}</p>
            </div>
        @endif
        @if($activite->bilan->liens_medias)
            <div style="margin-top:1rem">
                <div class="meta-label">Liens médias</div>
                <p style="margin:.25rem 0 0">{{ $activite->bilan->liens_medias }}</p>
            </div>
        @endif
    @endif
</div>

<div class="card">
    <h2>Historique des changements</h2>
    @if($activite->historiques->isEmpty())
        <p class="legende" style="margin:0">Aucun historique enregistré.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Action</th>
                        <th>Ancien statut</th>
                        <th>Nouveau statut</th>
                        <th>Utilisateur</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activite->historiques as $h)
                        <tr>
                            <td class="legende">{{ \Carbon\Carbon::parse($h->date_action)->format('d/m/Y H:i') }}</td>
                            <td>{{ $h->action }}</td>
                            <td>
                                @if($h->ancien_statut)
                                    <x-statut-badge :statut="$h->ancien_statut" />
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($h->nouveau_statut)
                                    <x-statut-badge :statut="$h->nouveau_statut" />
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $h->utilisateur?->nom_complet ?? 'Système' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
