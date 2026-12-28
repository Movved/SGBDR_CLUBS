@extends('layouts.app')
@section('title', 'Statistiques')

@section('content')
@php
    require resource_path('views/responsable/lecture.php');
    $parMois = $activites->groupBy(fn($a) => $dateFr($a->date_depot, 'Y-m'))->sortKeys();
    $maximum = max(1, (int) $parMois->map(fn($g) => $g->count())->max());
    $parClub = $activites->groupBy($club);
    $prix = static fn($groupe) => is_null($bilans) ? '—' : $groupe->sum(fn($a) => $bilans->get($a->getKey(), collect())->sum('nb_prix'));
@endphp

<div class="card">
    <h1>Statistiques</h1>
    <p class="legende" style="margin:0">Répartition des activités suivies par club, mois de dépôt et statut.</p>
</div>

@include('responsable.filtre')

<div class="grille">
    <div class="card"><div class="chiffre">{{ $activites->count() }}</div><div class="legende">Activités</div></div>
    <div class="card"><div class="chiffre">{{ $parClub->count() }}</div><div class="legende">Clubs représentés</div></div>
    <div class="card"><div class="chiffre">{{ $prix($activites) }}</div><div class="legende">Prix remportés</div></div>
</div>

<div class="grille">
    <div class="card">
        <h2>Dépôts par mois</h2>
        @forelse($parMois as $mois => $groupe)
            <div style="margin-bottom:.85rem">
                <div class="flex-between" style="margin-bottom:.25rem">
                    <span>{{ $mois === '—' ? 'Sans date' : \Carbon\Carbon::parse($mois.'-01')->locale('fr')->translatedFormat('F Y') }}</span>
                    <strong>{{ $groupe->count() }}</strong>
                </div>
                <div style="height:10px;border-radius:999px;background:var(--fond-page);overflow:hidden">
                    <div style="height:100%;border-radius:999px;background:var(--turquoise);width:{{ round(100 * $groupe->count() / $maximum, 2) }}%"></div>
                </div>
            </div>
        @empty
            <p class="legende" style="margin:0">Aucune activité pour cette sélection.</p>
        @endforelse
    </div>

    <div class="card">
        <h2>Statuts actuels</h2>
        @foreach($etapes as $code => $libelle)
            <div class="flex-between" style="padding:.55rem 0;border-bottom:1px solid var(--bordure)">
                <div>
                    <x-statut-badge :statut="$code" />
                    <div class="legende" style="margin-top:.2rem">{{ $libelle }}</div>
                </div>
                <strong>{{ $activites->filter(fn($a) => $statut($a) === $code)->count() }}</strong>
            </div>
        @endforeach
    </div>
</div>

<div class="card">
    <h2>Activités et prix par club</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Club</th>
                    <th>Activités</th>
                    <th>Prix remportés</th>
                </tr>
            </thead>
            <tbody>
                @forelse($parClub as $nom => $groupe)
                    <tr>
                        <td><strong>{{ $nom }}</strong></td>
                        <td>{{ $groupe->count() }}</td>
                        <td>{{ $prix($groupe) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="legende">Aucun club pour cette sélection.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
