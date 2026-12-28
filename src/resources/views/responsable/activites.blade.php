@extends('layouts.app')
@section('title', 'Gestion des activités')

@section('content')
@php
    require resource_path('views/responsable/lecture.php');
@endphp

<div class="card">
    <h1>Gestion des activités</h1>
    <p class="legende" style="margin:0">Suivez les demandes à partir de l'accord du parrain.</p>
</div>

@include('responsable.filtre')

<div class="card">
    <h2>Activités ({{ $activites->count() }})</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Activité</th>
                    <th>Dépôt</th>
                    <th>Statut</th>
                    <th>Étape</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activites as $a)
                    <tr>
                        <td>
                            <strong>{{ $titre($a) }}</strong>
                            <div class="legende">{{ $club($a) }}</div>
                        </td>
                        <td class="legende">{{ $dateFr($a->date_depot) }}</td>
                        <td><x-statut-badge :statut="$statut($a)" /></td>
                        <td>{{ $etapes[$statut($a)] ?? $statut($a) }}</td>
                        <td>
                            <a class="{{ $statut($a) === 'VALIDEE_PARRAIN' ? 'btn' : 'btn btn-secondaire' }}"
                               href="{{ route('responsable.demandes.show', $a->getKey()) }}">
                                {{ $statut($a) === 'VALIDEE_PARRAIN' ? 'Examiner' : 'Consulter' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="legende">Aucune activité pour cette sélection.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
