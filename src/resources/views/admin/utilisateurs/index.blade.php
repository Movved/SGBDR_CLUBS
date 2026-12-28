@extends('layouts.app')
@section('title', 'Utilisateurs')

@section('topbar_actions')
    <a class="btn" href="{{ route('admin.utilisateurs.create') }}">Nouvel utilisateur</a>
@endsection

@section('content')
@php
    $aDesFiltres = request()->filled('q') || request()->filled('id_role') || request()->filled('actif');
@endphp

<div class="card">
    <div class="flex-between" style="margin-bottom:1.25rem">
        <div>
            <h1>Gestion des comptes</h1>
            <p class="legende" style="margin:0">
                {{ $users->total() }} compte(s) {{ $aDesFiltres ? 'correspondant aux filtres' : 'au total' }}.
            </p>
        </div>
        <a class="btn" href="{{ route('admin.utilisateurs.create') }}">Nouvel utilisateur</a>
    </div>

    <form method="GET" action="{{ route('admin.utilisateurs.index') }}"
          style="display:grid;grid-template-columns:repeat(auto-fit, minmax(190px, 1fr));gap:.75rem;align-items:end">
        <div>
            <label for="q" style="margin-top:0">Recherche</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Nom, prénom ou email">
        </div>

        <div>
            <label for="id_role" style="margin-top:0">Rôle</label>
            <select id="id_role" name="id_role">
                <option value="">Tous les rôles</option>
                @foreach($roles as $r)
                    <option value="{{ $r->id_role }}" @selected((string) request('id_role') === (string) $r->id_role)>
                        {{ str_replace('_', ' ', $r->libelle) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="actif" style="margin-top:0">Statut</label>
            <select id="actif" name="actif">
                <option value="">Tous les statuts</option>
                <option value="1" @selected(request('actif') === '1')>Actifs</option>
                <option value="0" @selected(request('actif') === '0')>Désactivés</option>
            </select>
        </div>

        <div class="flex-row" style="padding-bottom:1px">
            <button type="submit">Filtrer</button>
            @if($aDesFiltres)
                <a class="btn btn-secondaire" href="{{ route('admin.utilisateurs.index') }}">Réinitialiser</a>
            @endif
        </div>
    </form>
</div>

<div class="card">
    @if($users->isEmpty())
        <p class="legende" style="margin:0">Aucun utilisateur ne correspond à vos critères.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Rôle</th>
                        <th>Détails</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        @php
                            $clubParraine = $u->personnel?->organisationParrainee;
                            $estMoiMeme = $u->is(auth()->user());
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight:600;color:var(--bleu-nuit)">
                                    {{ $u->nom_complet }}
                                    @if($estMoiMeme)
                                        <span class="legende" style="font-size:12px;font-weight:500">(vous)</span>
                                    @endif
                                </div>
                                <div class="legende" style="font-size:13px">{{ $u->email }}</div>
                            </td>
                            <td>
                                <span class="badge">{{ str_replace('_', ' ', $u->role->libelle) }}</span>
                            </td>
                            <td style="font-size:14px">
                                @if($u->etudiant)
                                    <div>{{ $u->etudiant->cne }}</div>
                                    <div class="legende" style="font-size:13px">{{ $u->etudiant->filiere }}</div>
                                @elseif($u->personnel)
                                    <div>{{ $u->personnel->departement ?: '—' }}</div>
                                    @if($clubParraine)
                                        <div class="legende" style="font-size:13px">Parrain : {{ $clubParraine->nom }}</div>
                                    @endif
                                @else
                                    <span class="legende">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $u->actif ? 'statut-validee' : 'statut-refusee' }}">
                                    {{ $u->actif ? 'Actif' : 'Désactivé' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex-row" style="justify-content:flex-end;gap:.5rem;flex-wrap:nowrap">
                                    <a class="btn btn-secondaire" style="padding:.4rem .8rem;font-size:14px"
                                       href="{{ route('admin.utilisateurs.edit', $u) }}">Modifier</a>

                                    @if(! $estMoiMeme)
                                        @if($u->actif)
                                            <form method="POST" action="{{ route('admin.utilisateurs.desactiver', $u) }}"
                                                  style="margin:0"
                                                  data-confirm="Désactiver le compte de {{ $u->nom_complet }} ?">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-danger" style="padding:.4rem .8rem;font-size:14px">
                                                    Désactiver
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.utilisateurs.reactiver', $u) }}" style="margin:0">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn" style="padding:.4rem .8rem;font-size:14px">
                                                    Réactiver
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:1rem">
            {{ $users->links() }}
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
