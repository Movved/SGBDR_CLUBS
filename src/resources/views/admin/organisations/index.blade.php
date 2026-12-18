@extends('layouts.app')
@section('title', 'Organisations')

@section('topbar_actions')
    <a class="btn" href="{{ route('admin.organisations.create') }}">Nouvelle organisation</a>
@endsection

@section('content')
@php
    $aDesFiltres = request()->filled('q')
        || request()->filled('type_organisation')
        || request()->filled('actif');
@endphp

<div class="grille">
    <div class="card">
        <div class="chiffre">{{ $stats['total'] }}</div>
        <div class="legende">Organisations enregistrées</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['clubs_actifs'] }}</div>
        <div class="legende">Clubs actifs</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['clubs_inactifs'] }}</div>
        <div class="legende">Clubs désactivés</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['parrains_disponibles'] }}</div>
        <div class="legende">Parrain(s) disponible(s)</div>
    </div>
</div>

<div class="card">
    <div class="flex-between" style="margin-bottom:1.25rem">
        <div>
            <h1>Gestion des clubs et de l'ADE</h1>
            <p class="legende" style="margin:0">
                {{ $organisations->total() }} organisation(s) {{ $aDesFiltres ? 'correspondant aux filtres' : 'au total' }}.
                @if($stats['ade_existe'])
                    (ADE déjà configurée)
                @endif
            </p>
        </div>
        <a class="btn" href="{{ route('admin.organisations.create') }}">Nouvelle organisation</a>
    </div>

    <form method="GET" action="{{ route('admin.organisations.index') }}"
          style="display:grid;grid-template-columns:repeat(auto-fit, minmax(190px, 1fr));gap:.75rem;align-items:end">
        <div>
            <label for="q" style="margin-top:0">Recherche</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Nom, description ou parrain">
        </div>

        <div>
            <label for="type_organisation" style="margin-top:0">Type</label>
            <select id="type_organisation" name="type_organisation">
                <option value="">Tous les types</option>
                <option value="CLUB" @selected(request('type_organisation') === 'CLUB')>Club</option>
                <option value="ADE" @selected(request('type_organisation') === 'ADE')>ADE</option>
            </select>
        </div>

        <div>
            <label for="actif" style="margin-top:0">Statut</label>
            <select id="actif" name="actif">
                <option value="">Tous les statuts</option>
                <option value="1" @selected(request('actif') === '1')>Actives</option>
                <option value="0" @selected(request('actif') === '0')>Désactivées</option>
            </select>
        </div>

        <div class="flex-row" style="padding-bottom:1px">
            <button type="submit">Filtrer</button>
            @if($aDesFiltres)
                <a class="btn btn-secondaire" href="{{ route('admin.organisations.index') }}">Réinitialiser</a>
            @endif
        </div>
    </form>
</div>

<div class="card">
    @if($organisations->isEmpty())
        <p class="legende" style="margin:0">Aucune organisation ne correspond à vos critères.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Organisation</th>
                        <th>Type</th>
                        <th>Parrain / Marraine</th>
                        <th>Mandats</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($organisations as $org)
                        @php
                            $parrainUser = $org->parrain?->utilisateur;
                            $init = mb_strtoupper(mb_substr($org->nom, 0, 2));
                            $messageConfirm = $org->mandats_en_cours_count > 0
                                ? 'Désactiver « '.$org->nom.' » ? Un mandat est actuellement en cours.'
                                : 'Désactiver « '.$org->nom.' » ?';
                        @endphp
                        <tr>
                            <td>
                                <div class="flex-row" style="gap:.75rem;flex-wrap:nowrap">
                                    @if($org->logo)
                                        <img src="{{ asset($org->logo) }}" alt="{{ $org->nom }}" class="user-avatar-img">
                                    @else
                                        <span class="user-avatar" style="background:var(--bleu-nuit)">{{ $init }}</span>
                                    @endif
                                    <div style="min-width:0">
                                        <div style="font-weight:600;color:var(--bleu-nuit)">{{ $org->nom }}</div>
                                        <div class="legende" style="font-size:13px">
                                            @if($org->date_creation)
                                                Créée le {{ $org->date_creation->format('d/m/Y') }}
                                            @else
                                                Date de création non renseignée
                                            @endif
                                            @if($org->actif)
                                                · <a href="{{ route('organisations.trombinoscope', $org->id_organisation) }}">Trombinoscope</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $org->type_organisation === 'ADE' ? 'statut-realisee' : '' }}">
                                    {{ $org->type_organisation }}
                                </span>
                            </td>
                            <td style="font-size:14px">
                                @if($org->type_organisation === 'ADE')
                                    <span class="legende">Sans parrain</span>
                                @elseif($parrainUser)
                                    <div style="font-weight:500">
                                        {{ $parrainUser->nom_complet }}
                                        @if(! $parrainUser->actif)
                                            <span class="badge statut-refusee" style="font-size:12px">Compte désactivé</span>
                                        @endif
                                    </div>
                                    <div class="legende" style="font-size:13px">{{ $parrainUser->email }}</div>
                                @else
                                    <span class="legende">Non attribué</span>
                                @endif
                            </td>
                            <td style="font-size:14px;white-space:nowrap">
                                @if($org->mandats_en_cours_count > 0)
                                    <span class="badge statut-validee">Mandat en cours</span>
                                    <div class="legende" style="font-size:12px;margin-top:.15rem">
                                        {{ $org->mandats_count }} mandat(s) au total
                                    </div>
                                @elseif($org->mandats_count > 0)
                                    <span>{{ $org->mandats_count }} mandat(s)</span>
                                @else
                                    <span class="legende" style="font-size:13px">Aucun</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $org->actif ? 'statut-validee' : 'statut-refusee' }}">
                                    {{ $org->actif ? 'Active' : 'Désactivée' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex-row" style="justify-content:flex-end;gap:.5rem;flex-wrap:nowrap">
                                    <a class="btn btn-secondaire" style="padding:.4rem .8rem;font-size:14px"
                                       href="{{ route('admin.organisations.edit', $org) }}">Modifier</a>

                                    @if($org->actif)
                                        <form method="POST" action="{{ route('admin.organisations.desactiver', $org) }}"
                                              style="margin:0"
                                              data-confirm="{{ $messageConfirm }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-danger" style="padding:.4rem .8rem;font-size:14px">
                                                Désactiver
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.organisations.reactiver', $org) }}" style="margin:0">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn" style="padding:.4rem .8rem;font-size:14px">
                                                Réactiver
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:1rem">
            {{ $organisations->links() }}
        </div>
    @endif
</div>

<script>
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (! window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
</script>
@endsection
