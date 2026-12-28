<form action="{{ url()->current() }}" method="get" class="card no-print">
    <div class="flex-row" style="align-items:flex-end">
        <div style="flex:1;min-width:200px">
            <label for="filtre-q" style="margin-top:0">Activité</label>
            <input id="filtre-q" type="text" name="q" value="{{ $recherche }}" placeholder="Rechercher un titre">
        </div>
        <div style="min-width:200px">
            <label for="filtre-club" style="margin-top:0">Club</label>
            <select id="filtre-club" name="club">
                <option value="">Tous les clubs</option>
                @foreach($clubs as $nom)
                    <option value="{{ $nom }}" @selected($nom === $choixClub)>{{ $nom }}</option>
                @endforeach
            </select>
        </div>
        <div style="min-width:220px">
            <label for="filtre-statut" style="margin-top:0">Étape actuelle</label>
            <select id="filtre-statut" name="statut">
                <option value="">Toutes les étapes</option>
                @foreach($etapes as $code => $libelle)
                    <option value="{{ $code }}" @selected($choixStatut === $code)>{{ $libelle }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit">Filtrer</button>
        <a class="btn btn-secondaire" href="{{ url()->current() }}">Réinitialiser</a>
    </div>
</form>
