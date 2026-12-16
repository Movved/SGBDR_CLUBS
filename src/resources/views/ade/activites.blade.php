@extends('layouts.app')
@section('title', 'Activités des clubs')

@section('content')
<div class="card">
    <h1 style="margin-bottom:.25rem;">Activités des clubs</h1>
    <p class="legende" style="margin:0;">Consultation de toutes les demandes d'activités et de leur état d'avancement (lecture seule).</p>
</div>

<div class="card">
    <form method="GET" action="{{ route('ade.activites') }}" style="display:flex; gap:.75rem; flex-wrap:wrap; align-items:flex-end; margin-bottom:1rem;">
        <div>
            <label for="club" style="margin-top:0;">Club</label>
            <select id="club" name="club">
                <option value="">Tous les clubs</option>
                @foreach($clubs as $club)
                    <option value="{{ $club->id_organisation }}" @selected((string) $clubId === (string) $club->id_organisation)>
                        {{ $club->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="statut" style="margin-top:0;">Statut</label>
            <select id="statut" name="statut">
                <option value="">Tous les statuts</option>
                @foreach(['SOUMISE', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE', 'VALIDEE', 'REFUSEE', 'REALISEE', 'ARCHIVEE'] as $s)
                    <option value="{{ $s }}" @selected($statut === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn">Filtrer</button>
        @if($statut || $clubId)
            <a href="{{ route('ade.activites') }}" class="legende" style="padding:.5rem .75rem; text-decoration:none;">Réinitialiser</a>
        @endif
    </form>

    @if($activites->isEmpty())
        <p class="legende" style="margin:0;">Aucune activité ne correspond aux critères sélectionnés.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Activité</th>
                        <th>Club</th>
                        <th>Date prévue</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activites as $act)
                        <tr>
                            <td><strong>{{ $act->titre }}</strong></td>
                            <td>{{ $act->mandat?->organisation?->nom ?? '—' }}</td>
                            <td class="legende">{{ \Carbon\Carbon::parse($act->date_debut)->format('d/m/Y H:i') }}</td>
                            <td><x-statut-badge :statut="$act->statut" /></td>
                            <td>
                                <a class="btn" href="{{ route('activites.show', $act->id_activite) }}">Consulter</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
