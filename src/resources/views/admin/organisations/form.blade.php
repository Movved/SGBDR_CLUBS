@extends('layouts.app')
@php
    $edition = $organisation->exists;
    $typeActuel = $edition ? $organisation->type_organisation : old('type_organisation', 'CLUB');
    $init = $edition ? mb_strtoupper(mb_substr($organisation->nom, 0, 2)) : '';
    $parrainActuel = $edition ? $organisation->parrain?->utilisateur : null;
    $aujourdHui = today()->toDateString();
    $aMandatEnCours = $edition && $organisation->mandats->contains(function ($m) use ($aujourdHui) {
        $debut = \Carbon\Carbon::parse($m->date_debut)->toDateString();
        $fin = \Carbon\Carbon::parse($m->date_fin)->toDateString();
        return $debut <= $aujourdHui && $fin >= $aujourdHui;
    });
@endphp
@section('title', $edition ? 'Modifier une organisation' : 'Nouvelle organisation')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('admin.organisations.index') }}">Retour à la liste</a>
@endsection

@section('content')

@if($edition)
    <div class="card" style="max-width:720px">
        <div class="flex-between">
            <div class="flex-row" style="gap:1.15rem">
                @if($organisation->logo)
                    <img src="{{ asset($organisation->logo) }}" alt="{{ $organisation->nom }}" class="trombi-photo" style="margin:0;width:68px;height:68px">
                @else
                    <div class="trombi-initiales" style="margin:0;width:68px;height:68px;font-size:22px">{{ $init }}</div>
                @endif
                <div>
                    <h1 style="margin-bottom:.25rem;font-size:24px">{{ $organisation->nom }}</h1>
                    <div class="flex-row" style="gap:.5rem">
                        <span class="badge {{ $organisation->type_organisation === 'ADE' ? 'statut-realisee' : '' }}">
                            {{ $organisation->type_organisation }}
                        </span>
                        <span class="badge {{ $organisation->actif ? 'statut-validee' : 'statut-refusee' }}">
                            {{ $organisation->actif ? 'Active' : 'Désactivée' }}
                        </span>
                        @if($organisation->actif)
                            <a href="{{ route('organisations.trombinoscope', $organisation->id_organisation) }}" style="font-size:14px">
                                Voir le trombinoscope
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="meta-grille">
            <div>
                <div class="meta-label">Parrain / Marraine</div>
                <div class="meta-valeur">
                    @if($organisation->type_organisation === 'ADE')
                        <span class="legende">Sans parrain (ADE)</span>
                    @elseif($parrainActuel)
                        {{ $parrainActuel->nom_complet }}
                        @if(! $parrainActuel->actif)
                            <span class="badge statut-refusee" style="font-size:12px">Désactivé</span>
                        @endif
                    @else
                        —
                    @endif
                </div>
            </div>
            <div>
                <div class="meta-label">Date de création</div>
                <div class="meta-valeur">{{ $organisation->date_creation?->format('d/m/Y') ?: '—' }}</div>
            </div>
            <div>
                <div class="meta-label">Mandats enregistrés</div>
                <div class="meta-valeur">{{ $organisation->mandats->count() }}</div>
            </div>
        </div>
    </div>
@endif

