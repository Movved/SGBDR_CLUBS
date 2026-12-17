@extends('responsable.layout')
@section('title','Documents')
@section('subtitle','Demandes imprimables, références des affiches et bilans des activités suivies.')
@section('content')
@php
    require resource_path('views/responsable/lecture.php');
@endphp
@include('responsable.filtre')
<section class="panel space-y-4">
    <h2>Documents par activité</h2>
    @if(is_null($bilans))<p>Liaison avec les bilans indisponible.</p>@endif
    @forelse($activites as $a)
        @php
            $affiche = $champ($a,['affiche','chemin_affiche','affiche_path','url_affiche','affiche_url','fichier_affiche']);
            $rapports = $bilans?->get($a->getKey(),collect()) ?? collect();
        @endphp
        <div class="border-t border-slate-200 pt-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div><strong>{{ $titre($a) }}</strong><small class="block">{{ $club($a) }}</small></div>
                <a class="link" href="{{ route('responsable.demandes.show',$a->getKey()) }}">Demande imprimable →</a>
            </div>
            @if(is_string($affiche) && $affiche!=='')
                <p class="mt-2 break-all text-sm">Affiche · {{ basename($affiche) }}</p>
                <a class="link" href="{{ route('activites.show',$a->getKey()) }}">Ouvrir la fiche de l’activité</a>
            @endif
            @foreach($rapports as $bilan)
                <details class="mt-3 rounded-lg bg-slate-50 p-4">
                    <summary class="link cursor-pointer">Consulter le bilan</summary>
                    <p class="my-2">Participants réels · {{ $champ($bilan,['nb_participants_reels','participants_reels','nb_participants'],'—') }} · Prix remportés · {{ $bilan->nb_prix ?? '—' }}</p>
                    <p class="whitespace-pre-line">{{ $champ($bilan,['resume','description','compte_rendu'],'Aucun résumé disponible.') }}</p>
                </details>
            @endforeach
        </div>
    @empty
        <p>Aucun document pour cette sélection.</p>
    @endforelse
</section>
@endsection
