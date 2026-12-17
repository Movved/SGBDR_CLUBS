@extends('responsable.layout')
@section('title','Tableau de bord')
@section('subtitle','Suivi des activités ayant obtenu l’accord du parrain.')
@section('content')
@php
    require resource_path('views/responsable/lecture.php');
    $attente = $activites->filter(fn($a)=>$statut($a)==='VALIDEE_PARRAIN');
@endphp
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach([
        ['Activités suivies',$activites->count(),'border-[#0F766E]'],
        ['À examiner',$stats['a_valider'],'border-amber-500'],
        ['En direction',$stats['en_direction'],'border-indigo-500'],
        ['Validées',$stats['validees'],'border-green-600'],
        ['Réalisées',$stats['realisees'],'border-blue-600'],
        ['Prix · tous les bilans',$stats['prix'],'border-teal-600']
    ] as [$libelle,$valeur,$couleur])
        <div class="panel"><div class="border-l-4 pl-4 {{ $couleur }}">
            <p class="mb-1 text-sm font-medium">{{ $libelle }}</p>
            <strong class="text-3xl">{{ $valeur }}</strong>
        </div></div>
    @endforeach
</div>
<section class="panel">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <h2>Demandes à examiner</h2>
        <a class="link" href="{{ route('responsable.activites',['statut'=>'VALIDEE_PARRAIN']) }}">Voir la liste →</a>
    </div>
    @forelse($attente->take(5) as $a)
        <div class="flex flex-wrap items-center gap-4 border-t border-slate-200 py-4">
            <div class="flex-1"><strong>{{ $titre($a) }}</strong>
                <small class="block">{{ $club($a) }} · Dépôt du {{ $dateFr($a->date_depot) }}</small></div>
            @include('responsable.statut',['code'=>$statut($a)])
            <a class="action" href="{{ route('responsable.demandes.show',$a->getKey()) }}">Examiner</a>
        </div>
    @empty
        <p>Aucune demande en attente de votre examen.</p>
    @endforelse
</section>
@endsection
