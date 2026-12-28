@extends('layouts.app')
@section('title', 'Validation finale')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('administration.index') }}">Retour aux demandes</a>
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
    $decVd = $activite->decisions->firstWhere('etape', 'VICE_DIRECTEUR');
    $decSg = $activite->decisions->firstWhere('etape', 'SECRETAIRE_GENERALE');
    $autreLabel = $etapesLabels[$autreEtape] ?? $autreEtape;
    $maLabel = $etapesLabels[$maEtape] ?? $maEtape;
@endphp

<div class="card">
    <div class="flex-between">
        <div>
            <h1>{{ $activite->titre }}</h1>
            <p class="legende" style="margin:0">
                Club : <strong>{{ $org?->nom ?? '—' }}</strong>
                @if($org?->parrain?->utilisateur)
                    · Parrain : {{ $org->parrain->utilisateur->nom_complet }}
                @endif
                · Déposée par : <strong>{{ $activite->deposant?->utilisateur?->nom_complet ?? '—' }}</strong>
            </p>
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
            <div class="meta-label">Date de dépôt</div>
            <div class="meta-valeur">
                {{ $activite->date_depot ? \Carbon\Carbon::parse($activite->date_depot)->format('d/m/Y à H:i') : '—' }}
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
                 style="max-width:340px; width:100%; border-radius:8px; border:1px solid var(--bordure); margin-top:.4rem">
        </div>
    @endif
</div>

<div class="card">
    <h2>Double signature de la Direction</h2>

    @if($autreDecision)
        <div class="alert {{ $autreDecision->resultat === 'VALIDEE' ? 'alert-ok' : 'alert-erreur' }}" style="margin-bottom:1rem">
            <strong>{{ $autreLabel }}</strong> a déjà décidé :
            <strong>{{ $autreDecision->resultat === 'VALIDEE' ? 'Validée' : 'Refusée' }}</strong>
            le {{ \Carbon\Carbon::parse($autreDecision->date_decision)->format('d/m/Y à H:i') }}.
            @if($autreDecision->motif)
                — Commentaire / Motif : « {{ $autreDecision->motif }} »
            @endif
        </div>
    @else
        <div class="alert" style="background:#FEF3C7; color:#92400E; margin-bottom:1rem">
            <strong>{{ $autreLabel }}</strong> n'a pas encore enregistré sa décision finale.
        </div>
    @endif

    <div class="grille" style="margin-bottom:0">
        <div class="card">
            <div class="meta-label">Vice-Directeur</div>
            @if($decVd)
                <div style="margin:.35rem 0">
                    <span class="badge {{ $decVd->resultat === 'VALIDEE' ? 'statut-validee' : 'statut-refusee' }}">
                        {{ $decVd->resultat === 'VALIDEE' ? 'Validée' : 'Refusée' }}
                    </span>
                </div>
                <div class="legende" style="font-size:13px">
                    {{ $decVd->personnel?->utilisateur?->nom_complet ?? '—' }} · {{ \Carbon\Carbon::parse($decVd->date_decision)->format('d/m/Y H:i') }}
                </div>
                @if($decVd->motif)
                    <p style="margin:.5rem 0 0; font-size:14px">{{ $decVd->motif }}</p>
                @endif
            @else
                <div style="margin-top:.35rem"><span class="badge statut-attente">En attente de décision</span></div>
            @endif
        </div>

        <div class="card">
            <div class="meta-label">Secrétaire Générale</div>
            @if($decSg)
                <div style="margin:.35rem 0">
                    <span class="badge {{ $decSg->resultat === 'VALIDEE' ? 'statut-validee' : 'statut-refusee' }}">
                        {{ $decSg->resultat === 'VALIDEE' ? 'Validée' : 'Refusée' }}
                    </span>
                </div>
                <div class="legende" style="font-size:13px">
                    {{ $decSg->personnel?->utilisateur?->nom_complet ?? '—' }} · {{ \Carbon\Carbon::parse($decSg->date_decision)->format('d/m/Y H:i') }}
                </div>
                @if($decSg->motif)
                    <p style="margin:.5rem 0 0; font-size:14px">{{ $decSg->motif }}</p>
                @endif
            @else
                <div style="margin-top:.35rem"><span class="badge statut-attente">En attente de décision</span></div>
            @endif
        </div>
    </div>
</div>

