@extends('layouts.app')
@php
    $edition = $user->exists;
    $libelleRole = $edition ? $user->role->libelle : null;
@endphp
@section('title', $edition ? 'Modifier un utilisateur' : 'Nouvel utilisateur')
@section('content')
<div class="card">
    <h1>{{ $edition ? 'Modifier '.$user->nom_complet : 'Nouvel utilisateur' }}</h1>

    @if($errors->any())
        <div class="erreur"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ $edition ? route('admin.utilisateurs.update', $user) : route('admin.utilisateurs.store') }}">
        @csrf
        @if($edition) @method('PUT') @endif

        <label>Profil</label>
        @if($edition)
            <input type="text" value="{{ $libelleRole }}" disabled>
        @else
            <select name="id_role" id="id_role" required>
                @foreach($roles as $r)
                    <option value="{{ $r->id_role }}" data-etudiant="{{ $r->libelle === 'ETUDIANT' ? 1 : 0 }}"
                        @selected(old('id_role') == $r->id_role)>{{ $r->libelle }}</option>
                @endforeach
            </select>
        @endif

        <label>Nom</label><input type="text" name="nom" value="{{ old('nom', $user->nom) }}" required>
        <label>Prénom</label><input type="text" name="prenom" value="{{ old('prenom', $user->prenom) }}" required>
        <label>Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        <label>Téléphone</label><input type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}">
        <label>Mot de passe {{ $edition ? '(laisser vide pour ne pas changer)' : '' }}</label>
        <input type="password" name="password" {{ $edition ? '' : 'required' }}>

        <div id="bloc-etudiant">
            <label>CNE</label><input type="text" name="cne" value="{{ old('cne', $user->etudiant?->cne) }}">
            <label>Filière</label><input type="text" name="filiere" value="{{ old('filiere', $user->etudiant?->filiere) }}">
        </div>
        <div id="bloc-personnel">
            <label>Département</label><input type="text" name="departement" value="{{ old('departement', $user->personnel?->departement) }}">
        </div>

        <label style="font-weight:400">
            <input type="hidden" name="actif" value="0">
            <input type="checkbox" name="actif" value="1" @checked(old('actif', $user->actif))> Compte actif
        </label>

        <p><button type="submit">Enregistrer</button> <a href="{{ route('admin.utilisateurs.index') }}">Annuler</a></p>
    </form>
</div>

<script>
    // Affiche les champs CNE/Filière pour un étudiant, Département pour le personnel.
    (function () {
        const select = document.getElementById('id_role');
        const etu = document.getElementById('bloc-etudiant');
        const per = document.getElementById('bloc-personnel');
        function maj() {
            const estEtudiant = select
                ? select.selectedOptions[0].dataset.etudiant === '1'
                : {{ $libelleRole === 'ETUDIANT' ? 'true' : 'false' }};
            etu.style.display = estEtudiant ? '' : 'none';
            per.style.display = estEtudiant ? 'none' : '';
        }
        if (select) select.addEventListener('change', maj);
        maj();
    })();
</script>
@endsection
