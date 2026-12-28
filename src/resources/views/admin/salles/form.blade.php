@extends('layouts.app')
@php
    $edition = $salle->exists;
    $nbConfirmees = $reservationsAVenir->where('statut', 'CONFIRMEE')->count();
    $nbEnAttente = $reservationsAVenir->where('statut', 'EN_ATTENTE')->count();
@endphp
@section('title', $edition ? 'Modifier une salle' : 'Nouvelle salle')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('admin.salles.index') }}">Retour à la liste</a>
@endsection

@section('content')

@if($edition)
    <div class="card" style="max-width:720px">
        <div class="flex-between">
            <div>
                <h1 style="margin-bottom:.25rem;font-size:24px">{{ $salle->nom }}</h1>
                <div class="flex-row" style="gap:.5rem">
                    <span class="badge">{{ $salle->type_salle }}</span>
                    <span class="badge {{ $salle->actif ? 'statut-validee' : 'statut-refusee' }}">
                        {{ $salle->actif ? 'Active' : 'Désactivée' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="meta-grille">
            <div>
                <div class="meta-label">Capacité</div>
                <div class="meta-valeur">{{ $salle->capacite }} places</div>
            </div>
            <div>
                <div class="meta-label">Localisation</div>
                <div class="meta-valeur">{{ $salle->localisation ?: '—' }}</div>
            </div>
            <div>
                <div class="meta-label">Réservations à venir</div>
                <div class="meta-valeur">
                    {{ $reservationsAVenir->count() }}
                    @if($nbConfirmees > 0)
                        <span class="legende" style="font-size:13px">(dont {{ $nbConfirmees }} confirmée(s))</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif

<div class="card" style="max-width:720px">
    <h2>{{ $edition ? 'Informations de la salle' : 'Nouvelle salle' }}</h2>

    @if($errors->any())
        <div class="alert alert-erreur">
            <ul style="margin:0;padding-left:1.25rem">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $edition ? route('admin.salles.update', $salle) : route('admin.salles.store') }}">
        @csrf
        @if($edition) @method('PUT') @endif

        <label for="nom">Nom de la salle</label>
        <input id="nom" type="text" name="nom" value="{{ old('nom', $salle->nom) }}" required placeholder="Ex. Amphi A">
        @error('nom') <div class="erreur">{{ $message }}</div> @enderror

        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:0 1rem">
            <div>
                <label for="type_salle">Type de salle</label>
                <input id="type_salle" type="text" name="type_salle" list="types-salles"
                       value="{{ old('type_salle', $salle->type_salle) }}" required placeholder="Ex. Amphithéâtre">
                <datalist id="types-salles">
                    @foreach($typesSalles as $type)
                        <option value="{{ $type }}"></option>
                    @endforeach
                </datalist>
                @error('type_salle') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="capacite">Capacité (places)</label>
                <input id="capacite" type="number" name="capacite" min="1" max="10000"
                       value="{{ old('capacite', $salle->capacite) }}" required placeholder="Ex. 150">
                @error('capacite') <div class="erreur">{{ $message }}</div> @enderror
            </div>
        </div>

        <label for="localisation">Localisation</label>
        <input id="localisation" type="text" name="localisation" value="{{ old('localisation', $salle->localisation) }}"
               placeholder="Ex. Bâtiment principal, 1er étage">
        @error('localisation') <div class="erreur">{{ $message }}</div> @enderror

        <label for="equipements">Équipements</label>
        <textarea id="equipements" name="equipements" rows="3"
                  placeholder="Ex. Vidéoprojecteur, sonorisation, tableau blanc">{{ old('equipements', $salle->equipements) }}</textarea>
        <p class="legende" style="font-size:13px;margin:.25rem 0 0">
            Séparez les équipements par des virgules pour faciliter la lecture et la recherche.
        </p>
        @error('equipements') <div class="erreur">{{ $message }}</div> @enderror

        <label style="font-weight:500;display:flex;align-items:center;gap:.5rem;margin-top:1.1rem">
            <input type="hidden" name="actif" value="0">
            <input type="checkbox" name="actif" value="1" @checked(old('actif', $salle->actif))> Salle active (disponible aux réservations)
        </label>

        <div class="flex-row" style="margin-top:1.5rem">
            <button type="submit">{{ $edition ? 'Enregistrer les modifications' : 'Ajouter la salle' }}</button>
            <a class="btn btn-secondaire" href="{{ route('admin.salles.index') }}">Annuler</a>
        </div>
    </form>
</div>

@if($edition)
    <div class="card" style="max-width:720px">
        <h2>Réservations à venir</h2>
        @if($reservationsAVenir->isEmpty())
            <p class="legende" style="margin:0">Aucune réservation confirmée ou en attente à venir pour cette salle.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Créneau</th>
                            <th>Activité</th>
                            <th>Participants</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservationsAVenir as $res)
                            <tr>
                                <td style="white-space:nowrap">
                                    {{ \Carbon\Carbon::parse($res->date_utilisation)->format('d/m/Y') }}
                                </td>
                                <td style="white-space:nowrap">
                                    {{ substr((string) $res->heure_debut, 0, 5) }} – {{ substr((string) $res->heure_fin, 0, 5) }}
                                </td>
                                <td>
                                    @if($res->activite)
                                        <a href="{{ route('activites.show', $res->id_activite) }}" style="font-weight:500">
                                            {{ $res->activite->titre }}
                                        </a>
                                        @if($res->activite->mandat?->organisation)
                                            <div class="legende" style="font-size:13px">{{ $res->activite->mandat->organisation->nom }}</div>
                                        @endif
                                    @else
                                        <span class="legende">—</span>
                                    @endif
                                </td>
                                <td style="white-space:nowrap">
                                    {{ $res->activite?->nb_participants_prevus ?? '—' }}
                                </td>
                                <td>
                                    <span class="badge {{ $res->statut === 'CONFIRMEE' ? 'statut-validee' : 'statut-attente' }}">
                                        {{ $res->statut === 'CONFIRMEE' ? 'Confirmée' : 'En attente' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card" style="max-width:720px">
        <h2>Statut de la salle</h2>
        @if($salle->actif)
            <p class="legende" style="margin-top:0">
                Une salle désactivée est conservée avec son historique de réservations.
                @if($nbConfirmees > 0 || $nbEnAttente > 0)
                    <strong style="color:var(--danger)">
                        Attention : {{ $reservationsAVenir->count() }} réservation(s) à venir
                        ({{ $nbConfirmees }} confirmée(s), {{ $nbEnAttente }} en attente).
                    </strong>
                @endif
            </p>
            <form method="POST" action="{{ route('admin.salles.desactiver', $salle) }}"
                  data-confirm="Désactiver la salle « {{ $salle->nom }} » ?" style="margin:0">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-danger">Désactiver cette salle</button>
            </form>
        @else
            <p class="legende" style="margin-top:0">
                Cette salle est actuellement désactivée. Vous pouvez la réactiver pour la rendre de nouveau disponible.
            </p>
            <form method="POST" action="{{ route('admin.salles.reactiver', $salle) }}" style="margin:0">
                @csrf
                @method('PATCH')
                <button type="submit">Réactiver cette salle</button>
            </form>
        @endif
    </div>
@endif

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
