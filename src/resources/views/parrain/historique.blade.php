@extends('layouts.app')
@section('title', 'Historique des décisions')

@section('content')
<div style="margin-bottom: 1rem;">
    <a href="{{ route('parrain.index') }}" class="legende" style="text-decoration:none;">← Retour aux demandes à examiner</a>
</div>

<div class="card">
    <h1 style="margin-bottom:.25rem;">Historique des décisions</h1>
    <p class="legende" style="margin:0;">Toutes vos décisions précédentes en tant que parrain.</p>
</div>

<div class="card">
    @if($decisions->isEmpty())
        <p class="legende" style="margin:0;">Aucune décision enregistrée pour le moment.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Activité</th>
                        <th>Club</th>
                        <th>Décision</th>
                        <th>Motif</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($decisions as $decision)
                        <tr>
                            <td class="legende">{{ \Carbon\Carbon::parse($decision->date_decision)->format('d/m/Y H:i') }}</td>
                            <td><strong>{{ $decision->activite?->titre ?? '—' }}</strong></td>
                            <td>{{ $decision->activite?->mandat?->organisation?->nom ?? '—' }}</td>
                            <td><x-statut-badge :statut="$decision->resultat" /></td>
                            <td>{{ $decision->motif ?? '—' }}</td>
                            <td>
                                @if($decision->activite)
                                    <a class="btn" href="{{ route('parrain.demandes.show', $decision->activite->id_activite) }}">Voir</a>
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
