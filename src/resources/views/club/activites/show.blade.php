@extends('layouts.app')
@section('title', 'Suivi et dépôt')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('club.activites.index') }}">Retour à mes activités</a>
@endsection

@section('content')
@php
    $decisionsParEtape = $activite->decisions->keyBy('etape');
    $etapesCircuit = [
        ['cle' => 'PARRAIN', 'label' => '1. Parrain'],
        ['cle' => 'RESPONSABLE', 'label' => '2. Vie estudiantine'],
        ['cle' => 'VICE_DIRECTEUR', 'label' => '3a. Vice-Directeur'],
        ['cle' => 'SECRETAIRE_GENERALE', 'label' => '3b. Secrétaire Générale'],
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
            <p class="legende" style="margin:0">{{ $mandat->organisation->nom }}</p>
        </div>
        <x-statut-badge :statut="$activite->statut" />
    </div>

    <div class="meta-grille">
        <div>
            <div class="meta-label">Début</div>
            <div class="meta-valeur">{{ \Carbon\Carbon::parse($activite->date_debut)->format('d/m/Y à H:i') }}</div>
        </div>
        <div>
            <div class="meta-label">Fin</div>
            <div class="meta-valeur">{{ \Carbon\Carbon::parse($activite->date_fin)->format('d/m/Y à H:i') }}</div>
        </div>
        <div>
            <div class="meta-label">Participants prévus</div>
            <div class="meta-valeur">{{ $activite->nb_participants_prevus }}</div>
        </div>
        <div>
            <div class="meta-label">Budget</div>
            <div class="meta-valeur">{{ number_format((float) $activite->budget, 2, ',', ' ') }} MAD</div>
        </div>
    </div>

    @if($activite->objectif)
        <div style="margin-top:1rem">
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

    <div class="flex-row" style="margin-top:1.5rem">
        @if($activite->statut === 'BROUILLON')
            <form method="POST" action="{{ route('club.activites.deposer', $activite->id_activite) }}" style="margin:0"
                  onsubmit="return confirm('Confirmer le dépôt de cette activité ? Elle ne pourra plus être modifiée.')">
                @csrf
                <button type="submit">Déposer la demande</button>
            </form>
            <a class="btn btn-secondaire" href="{{ route('club.activites.edit', $activite->id_activite) }}">Modifier le brouillon</a>
        @endif

        @if(! in_array($activite->statut, ['REFUSEE', 'REALISEE', 'ARCHIVEE'], true))
            <a class="btn btn-secondaire" href="{{ route('club.activites.reservations.index', $activite->id_activite) }}">
                Demander / Voir les salles ({{ $activite->reservations->count() }})
            </a>
        @endif

        @if(in_array($activite->statut, ['VALIDEE', 'REALISEE', 'ARCHIVEE'], true))
            <a class="btn btn-secondaire" href="{{ route('club.activites.bilan.edit', $activite->id_activite) }}">
                {{ $activite->bilan ? 'Modifier le bilan' : 'Déposer le bilan' }}
            </a>
        @endif

        <a class="btn btn-secondaire" href="{{ route('club.documents.index', ['activite' => $activite->id_activite]) }}">
            Demande imprimable
        </a>
    </div>
</div>

<div class="card">
    <h2>Avancement du circuit de validation</h2>
    <div class="grille" style="margin-bottom:0">
        @foreach($etapesCircuit as $etape)
            @php $dec = $decisionsParEtape->get($etape['cle']); @endphp
            <div class="card" style="background:var(--fond-page)">
                <div class="meta-label">{{ $etape['label'] }}</div>
                @if($dec)
                    <p style="margin:.35rem 0">
                        <span class="badge {{ $dec->resultat === 'VALIDEE' ? 'statut-validee' : 'statut-refusee' }}">
                            {{ $dec->resultat === 'VALIDEE' ? 'Validée' : 'Refusée' }}
                        </span>
                    </p>
                    <div class="legende">{{ $dec->personnel?->utilisateur?->nom_complet ?? '—' }}</div>
                    <div class="legende">{{ \Carbon\Carbon::parse($dec->date_decision)->format('d/m/Y H:i') }}</div>
                    @if($dec->motif)
                        <p style="margin:.5rem 0 0;font-size:14px">Motif : {{ $dec->motif }}</p>
                    @endif
                @else
                    <p style="margin:.35rem 0"><span class="badge statut-brouillon">En attente</span></p>
                @endif
            </div>
        @endforeach
    </div>
</div>

<div class="card">
    <div class="flex-between" style="margin-bottom:.75rem">
        <h2 style="margin:0">Réservations de salles</h2>
        @if(! in_array($activite->statut, ['REFUSEE', 'REALISEE', 'ARCHIVEE'], true))
            <a class="btn btn-secondaire" href="{{ route('club.activites.reservations.index', $activite->id_activite) }}">Réserver une salle</a>
        @endif
    </div>
    @if($activite->reservations->isEmpty())
        <p class="legende" style="margin:0">Aucune salle demandée. Une réservation confirmée est requise pour la validation finale (règle R10).</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Salle</th>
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
                            <td>{{ $r->salle?->nom ?? '—' }} ({{ $r->salle?->capacite ?? '—' }} pl.)</td>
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
@endsection
