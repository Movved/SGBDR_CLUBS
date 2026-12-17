<form action="{{ url()->current() }}" method="get" class="panel flex flex-wrap items-end gap-3">
    <label class="min-w-0 flex-auto">Activité
        <input class="mt-1 block w-full" type="search" name="q" value="{{ $recherche }}" placeholder="Rechercher un titre">
    </label>
    <label class="min-w-0">Club
        <select class="mt-1 block" name="club">
            <option value="">Tous les clubs</option>
            @foreach($clubs as $nom)
                <option value="{{ $nom }}" @selected($nom===$choixClub)>{{ $nom }}</option>
            @endforeach
        </select>
    </label>
    <label class="min-w-0">Étape actuelle
        <select name="statut" class="mt-1 block">
            <option value="">Toutes les étapes</option>
            @foreach($etapes as $code=>$libelle)
                <option value="{{ $code }}" @selected($choixStatut===$code)>{{ $libelle }}</option>
            @endforeach
        </select>
    </label>
    <button class="action" type="submit">Filtrer</button>
    <a class="link py-3" href="{{ url()->current() }}">Réinitialiser</a>
</form>
