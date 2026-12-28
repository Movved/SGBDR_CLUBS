@extends('layouts.app')
@section('title', 'Documents du club')

@section('topbar_actions')
    <button type="button" class="no-print" onclick="window.print()">Imprimer / Exporter en PDF</button>
@endsection

@section('content')
<div class="card no-print">
    <div class="flex-between">
        <form method="GET" action="{{ route('club.documents.index') }}" class="flex-row">
            <label for="selectActivite" style="margin:0">Activité à imprimer :</label>
            <select id="selectActivite" name="activite" style="width:auto;min-width:260px" onchange="this.form.submit()">
                @forelse($activites as $act)
                    <option value="{{ $act->id_activite }}" @selected($activiteSelectionnee?->id_activite === $act->id_activite)>
                        {{ $act->titre }} ({{ $act->statut }})
                    </option>
                @empty
                    <option value="">Aucune activité</option>
                @endforelse
            </select>
        </form>
        <div class="flex-row">
            <a class="btn btn-secondaire" href="{{ route('organisations.trombinoscope', $organisation->id_organisation) }}">
                Trombinoscope du bureau
            </a>
            <button type="button" onclick="window.print()">Imprimer / PDF</button>
        </div>
    </div>
</div>

@if($activiteSelectionnee)
    @php
        $decisionsParEtape = $activiteSelectionnee->decisions->keyBy('etape');
        $etapesSignatures = [
            'PARRAIN' => 'Parrain / Marraine du club',
            'RESPONSABLE' => 'Responsable Vie estudiantine',
            'VICE_DIRECTEUR' => 'Vice-Directeur',
            'SECRETAIRE_GENERALE' => 'Secrétaire Générale',
        ];
    @endphp
    <div class="card">
        <div class="flex-between" style="border-bottom:2px solid var(--bleu-nuit);padding-bottom:1rem;margin-bottom:1.25rem">
            <div>
                <div class="legende">ENSET — Plannit · Demande officielle d'activité parauniversitaire</div>
                <h1 style="margin-top:.25rem">{{ $activiteSelectionnee->titre }}</h1>
                <p class="legende" style="margin:0">
                    {{ $organisation->nom }} — Mandat {{ \Carbon\Carbon::parse($mandat->date_debut)->format('Y') }}/{{ \Carbon\Carbon::parse($mandat->date_fin)->format('Y') }}
                </p>
            </div>
            <x-statut-badge :statut="$activiteSelectionnee->statut" />
        </div>

        <div class="meta-grille">
            <div>
                <div class="meta-label">Déposant (Président)</div>
                <div class="meta-valeur">{{ $activiteSelectionnee->deposant?->utilisateur?->nom_complet ?? 'Brouillon' }}</div>
            </div>
            <div>
                <div class="meta-label">Date de début</div>
                <div class="meta-valeur">{{ \Carbon\Carbon::parse($activiteSelectionnee->date_debut)->format('d/m/Y à H:i') }}</div>
            </div>
            <div>
                <div class="meta-label">Date de fin</div>
                <div class="meta-valeur">{{ \Carbon\Carbon::parse($activiteSelectionnee->date_fin)->format('d/m/Y à H:i') }}</div>
            </div>
            <div>
                <div class="meta-label">Participants prévus</div>
                <div class="meta-valeur">{{ $activiteSelectionnee->nb_participants_prevus }}</div>
            </div>
            <div>
                <div class="meta-label">Budget prévisionnel</div>
                <div class="meta-valeur">{{ number_format((float) $activiteSelectionnee->budget, 2, ',', ' ') }} MAD</div>
            </div>
            <div>
                <div class="meta-label">Salles demandées</div>
                <div class="meta-valeur">
                    @forelse($activiteSelectionnee->reservations as $r)
                        <div>{{ $r->salle?->nom }} ({{ \Carbon\Carbon::parse($r->date_utilisation)->format('d/m/Y') }}, {{ substr($r->heure_debut, 0, 5) }}-{{ substr($r->heure_fin, 0, 5) }}, {{ $r->statut }})</div>
                    @empty
                        Aucune salle associée
                    @endforelse
                </div>
            </div>
        </div>

        @if($activiteSelectionnee->objectif)
            <div style="margin-top:1rem">
                <div class="meta-label">Objectif</div>
                <p style="margin:.25rem 0 0">{{ $activiteSelectionnee->objectif }}</p>
            </div>
        @endif

        @if($activiteSelectionnee->description)
            <div style="margin-top:1rem">
                <div class="meta-label">Description</div>
                <p style="margin:.25rem 0 0">{{ $activiteSelectionnee->description }}</p>
            </div>
        @endif

        @if($activiteSelectionnee->affiche)
            <div style="margin-top:1.25rem">
                <div class="meta-label">Affiche officielle</div>
                <img src="{{ asset($activiteSelectionnee->affiche) }}" alt="Affiche"
                     style="max-width:300px;width:100%;border-radius:8px;border:1px solid var(--bordure);margin-top:.4rem">
            </div>
        @endif

        <h2 style="margin-top:1.75rem">Signatures électroniques de validation</h2>
        <div class="grille" style="margin-bottom:0">
            @foreach($etapesSignatures as $cle => $label)
                @php $dec = $decisionsParEtape->get($cle); @endphp
                <div class="card" style="background:var(--fond-page)">
                    <div class="meta-label">{{ $label }}</div>
                    @if($dec)
                        <p style="margin:.35rem 0">
                            <span class="badge {{ $dec->resultat === 'VALIDEE' ? 'statut-validee' : 'statut-refusee' }}">
                                {{ $dec->resultat === 'VALIDEE' ? 'Signée — Validée' : 'Refusée' }}
                            </span>
                        </p>
                        <div style="font-weight:600;color:var(--bleu-nuit)">{{ $dec->personnel?->utilisateur?->nom_complet ?? '—' }}</div>
                        <div class="legende">Le {{ \Carbon\Carbon::parse($dec->date_decision)->format('d/m/Y à H:i') }}</div>
                    @else
                        <p class="legende" style="margin:.5rem 0 0">En attente de signature</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="card">
        <p class="legende" style="margin:0">Aucune activité créée pour le moment.</p>
    </div>
@endif

<div class="card">
    <h2>Liste des membres du bureau — {{ $organisation->nom }}</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nom complet</th>
                    <th>Fonction</th>
                    <th>CNE</th>
                    <th>Filière</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach($membres as $m)
                    <tr>
                        <td><strong>{{ $m->prenom }} {{ $m->nom }}</strong></td>
                        <td>{{ $m->fonction }}</td>
                        <td>{{ $m->cne }}</td>
                        <td>{{ $m->filiere }}</td>
                        <td class="legende">{{ $m->email }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