<div class="card">
    <div class="flex-between" style="margin-bottom:.75rem">
        <h2 style="margin:0">Réservations de salles</h2>
        <a class="btn btn-secondaire" href="{{ route('administration.reservations') }}">Gérer toutes les salles</a>
    </div>

    @if(! $aReservationConfirmee && $activite->statut === 'VALIDEE_RESPONSABLE')
        <div class="alert" style="background:#FEF3C7; color:#92400E">
            Règle R10 : au moins une réservation de salle doit être confirmée avant la validation finale complète (les deux signatures).
        </div>
    @endif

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
                        <th>Traitée par</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activite->reservations as $r)
                        @php
                            $rs = $resStatuts[$r->statut] ?? ['classe' => 'statut-brouillon', 'libelle' => $r->statut];
                            $peutConfirmer = $r->statut === 'EN_ATTENTE' && in_array($activite->statut, ['VALIDEE_RESPONSABLE', 'VALIDEE'], true);
                            $capInsuff = $r->salle && $r->salle->capacite < $activite->nb_participants_prevus;
                        @endphp
                        <tr>
                            <td><strong>{{ $r->salle?->nom ?? '—' }}</strong></td>
                            <td>
                                {{ $r->salle?->capacite ?? '—' }} places
                                @if($capInsuff)
                                    <div class="erreur" style="font-size:12px">Inférieure aux {{ $activite->nb_participants_prevus }} participants</div>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($r->date_utilisation)->format('d/m/Y') }}</td>
                            <td class="legende">{{ substr((string) $r->heure_debut, 0, 5) }} - {{ substr((string) $r->heure_fin, 0, 5) }}</td>
                            <td><span class="badge {{ $rs['classe'] }}">{{ $rs['libelle'] }}</span></td>
                            <td class="legende">{{ $r->confirmeur?->utilisateur?->nom_complet ?? '—' }}</td>
                            <td>
                                @if($peutConfirmer)
                                    <div class="flex-row" style="gap:.4rem; flex-wrap:nowrap">
                                        <form method="POST" action="{{ route('administration.reservations.decider', $r->id_reservation) }}" style="margin:0">
                                            @csrf
                                            <input type="hidden" name="statut" value="CONFIRMEE">
                                            <button type="submit" class="btn" style="padding:.4rem .8rem; font-size:13px">Confirmer</button>
                                        </form>
                                        <form method="POST" action="{{ route('administration.reservations.decider', $r->id_reservation) }}" style="margin:0">
                                            @csrf
                                            <input type="hidden" name="statut" value="REFUSEE">
                                            <button type="submit" class="btn btn-danger" style="padding:.4rem .8rem; font-size:13px">Refuser</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="legende" style="font-size:13px">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@if($activite->statut === 'VALIDEE_RESPONSABLE')
    <div class="card">
        <h2>Ma décision finale ({{ $maLabel }})</h2>

        @if($maDecision)
            <div class="alert {{ $maDecision->resultat === 'VALIDEE' ? 'alert-ok' : 'alert-erreur' }}" style="margin-bottom:0">
                Vous avez déjà enregistré votre décision :
                <strong>{{ $maDecision->resultat === 'VALIDEE' ? 'Validée' : 'Refusée' }}</strong>
                le {{ \Carbon\Carbon::parse($maDecision->date_decision)->format('d/m/Y à H:i') }}.
                @if(! $autreDecision)
                    En attente de la signature de : <strong>{{ $autreLabel }}</strong>.
                @endif
            </div>
        @else
            @if($errors->any())
                <div class="alert alert-erreur">{{ $errors->first() }}</div>
            @endif

            @if($autreDecision && $autreDecision->resultat === 'VALIDEE' && ! $aReservationConfirmee)
                <div class="alert alert-erreur">
                    Attention : {{ $autreLabel }} a déjà validé cette demande. Veuillez confirmer au moins une réservation de salle ci-dessus avant de valider définitivement.
                </div>
            @endif

            <form method="POST" action="{{ route('administration.demandes.decider', $activite->id_activite) }}" style="margin-bottom:1.5rem; padding-bottom:1.25rem; border-bottom:1px solid var(--bordure)">
                @csrf
                <input type="hidden" name="resultat" value="VALIDEE">
                <label for="commentaire_val" style="margin-top:0">Observation (facultatif)</label>
                <textarea id="commentaire_val" name="motif" rows="2" placeholder="Remarque éventuelle..." style="margin-bottom:.75rem"></textarea>
                <button type="submit" class="btn">Valider la demande</button>
            </form>

            <form method="POST" action="{{ route('administration.demandes.decider', $activite->id_activite) }}">
                @csrf
                <input type="hidden" name="resultat" value="REFUSEE">
                <label for="motif_refus" style="margin-top:0">Motif du refus (obligatoire)</label>
                <textarea id="motif_refus" name="motif" rows="3" required placeholder="Indiquez clairement le motif du refus..." style="margin-bottom:.75rem">{{ old('motif') }}</textarea>
                <button type="submit" class="btn btn-danger">Refuser la demande</button>
            </form>
        @endif
    </div>
@endif

<div class="card">
    <h2>Circuit des décisions</h2>
    @if($activite->decisions->isEmpty())
        <p class="legende" style="margin:0">Aucune décision enregistrée.</p>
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
                            <td><strong>{{ $etapesLabels[$d->etape] ?? $d->etape }}</strong></td>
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
@endsection
