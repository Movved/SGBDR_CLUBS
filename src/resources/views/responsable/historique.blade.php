@extends('layouts.app')
@section('title', 'Historique Vie estudiantine')

@section('content')
@php
    require resource_path('views/responsable/lecture.php');
    $lignes = collect();
    foreach ($activites as $a) {
        foreach (($decisions?->get($a->getKey()) ?? []) as $d) {
            $lignes->push([
                'activite' => $a,
                'decision' => $d,
                'date' => $champ($d, ['date_decision', 'created_at', 'date']),
            ]);
        }
    }
@endphp

<div class="card">
    <h1>Historique</h1>
    <p class="legende" style="margin:0">Décisions concernant les activités visibles sur le tableau de bord.</p>
</div>

@include('responsable.filtre')

<div class="card">
    <h2>Décisions</h2>
    @if(is_null($decisions))
        <p class="legende" style="margin:0">Liaison avec les décisions indisponible.</p>
    @elseif($lignes->isEmpty())
        <p class="legende" style="margin:0">Aucune décision pour cette sélection.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Activité</th>
                        <th>Étape / Résultat</th>
                        <th>Motif</th>
                        <th>Statut actuel</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lignes->sortByDesc('date') as $ligne)
                        @php
                            $a = $ligne['activite'];
                            $d = $ligne['decision'];
                            $res = $champ($d, ['resultat', 'decision', 'statut'], '—');
                        @endphp
                        <tr>
                            <td class="legende">{{ $dateFr($ligne['date'], 'd/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('responsable.demandes.show', $a->getKey()) }}"><strong>{{ $titre($a) }}</strong></a>
                                <div class="legende">{{ $club($a) }}</div>
                            </td>
                            <td>
                                {{ $champ($d, ['etape', 'niveau'], '—') }} —
                                <span class="badge {{ $res === 'VALIDEE' ? 'statut-validee' : 'statut-refusee' }}">
                                    {{ $res === 'VALIDEE' ? 'Validée' : ($res === 'REFUSEE' ? 'Refusée' : $res) }}
                                </span>
                            </td>
                            <td>{{ $champ($d, ['motif', 'commentaire'], '—') }}</td>
                            <td><x-statut-badge :statut="$statut($a)" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
