@extends('layouts.app')
@section('title', 'Historique global')

@section('content')
<div class="card">
    <div class="flex-between">
        <div>
            <h1>Historique global</h1>
            <p class="legende" style="margin:0">
                Journal automatique (règle R12 — trigger PostgreSQL) de tous les changements de statut ({{ $total }} entrées).
            </p>
        </div>
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.historique') }}" class="flex-row" style="align-items:flex-end;margin-bottom:1.25rem">
        <div style="flex:1;min-width:200px">
            <label for="q" style="margin-top:0">Recherche (activité ou utilisateur)</label>
            <input id="q" type="text" name="q" value="{{ $q }}" placeholder="Titre d'activité, nom ou email...">
        </div>
        <div style="min-width:190px">
            <label for="action" style="margin-top:0">Action</label>
            <select id="action" name="action">
                <option value="">Toutes les actions</option>
                @foreach($actions as $act)
                    <option value="{{ $act }}" @selected($action === $act)>{{ $act }}</option>
                @endforeach
            </select>
        </div>
        <div style="min-width:200px">
            <label for="statut" style="margin-top:0">Nouveau statut</label>
            <select id="statut" name="statut">
                <option value="">Tous les statuts</option>
                @foreach(['BROUILLON', 'SOUMISE', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE', 'VALIDEE', 'REFUSEE', 'REALISEE', 'ARCHIVEE'] as $s)
                    <option value="{{ $s }}" @selected($statut === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit">Filtrer</button>
        @if($q !== '' || $action || $statut)
            <a class="btn btn-secondaire" href="{{ route('admin.historique') }}">Réinitialiser</a>
        @endif
    </form>

    @if($historiques->isEmpty())
        <p class="legende" style="margin:0">Aucune entrée d'historique pour ces critères.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Activité</th>
                        <th>Action</th>
                        <th>Ancien statut</th>
                        <th>Nouveau statut</th>
                        <th>Utilisateur</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($historiques as $h)
                        <tr>
                            <td class="legende">{{ \Carbon\Carbon::parse($h->date_action)->format('d/m/Y H:i:s') }}</td>
                            <td>
                                @if($h->activite)
                                    <a href="{{ route('activites.show', $h->activite->id_activite) }}">
                                        <strong>{{ $h->activite->titre }}</strong>
                                    </a>
                                    <div class="legende">{{ $h->activite->mandat?->organisation?->nom ?? '—' }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td><span class="badge">{{ $h->action }}</span></td>
                            <td>
                                @if($h->ancien_statut)
                                    <x-statut-badge :statut="$h->ancien_statut" />
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($h->nouveau_statut)
                                    <x-statut-badge :statut="$h->nouveau_statut" />
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($h->utilisateur)
                                    <strong>{{ $h->utilisateur->nom_complet }}</strong>
                                    <div class="legende">{{ str_replace('_', ' ', $h->utilisateur->role?->libelle ?? '') }}</div>
                                @else
                                    <span class="legende">Système / Seeder</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:1rem">
            {{ $historiques->links() }}
        </div>
    @endif
</div>
@endsection
