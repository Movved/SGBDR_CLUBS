@extends('layouts.app')
@section('title', 'Calendrier global')

@section('content')
@php
    $classeStatut = fn (string $s) => match ($s) {
        'BROUILLON' => 'statut-brouillon',
        'SOUMISE', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE' => 'statut-attente',
        'VALIDEE' => 'statut-validee',
        'REFUSEE' => 'statut-refusee',
        'REALISEE' => 'statut-realisee',
        'ARCHIVEE' => 'statut-archivee',
        default => 'statut-brouillon',
    };
    $aujourdhui = now()->format('Y-m-d');
@endphp

<div class="card">
    <div class="flex-between" style="margin-bottom:1.25rem">
        <div>
            <h1>Calendrier global</h1>
            <p class="legende" style="margin:0">{{ $libelleMois }} — Activités validées et réalisées</p>
        </div>

        <div class="flex-row">
            <a class="btn btn-secondaire" href="{{ route('calendrier.index', array_filter(['mois' => $moisPrecedent, 'organisation' => $idOrganisation])) }}">
                Mois précédent
            </a>
            <a class="btn btn-secondaire" href="{{ route('calendrier.index', array_filter(['organisation' => $idOrganisation])) }}">
                Aujourd'hui
            </a>
            <a class="btn btn-secondaire" href="{{ route('calendrier.index', array_filter(['mois' => $moisSuivant, 'organisation' => $idOrganisation])) }}">
                Mois suivant
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('calendrier.index') }}" class="flex-row" style="margin-bottom:1.25rem">
        <input type="hidden" name="mois" value="{{ $debutMois->format('Y-m') }}">
        <div style="min-width:240px">
            <select name="organisation" onchange="this.form.submit()" aria-label="Filtrer par club">
                <option value="">Tous les clubs</option>
                @foreach($clubs as $club)
                    <option value="{{ $club->id_organisation }}" {{ (int) $idOrganisation === (int) $club->id_organisation ? 'selected' : '' }}>
                        {{ $club->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit">Filtrer</button>
        @if($idOrganisation)
            <a class="btn btn-secondaire" href="{{ route('organisations.trombinoscope', $idOrganisation) }}">
                Voir le trombinoscope
            </a>
        @endif
    </form>

    <div class="cal-grid">
        @foreach(['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'] as $jourNom)
            <div class="cal-head">{{ $jourNom }}</div>
        @endforeach

        @foreach($jours as $jour)
            @php
                $cle = $jour->format('Y-m-d');
                $horsMois = $jour->month !== $debutMois->month;
                $estAujourdhui = $cle === $aujourdhui;
                $evenements = $parJour[$cle] ?? [];
            @endphp
            <div class="cal-cell {{ $horsMois ? 'hors-mois' : '' }} {{ $estAujourdhui ? 'aujourdhui' : '' }}">
                <div class="cal-day">{{ $jour->day }}</div>
                @foreach($evenements as $ev)
                    <a href="{{ route('activites.show', $ev->id_activite) }}"
                       class="cal-event {{ $classeStatut($ev->statut) }}"
                       title="{{ $ev->titre }} — {{ $ev->mandat?->organisation?->nom }}">
                        {{ $ev->titre }}
                    </a>
                @endforeach
            </div>
        @endforeach
    </div>
</div>

<div class="card">
    <h2>Activités de {{ $libelleMois }} ({{ $activites->count() }})</h2>
    @if($activites->isEmpty())
        <p class="legende" style="margin:0">Aucune activité programmée pour cette période.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Activité</th>
                        <th>Club</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activites as $act)
                        <tr>
                            <td><strong>{{ $act->titre }}</strong></td>
                            <td>
                                @if($act->mandat?->organisation)
                                    <a href="{{ route('organisations.trombinoscope', $act->mandat->organisation->id_organisation) }}">
                                        {{ $act->mandat->organisation->nom }}
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="legende">{{ \Carbon\Carbon::parse($act->date_debut)->format('d/m/Y H:i') }}</td>
                            <td class="legende">{{ \Carbon\Carbon::parse($act->date_fin)->format('d/m/Y H:i') }}</td>
                            <td><x-statut-badge :statut="$act->statut" /></td>
                            <td>
                                <a class="btn btn-secondaire" href="{{ route('activites.show', $act->id_activite) }}">
                                    Consulter
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