<div class="card" style="max-width:720px">
    <h2>{{ $edition ? 'Informations de l\'organisation' : 'Nouvelle organisation' }}</h2>

    @if($errors->any())
        <div class="alert alert-erreur">
            <ul style="margin:0;padding-left:1.25rem">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $edition ? route('admin.organisations.update', $organisation) : route('admin.organisations.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($edition) @method('PUT') @endif

        <label for="type_organisation">Type d'organisation</label>
        @if($edition)
            <input id="type_organisation" type="text" value="{{ $organisation->type_organisation }}" disabled>
            <p class="legende" style="font-size:13px;margin:.25rem 0 0">
                Le type d'une organisation existante ne peut pas être modifié.
            </p>
        @else
            <select name="type_organisation" id="type_organisation" required>
                <option value="CLUB" @selected($typeActuel === 'CLUB')>Club étudiant (CLUB)</option>
                @if(! $adeExiste)
                    <option value="ADE" @selected($typeActuel === 'ADE')>Association des étudiants (ADE)</option>
                @endif
            </select>
            @error('type_organisation') <div class="erreur">{{ $message }}</div> @enderror
            @if($adeExiste)
                <p class="legende" style="font-size:13px;margin:.25rem 0 0">
                    L'ADE existe déjà : seule la création d'un nouveau club est disponible (règle R1).
                </p>
            @endif
        @endif

        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:0 1rem">
            <div>
                <label for="nom">Nom</label>
                <input id="nom" type="text" name="nom" value="{{ old('nom', $organisation->nom) }}" required placeholder="Ex. Club Robotique">
                @error('nom') <div class="erreur">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="date_creation">Date de création</label>
                <input id="date_creation" type="date" name="date_creation"
                       value="{{ old('date_creation', $organisation->date_creation?->format('Y-m-d')) }}">
                @error('date_creation') <div class="erreur">{{ $message }}</div> @enderror
            </div>
        </div>

        <div id="bloc-parrain">
            <label for="id_parrain">Parrain / Marraine (un seul par club)</label>
            @if($parrainsDisponibles->isEmpty())
                <div class="alert alert-erreur" style="margin:.25rem 0 .5rem">
                    Aucun compte <strong>PARRAIN</strong> libre et actif n'est disponible.
                    <a href="{{ route('admin.utilisateurs.create') }}">Créer un compte parrain</a>
                </div>
            @endif
            <select name="id_parrain" id="id_parrain">
                <option value="">— Sélectionner un parrain / une marraine —</option>
                @foreach($parrainsDisponibles as $p)
                    @php
                        $estActuel = $edition && (int) $organisation->id_parrain === (int) $p->id_utilisateur;
                        $suffixe = '';
                        if ($estActuel) {
                            $suffixe .= ' (actuel)';
                        }
                        if (! $p->actif) {
                            $suffixe .= ' (compte désactivé)';
                        }
                    @endphp
                    <option value="{{ $p->id_utilisateur }}"
                            @selected((string) old('id_parrain', $organisation->id_parrain) === (string) $p->id_utilisateur)>
                        {{ $p->nom_complet }} — {{ $p->email }}{{ $suffixe }}
                    </option>
                @endforeach
            </select>
            @error('id_parrain') <div class="erreur">{{ $message }}</div> @enderror
            <p class="legende" style="font-size:13px;margin:.25rem 0 0">
                Seuls les comptes de rôle <strong>PARRAIN</strong> non rattachés à un autre club sont proposés (règle R1).
            </p>
        </div>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3"
                  placeholder="Présentation des activités et objectifs de l'organisation">{{ old('description', $organisation->description) }}</textarea>
        @error('description') <div class="erreur">{{ $message }}</div> @enderror

        <label for="logo">Logo (JPG, PNG ou WebP, max 2 Mo)</label>
        <input id="logo" type="file" name="logo" accept="image/jpeg,image/png,image/webp">
        @error('logo') <div class="erreur">{{ $message }}</div> @enderror

        @if($edition && $organisation->logo)
            <div class="flex-row" style="margin-top:.6rem">
                <img src="{{ asset($organisation->logo) }}" alt="Logo actuel" style="width:48px;height:48px;border-radius:8px;object-fit:cover;border:1px solid var(--bordure)">
                <label style="margin:0;font-weight:400;display:flex;align-items:center;gap:.4rem;font-size:14px">
                    <input type="checkbox" name="supprimer_logo" value="1"> Supprimer le logo actuel
                </label>
            </div>
        @endif

        <label style="font-weight:500;display:flex;align-items:center;gap:.5rem;margin-top:1.1rem">
            <input type="hidden" name="actif" value="0">
            <input type="checkbox" name="actif" value="1" @checked(old('actif', $organisation->actif))> Organisation active
        </label>

        @if(! $edition)
            <p class="legende" style="font-size:13px;margin:.75rem 0 0">
                Le premier mandat sera créé automatiquement à partir de la date de création (ou d'aujourd'hui) jusqu'au <strong>01/09</strong> de l'année suivante.
            </p>
        @endif

        <div class="flex-row" style="margin-top:1.5rem">
            <button type="submit">{{ $edition ? 'Enregistrer les modifications' : 'Créer l\'organisation' }}</button>
            <a class="btn btn-secondaire" href="{{ route('admin.organisations.index') }}">Annuler</a>
        </div>
    </form>
</div>

@if($edition)
    @php
        $dernierMandat = $organisation->mandats->first();
        $dateDebutRenouvellement = $dernierMandat
            ? $dernierMandat->date_fin->copy()->addDay()->format('Y-m-d')
            : today()->format('Y-m-d');
    @endphp
    <div class="card" style="max-width:720px">
        <div class="flex-between" style="margin-bottom:.75rem">
            <h2 style="margin:0">Mandats</h2>
            <span class="legende" style="font-size:13px">{{ $organisation->mandats->count() }} mandat(s)</span>
        </div>

        @if($organisation->mandats->isEmpty())
            <p class="legende" style="margin:0 0 1rem">Aucun mandat enregistré pour cette organisation.</p>
        @else
            <div class="table-wrap" style="margin-bottom:1.25rem">
                <table>
                    <thead>
                        <tr>
                            <th>Période</th>
                            <th>État</th>
                            <th>Affectations bureau</th>
                            <th style="text-align:right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($organisation->mandats as $m)
                            @php
                                $enCours = $m->date_debut->toDateString() <= $aujourdHui && $m->date_fin->toDateString() >= $aujourdHui;
                                $aVenir = $m->date_debut->toDateString() > $aujourdHui;
                            @endphp
                            <tr>
                                <td style="min-width:260px">
                                    <form method="POST"
                                          action="{{ route('admin.organisations.mandats.update', [$organisation, $m]) }}"
                                          style="margin:0;display:flex;flex-wrap:wrap;align-items:center;gap:.4rem">
                                        @csrf
                                        @method('PATCH')
                                        <input type="date" name="date_debut" value="{{ $m->date_debut->format('Y-m-d') }}"
                                               required aria-label="Date de début"
                                               style="width:auto;padding:.35rem .5rem;font-size:13px">
                                        <span class="legende" style="font-size:13px">–</span>
                                        <input type="date" name="date_fin" value="{{ $m->date_fin->format('Y-m-d') }}"
                                               required aria-label="Date de fin"
                                               style="width:auto;padding:.35rem .5rem;font-size:13px">
                                        <button type="submit" class="btn-secondaire" style="padding:.35rem .7rem;font-size:13px">
                                            Modifier
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    @if($enCours)
                                        <span class="badge statut-validee">En cours</span>
                                    @elseif($aVenir)
                                        <span class="badge statut-realisee">À venir</span>
                                    @else
                                        <span class="badge statut-brouillon">Terminé</span>
                                    @endif
                                </td>
                                <td>{{ $m->occupations_count }} affectation(s)</td>
                                <td style="text-align:right;white-space:nowrap">
                                    @if($enCours && $m->date_debut->toDateString() < $aujourdHui)
                                        <form method="POST"
                                              action="{{ route('admin.organisations.mandats.cloturer', [$organisation, $m]) }}"
                                              style="margin:0;display:inline-flex;align-items:center;gap:.4rem"
                                              data-confirm="Clôturer ce mandat au {{ today()->format('d/m/Y') }} ?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="date_fin" value="{{ $aujourdHui }}">
                                            <button type="submit" class="btn-secondaire" style="padding:.35rem .75rem;font-size:13px">
                                                Clôturer
                                            </button>
                                        </form>
                                    @else
                                        <span class="legende" style="font-size:13px">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <hr style="border:0;border-top:1px solid var(--bordure);margin:1.25rem 0">
        <h3 style="margin:0 0 .35rem;font-size:16px;color:var(--bleu-nuit)">Renouveler le mandat</h3>
        <p class="legende" style="font-size:13px;margin:0 0 .75rem">
            Si la date de fin est laissée vide, le mandat aura une durée exacte d'un an.
        </p>

        <form method="POST" action="{{ route('admin.organisations.mandats.store', $organisation) }}">
            @csrf
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:.75rem;align-items:end">
                <div>
                    <label for="mandat_date_debut" style="margin-top:0">Date de début</label>
                    <input id="mandat_date_debut" type="date" name="date_debut"
                           value="{{ old('date_debut', $dateDebutRenouvellement) }}" required>
                    @error('date_debut') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="mandat_date_fin" style="margin-top:0">Date de fin (optionnelle)</label>
                    <input id="mandat_date_fin" type="date" name="date_fin" value="{{ old('date_fin') }}">
                    @error('date_fin') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div style="padding-bottom:1px">
                    <button type="submit" class="btn-secondaire">Renouveler</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card" style="max-width:720px">
        <h2>Statut de l'organisation</h2>
        @if($organisation->actif)
            <p class="legende" style="margin-top:0">
                Une organisation désactivée est conservée avec son historique de mandats et d'activités.
                @if($aMandatEnCours)
                    <strong style="color:var(--danger)">Note : un mandat est actuellement en cours.</strong>
                @endif
                @if($organisation->type_organisation === 'CLUB')
                    Son parrain reste rattaché au club (règle R1).
                @endif
            </p>
            <form method="POST" action="{{ route('admin.organisations.desactiver', $organisation) }}"
                  data-confirm="Désactiver « {{ $organisation->nom }} » ?" style="margin:0">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-danger">Désactiver cette organisation</button>
            </form>
        @else
            <p class="legende" style="margin-top:0">
                Cette organisation est actuellement désactivée. Vous pouvez la réactiver à tout moment.
            </p>
            <form method="POST" action="{{ route('admin.organisations.reactiver', $organisation) }}" style="margin:0">
                @csrf
                @method('PATCH')
                <button type="submit">Réactiver cette organisation</button>
            </form>
        @endif
    </div>
@endif

<script>
    (function () {
        const selectType = document.getElementById('type_organisation');
        const blocParrain = document.getElementById('bloc-parrain');
        const selectParrain = document.getElementById('id_parrain');

        function maj() {
            const estClub = (selectType && selectType.tagName === 'SELECT')
                ? selectType.value === 'CLUB'
                : {{ $typeActuel === 'CLUB' ? 'true' : 'false' }};
            blocParrain.style.display = estClub ? '' : 'none';
            if (selectParrain) {
                selectParrain.required = estClub;
            }
        }

        if (selectType && selectType.tagName === 'SELECT') {
            selectType.addEventListener('change', maj);
        }
        maj();

        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (! window.confirm(form.dataset.confirm)) {
                    event.preventDefault();
                }
            });
        });
    })();
</script>
@endsection
