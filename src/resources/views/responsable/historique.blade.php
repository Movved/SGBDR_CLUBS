@extends('responsable.layout')
@section('title','Historique')
@section('subtitle','Décisions concernant les activités visibles sur le tableau de bord.')
@section('content')
@php
    require resource_path('views/responsable/lecture.php');
    $lignes = collect();
    foreach ($activites as $a) {
        foreach (($decisions?->get($a->getKey()) ?? []) as $d) {
            $lignes->push(['activite'=>$a,'decision'=>$d,'date'=>$champ($d,['date_decision','created_at','date'])]);
        }
    }
@endphp
@include('responsable.filtre')
<section class="panel space-y-4">
    <h2>Décisions</h2>
    @if(is_null($decisions))
        <p>Liaison avec les décisions indisponible.</p>
    @else
        @forelse($lignes->sortByDesc('date') as $ligne)
            @php
                $a = $ligne['activite'];
                $d = $ligne['decision'];
            @endphp
            <div class="flex flex-wrap items-start gap-4 border-t border-slate-200 pt-4">
                <time>{{ $dateFr($ligne['date'],'d/m/Y H:i') }}</time>
                <div class="min-w-48 flex-1">
                    <a class="link" href="{{ route('responsable.demandes.show',$a->getKey()) }}">{{ $titre($a) }}</a>
                    <small class="block">{{ $club($a) }}</small>
                    <p class="mt-2">{{ $champ($d,['etape','niveau'],'Étape non précisée') }} · <strong>{{ $champ($d,['resultat','decision','statut'],'—') }}</strong></p>
                    <p class="break-words">{{ $champ($d,['motif','commentaire']) }}</p>
                </div>
                <div><small class="mb-1 block">Statut actuel</small>
                    @include('responsable.statut',['code'=>$statut($a)])
                </div>
            </div>
        @empty
            <p>Aucune décision pour cette sélection.</p>
        @endforelse
    @endif
</section>
@endsection
