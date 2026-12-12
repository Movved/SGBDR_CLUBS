@extends('layouts.app')
@section('title', 'Trombinoscope — '.$organisation->nom)

@section('topbar_actions')
    <button type="button" class="no-print" onclick="window.print()">Imprimer / PDF</button>
@endsection

@section('content')
<div class="card no-print">
    <div class="flex-between">
        <div class="flex-row">
            <label for="selectOrg" style="margin:0">Changer d'organisation :</label>
            <select id="selectOrg" style="width:auto;min-width:240px" onchange="if(this.value) window.location.href = this.value">
                @foreach($organisations as $orgItem)
                    <option value="{{ route('organisations.trombinoscope', $orgItem->id_organisation) }}"
                            {{ (int) $orgItem->id_organisation === (int) $organisation->id_organisation ? 'selected' : '' }}>
                        {{ $orgItem->nom }} ({{ $orgItem->type_organisation }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="button" onclick="window.print()">Imprimer / Exporter en PDF</button>
    </div>
</div>

<div class="card">
    <div class="flex-between" style="margin-bottom:1.25rem">
        <div>
            <h1>{{ $organisation->nom }}</h1>
            <p class="legende" style="margin:0">
                {{ $organisation->type_organisation === 'ADE' ? 'Association des étudiants' : 'Club étudiant' }}
                @if($mandat)
                    — Mandat du {{ \Carbon\Carbon::parse($mandat->date_debut)->format('d/m/Y') }}
                    au {{ \Carbon\Carbon::parse($mandat->date_fin)->format('d/m/Y') }}
                @endif
            </p>
        </div>
        @if($organisation->parrain?->utilisateur)
            <div style="text-align:right">
                <div class="meta-label">Parrain / Marraine</div>
                <div class="meta-valeur">{{ $organisation->parrain->utilisateur->nom_complet }}</div>
            </div>
        @endif
    </div>

    @if($organisation->description)
        <p style="margin:0 0 1.5rem">{{ $organisation->description }}</p>
    @endif

    @if(! $mandat)
        <p class="legende" style="margin:0">Aucun mandat n'est encore défini pour cette organisation.</p>
    @elseif($membres->isEmpty())
        <p class="legende" style="margin:0">Aucun membre de bureau enregistré pour le mandat en cours.</p>
    @else
        <div class="trombi-grille">
            @foreach($membres as $m)
                @php
                    $init = mb_strtoupper(mb_substr($m->prenom, 0, 1).mb_substr($m->nom, 0, 1));
                @endphp
                <div class="trombi-card">
                    @if($m->photo)
                        <img src="{{ asset($m->photo) }}" alt="{{ $m->prenom }} {{ $m->nom }}" class="trombi-photo">
                    @else
                        <div class="trombi-initiales">{{ $init }}</div>
                    @endif
                    <div style="font-size:17px;font-weight:600;color:var(--bleu-nuit)">{{ $m->prenom }} {{ $m->nom }}</div>
                    <div class="trombi-fonction">{{ $m->fonction }}</div>
                    <div class="legende">{{ $m->filiere }}</div>
                    <div class="legende" style="margin-top:.25rem">{{ $m->email }}</div>
                    @if($m->telephone)
                        <div class="legende">{{ $m->telephone }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
