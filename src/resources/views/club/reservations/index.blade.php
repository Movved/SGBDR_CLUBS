@extends('layouts.app')
@section('title', 'Demande de salle')

@section('topbar_actions')
    <a class="btn btn-secondaire" href="{{ route('club.activites.show', $activite->id_activite) }}">Retour au suivi</a>
@endsection

@section('content')
@php
    $resStatuts = [
        'EN_ATTENTE' => ['classe' => 'statut-attente', 'libelle' => 'En attente'],
        'CONFIRMEE' => ['classe' => 'statut-validee', 'libelle' => 'Confirmée'],
        'REFUSEE' => ['classe' => 'statut-refusee', 'libelle' => 'Refusée'],
    ];
@endphp

<div class="card">
    <div class="flex-between">
        <div>
            <h1>Demande de salle</h1>
            <p class="legende" style="margin:0">
                Activité : <strong>{{ $activite->titre }}</strong> — {{ $activite->nb_participants_prevus }} participants prévus
            </p>
        </div>
        <x-statut-badge :statut="$activite->statut" />
    </div>
</div>

@if(! in_array($activite->statut, ['REFUSEE', 'REALISEE', 'ARCHIVEE'], true))
    <div class="card" style="max-width:720px">
        <h2>Nouvelle demande de réservation</h2>
        <p class="legende" style="margin-top:0">
            La capacité de la salle doit être au moins égale à {{ $activite->nb_participants_prevus }} places (règle R9). Maximum une demande par jour.
        </p>

        <form method="POST" action="{{ route('club.activites.reservations.store', $activite->id_activite) }}">
            @csrf

            <label for="id_salle">Salle</label>
            <select id="id_salle" name="id_salle" required>
                <option value="">Choisir une salle</option>
                @foreach($salles as $s)
                    <option value="{{ $s->id_salle }}" @selected((int) old('id_salle') === (int) $s->id_salle)
                            {{ $s->capacite < $activite->nb_participants_prevus ? 'disabled' : '' }}>
                        {{ $s->nom }} — {{ $s->capacite }} places
                        {{ $s->capacite < $activite->nb_participants_prevus ? '(capacité insuffisante)' : '' }}
                    </option>
                @endforeach
            </select>
            @error('id_salle') <div class="erreur">{{ $message }}</div> @enderror

            <div class="grille" style="margin-top:.5rem">
                <div>
                    <label for="date_utilisation">Date d'utilisation</label>
                    <input id="date_utilisation" type="date" name="date_utilisation"
                           value="{{ old('date_utilisation', \Carbon\Carbon::parse($activite->date_debut)->format('Y-m-d')) }}" required>
                    @error('date_utilisation') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="heure_debut">Heure de début</label>
                    <input id="heure_debut" type="time" name="heure_debut"
                           value="{{ old('heure_debut', \Carbon\Carbon::parse($activite->date_debut)->format('H:i')) }}" required>
                    @error('heure_debut') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="heure_fin">Heure de fin</label>
                    <input id="heure_fin" type="time" name="heure_fin"
                           value="{{ old('heure_fin', \Carbon\Carbon::parse($activite->date_fin)->format('H:i')) }}" required>
                    @error('heure_fin') <div class="erreur">{{ $message }}</div> @enderror
                </div>
            </div>

            <p style="margin-top:1.25rem;margin-bottom:0">
                <button type="submit">Réserver une salle</button>
            </p>
        </form>
    </div>
@endif

<div class="card">
    <h2>Demandes enregistrées pour cette activité</h2>
    @if($activite->reservations->isEmpty())
        <p class="legende" style="margin:0">Aucune demande de salle enregistrée.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Salle</th>
                        <th>Capacité</th>
                        <th>Date</th>
                        <th>Horaire</th>
                        <th>Statut</th>
                        <th>Confirmée par</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activite->reservations as $r)
                        @php $rs = $resStatuts[$r->statut] ?? ['classe' => 'statut-brouillon', 'libelle' => $r->statut]; @endphp
                        <tr>
                            <td><strong>{{ $r->salle?->nom ?? '—' }}</strong></td>
                            <td>{{ $r->salle?->capacite ?? '—' }} places</td>
                            <td>{{ \Carbon\Carbon::parse($r->date_utilisation)->format('d/m/Y') }}</td>
                            <td>{{ substr($r->heure_debut, 0, 5) }} - {{ substr($r->heure_fin, 0, 5) }}</td>
                            <td><span class="badge {{ $rs['classe'] }}">{{ $rs['libelle'] }}</span></td>
                            <td>{{ $r->confirmeur?->utilisateur?->nom_complet ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
