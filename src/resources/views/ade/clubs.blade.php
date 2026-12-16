@extends('layouts.app')
@section('title', 'Clubs et organisations')

@section('content')
<div class="card">
    <h1 style="margin-bottom:.25rem;">Clubs et organisations</h1>
    <p class="legende" style="margin:0;">Annuaire des clubs et de l'ADE, parrains et accès aux trombinoscopes (lecture seule).</p>
</div>

<div class="card">
    @if($organisations->isEmpty())
        <p class="legende" style="margin:0;">Aucune organisation enregistrée.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Parrain</th>
                        <th>Statut</th>
                        <th>Trombinoscope</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($organisations as $org)
                        <tr>
                            <td><strong>{{ $org->nom }}</strong></td>
                            <td class="legende">{{ $org->type_organisation }}</td>
                            <td>{{ $org->parrain?->utilisateur?->nom_complet ?? '—' }}</td>
                            <td class="legende">{{ $org->actif ? 'Actif' : 'Inactif' }}</td>
                            <td>
                                <a class="btn" href="{{ route('organisations.trombinoscope', $org->id_organisation) }}">Voir le trombinoscope</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
