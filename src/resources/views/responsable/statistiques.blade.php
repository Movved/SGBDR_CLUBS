@extends('responsable.layout')
@section('title','Statistiques')
@section('subtitle','Répartition des activités suivies par club, mois de dépôt et statut.')
@section('content')
@php
    require resource_path('views/responsable/lecture.php');
    $parMois = $activites->groupBy(fn($a)=>$dateFr($a->date_depot,'Y-m'))->sortKeys();
    $maximum = max(1,(int)$parMois->map(fn($g)=>$g->count())->max());
    $parClub = $activites->groupBy($club);
    $prix = static fn($groupe) => is_null($bilans) ? '—' : $groupe->sum(fn($a)=>$bilans->get($a->getKey(),collect())->sum('nb_prix'));
@endphp
@include('responsable.filtre')
<div class="grid gap-4 md:grid-cols-3">
    @foreach(['Activités'=>$activites->count(),'Clubs représentés'=>$parClub->count(),'Prix remportés'=>$prix($activites)] as $label=>$n)
        <div class="panel"><p class="mb-2 text-sm font-medium">{{ $label }}</p><strong class="text-3xl">{{ $n }}</strong></div>
    @endforeach
</div>
<div class="grid gap-6 xl:grid-cols-2">
    <section class="panel space-y-4">
        <h2>Dépôts par mois</h2>
        @forelse($parMois as $mois=>$groupe)
            <div>
                <div class="mb-2 flex justify-between">
                    <span>{{ $mois==='—' ? 'Sans date' : \Carbon\Carbon::parse($mois.'-01')->locale('fr')->translatedFormat('F Y') }}</span>
                    <strong>{{ $groupe->count() }}</strong>
                </div>
                <div class="h-3 rounded-full bg-slate-100"><div class="h-full rounded-full bg-[#0F766E]" style="width:{{ round(100*$groupe->count()/$maximum,2) }}%"></div></div>
            </div>
        @empty
            <p>Aucune activité pour cette sélection.</p>
        @endforelse
    </section>
    <section class="panel space-y-4">
        <h2>Statuts actuels</h2>
        @foreach($etapes as $code=>$libelle)
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>@include('responsable.statut',['code'=>$code])
                    <small class="mt-1 block">{{ $libelle }}</small></div>
                <strong>{{ $activites->filter(fn($a)=>$statut($a)===$code)->count() }}</strong>
            </div>
        @endforeach
    </section>
</div>
<section class="panel">
    <h2 class="mb-4">Activités et prix par club</h2>
    <div class="overflow-x-auto"><table>
        <thead><tr><th>Club</th><th>Activités</th><th>Prix remportés</th></tr></thead>
        <tbody>
        @forelse($parClub as $nom=>$groupe)
            <tr><td>{{ $nom }}</td><td>{{ $groupe->count() }}</td><td>{{ $prix($groupe) }}</td></tr>
        @empty
            <tr><td colspan="3">Aucun club pour cette sélection.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
