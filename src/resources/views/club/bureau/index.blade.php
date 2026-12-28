@extends('layouts.app')
@section('title', 'Mon club et bureau')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('organisations.trombinoscope', $organisation->id_organisation) }}">
        Voir le trombinoscope
    </a>
@endsection

@section('content')
<div class="card">
    <div class="flex-between">
        <div>
            <h1>{{ $organisation->nom }}</h1>
            <p class="legende" style="margin:0">
                Mandat du {{ \Carbon\Carbon::parse($mandat->date_debut)->format('d/m/Y') }}
                au {{ \Carbon\Carbon::parse($mandat->date_fin)->format('d/m/Y') }}
                @if($organisation->parrain?->utilisateur)
                    — Parrain : {{ $organisation->parrain->utilisateur->nom_complet }}
                @endif
            </p>
        </div>
        <a class="btn btn-secondaire" href="{{ route('organisations.trombinoscope', $organisation->id_organisation) }}">
            Trombinoscope imprimable
        </a>
    </div>
    @if($organisation->description)
        <p style="margin:1rem 0 0">{{ $organisation->description }}</p>
    @endif
</div>

<div class="card">
    <h2>Membres du bureau en cours ({{ $membres->count() }})</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Membre</th>
                    <th>Fonction</th>
                    <th>CNE / Filière</th>
                    <th>Email / Tél.</th>
                    <th>Depuis</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($membres as $m)
                    <tr>
                        <td><strong>{{ $m->prenom }} {{ $m->nom }}</strong></td>
                        <td><span class="badge statut-validee">{{ $m->fonction }}</span></td>
                        <td class="legende">{{ $m->cne }} — {{ $m->filiere }}</td>
                        <td class="legende">
                            {{ $m->email }}
                            @if($m->telephone) <br>{{ $m->telephone }} @endif
                        </td>
                        <td class="legende">{{ \Carbon\Carbon::parse($m->date_debut)->format('d/m/Y') }}</td>
                        <td>
                            @if($m->fonction !== 'Président')
                                <form method="POST" action="{{ route('club.bureau.destroy', $m->id_utilisateur) }}" style="margin:0"
                                      onsubmit="return confirm('Retirer {{ $m->prenom }} {{ $m->nom }} du bureau ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Retirer</button>
                                </form>
                            @else
                                <span class="legende">Président actuel</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="max-width:720px">
    <h2>Ajouter un membre au bureau</h2>
    @if($etudiantsDisponibles->isEmpty())
        <p class="legende" style="margin:0">Tous les comptes étudiants actifs font déjà partie du bureau.</p>
    @else
        <form method="POST" action="{{ route('club.bureau.store') }}">
            @csrf

            <div class="grille">
                <div>
                    <label for="id_etudiant">Étudiant</label>
                    <select id="id_etudiant" name="id_etudiant" required>
                        <option value="">Sélectionner un étudiant</option>
                        @foreach($etudiantsDisponibles as $etu)
                            <option value="{{ $etu->id_utilisateur }}" @selected((int) old('id_etudiant') === (int) $etu->id_utilisateur)>
                                {{ $etu->nom_complet }} ({{ $etu->etudiant->cne }} — {{ $etu->etudiant->filiere }})
                            </option>
                        @endforeach
                    </select>
                    @error('id_etudiant') <div class="erreur">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label for="id_fonction">Fonction</label>
                    <select id="id_fonction" name="id_fonction" required>
                        <option value="">Choisir une fonction</option>
                        @foreach($fonctions as $f)
                            <option value="{{ $f->id_fonction }}" @selected((int) old('id_fonction') === (int) $f->id_fonction)>
                                {{ $f->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_fonction') <div class="erreur">{{ $message }}</div> @enderror
                </div>
            </div>

            <label for="date_debut">Date de prise de fonction</label>
            <input id="date_debut" type="date" name="date_debut"
                   value="{{ old('date_debut', now()->toDateString()) }}"
                   min="{{ \Carbon\Carbon::parse($mandat->date_debut)->toDateString() }}"
                   max="{{ \Carbon\Carbon::parse($mandat->date_fin)->toDateString() }}">
            @error('date_debut') <div class="erreur">{{ $message }}</div> @enderror

            <p style="margin-top:1.25rem;margin-bottom:0">
                <button type="submit">Ajouter au bureau</button>
            </p>
        </form>
    @endif
</div>
@endsection
