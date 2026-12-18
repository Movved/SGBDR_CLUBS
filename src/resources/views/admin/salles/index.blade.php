@extends('layouts.app')
@section('title', 'Salles')

@section('topbar_actions')
    <a class="btn" href="{{ route('admin.salles.create') }}">Nouvelle salle</a>
@endsection

@section('content')
@php
    $aDesFiltres = request()->filled('q')
        || request()->filled('type_salle')
        || request()->filled('capacite_min')
        || request()->filled('actif')
        || request()->filled('tri');
@endphp

<div class="grille">
    <div class="card">
        <div class="chiffre">{{ $stats['total'] }}</div>
        <div class="legende">Salles enregistrées</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['actives'] }}</div>
        <div class="legende">Salles actives</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['inactives'] }}</div>
        <div class="legende">Salles désactivées</div>
    </div>
    <div class="card">
        <div class="chiffre">{{ $stats['capacite_totale'] }}</div>
        <div class="legende">Places disponibles (actives)</div>
    </div>
</div>

<div class="card">
    <div class="flex-between" style="margin-bottom:1.25rem">
        <div>
            <h1>Gestion des salles</h1>
            <p class="legende" style="margin:0">
                {{ $salles->total() }} salle(s) {{ $aDesFiltres ? 'correspondant aux filtres' : 'au total' }}.
            </p>
        </div>
        <a class="btn" href="{{ route('admin.salles.create') }}">Nouvelle salle</a>
    </div>

    <form method="GET" action="{{ route('admin.salles.index') }}"
          style="display:grid;grid-template-columns:repeat(auto-fit, minmax(170px, 1fr));gap:.75rem;align-items:end">
        <div>
            <label for="q" style="margin-top:0">Recherche</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Nom, lieu, équipement">
        </div>

        <div>
            <label for="type_salle" style="margin-top:0">Type</label>
            <select id="type_salle" name="type_salle">
                <option value="">Tous les types</option>
                @foreach($typesFiltres as $type)
                    <option value="{{ $type }}" @selected(request('type_salle') === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="capacite_min" style="margin-top:0">Capacité min.</label>
            <input id="capacite_min" type="number" name="capacite_min" min="0" value="{{ request('capacite_min') }}" placeholder="Ex. 50">
        </div>

        <div>
            <label for="actif" style="margin-top:0">Statut</label>
            <select id="actif" name="actif">
                <option value="">Tous les statuts</option>
                <option value="1" @selected(request('actif') === '1')>Actives</option>
                <option value="0" @selected(request('actif') === '0')>Désactivées</option>
            </select>
        </div>

        <div>
            <label for="tri" style="margin-top:0">Tri</label>
            <select id="tri" name="tri">
                <option value="" @selected(! request('tri'))>Nom (A → Z)</option>
                <option value="capacite_asc" @selected(request('tri') === 'capacite_asc')>Capacité croissante</option>
                <option value="capacite_desc" @selected(request('tri') === 'capacite_desc')>Capacité décroissante</option>
                <option value="type_salle" @selected(request('tri') === 'type_salle')>Type de salle</option>
            </select>
        </div>

        <div class="flex-row" style="padding-bottom:1px">
            <button type="submit">Filtrer</button>
            @if($aDesFiltres)
                <a class="btn btn-secondaire" href="{{ route('admin.salles.index') }}">Réinitialiser</a>
            @endif
        </div>
    </form>
</div>

<div class="card">
    @if($salles->isEmpty())
        <p class="legende" style="margin:0">Aucune salle ne correspond à vos critères.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Salle</th>
                        <th>Type</th>
                        <th>Capacité</th>
                        <th>Équipements</th>
                        <th>Réservations</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($salles as $s)
                        @php
                            $messageConfirm = $s->reservations_a_venir_count > 0
                                ? 'Désactiver la salle « '.$s->nom.' » ? Elle possède '.$s->reservations_a_venir_count.' réservation(s) à venir.'
                                : 'Désactiver la salle « '.$s->nom.' » ?';
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight:600;color:var(--bleu-nuit)">{{ $s->nom }}</div>
                                <div class="legende" style="font-size:13px">{{ $s->localisation ?: 'Localisation non renseignée' }}</div>
                            </td>
                            <td>
                                <span class="badge">{{ $s->type_salle }}</span>
                            </td>
                            <td style="white-space:nowrap">
                                <strong>{{ $s->capacite }}</strong> <span class="legende" style="font-size:13px">places</span>
                            </td>
                            <td style="font-size:14px;max-width:260px" title="{{ $s->equipements }}">
                                @if($s->equipements)
                                    {{ \Illuminate\Support\Str::limit($s->equipements, 60) }}
                                @else
                                    <span class="legende">—</span>
                                @endif
                            </td>
                            <td style="font-size:14px;white-space:nowrap">
                                @if($s->reservations_a_venir_count > 0)
                                    <span class="badge {{ $s->reservations_confirmees_a_venir_count > 0 ? 'statut-realisee' : 'statut-attente' }}">
                                        {{ $s->reservations_a_venir_count }} à venir
                                    </span>
                                    @if($s->reservations_confirmees_a_venir_count > 0)
                                        <div class="legende" style="font-size:12px;margin-top:.15rem">
                                            dont {{ $s->reservations_confirmees_a_venir_count }} confirmée(s)
                                        </div>
                                    @endif
                                @else
                                    <span class="legende" style="font-size:13px">Aucune à venir</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $s->actif ? 'statut-validee' : 'statut-refusee' }}">
                                    {{ $s->actif ? 'Active' : 'Désactivée' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex-row" style="justify-content:flex-end;gap:.5rem;flex-wrap:nowrap">
                                    <a class="btn btn-secondaire" style="padding:.4rem .8rem;font-size:14px"
                                       href="{{ route('admin.salles.edit', $s) }}">Modifier</a>

                                    @if($s->actif)
                                        <form method="POST" action="{{ route('admin.salles.desactiver', $s) }}"
                                              style="margin:0"
                                              data-confirm="{{ $messageConfirm }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-danger" style="padding:.4rem .8rem;font-size:14px">
                                                Désactiver
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.salles.reactiver', $s) }}" style="margin:0">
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
            {{ $salles->links() }}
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
