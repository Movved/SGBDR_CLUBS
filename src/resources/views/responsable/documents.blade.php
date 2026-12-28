@extends('layouts.app')
@section('title', 'Documents administratifs')

@section('content')
@php
    require resource_path('views/responsable/lecture.php');
@endphp

<div class="card">
    <h1>Documents administratifs</h1>
    <p class="legende" style="margin:0">Demandes imprimables, références des affiches et bilans des activités suivies.</p>
</div>

@include('responsable.filtre')

<div class="card">
    <h2>Documents par activité</h2>
    @if(is_null($bilans))
        <p class="legende">Liaison avec les bilans indisponible.</p>
    @endif

    @forelse($activites as $a)
        @php
            $affiche = $champ($a, ['affiche', 'chemin_affiche', 'affiche_path']);
            $rapports = $bilans?->get($a->getKey(), collect()) ?? collect();
        @endphp
        <div style="border-top:1px solid var(--bordure);padding:1rem 0">
            <div class="flex-between">
                <div>
                    <strong>{{ $titre($a) }}</strong>
                    <div class="legende">{{ $club($a) }}</div>
                </div>
                <div class="flex-row">
                    <a class="btn btn-secondaire" href="{{ route('activites.show', $a->getKey()) }}">Fiche activité</a>
                    <a class="btn" href="{{ route('responsable.demandes.show', $a->getKey()) }}">Demande imprimable</a>
                </div>
            </div>

            @if(is_string($affiche) && $affiche !== '')
                <p class="legende" style="margin:.5rem 0 0">Affiche : {{ basename($affiche) }}</p>
            @endif

            @foreach($rapports as $bilan)
                <details style="margin-top:.75rem;background:var(--fond-page);border:1px solid var(--bordure);border-radius:8px;padding:.75rem 1rem">
                    <summary style="cursor:pointer;font-weight:600;color:var(--turquoise)">Consulter le bilan</summary>
                    <p style="margin:.5rem 0">
                        Participants réels : <strong>{{ $champ($bilan, ['nb_participants_reels'], '—') }}</strong>
                        — Prix remportés : <strong>{{ $bilan->nb_prix ?? '—' }}</strong>
                    </p>
                    <p style="margin:0;white-space:pre-line">{{ $champ($bilan, ['resume'], 'Aucun résumé disponible.') }}</p>
                </details>
            @endforeach
        </div>
    @empty
        <p class="legende" style="margin:0">Aucun document pour cette sélection.</p>
    @endforelse
</div>
@endsection
