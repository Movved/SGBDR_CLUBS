@extends('responsable.layout')
@section('title','Validation administrative')
@section('subtitle','Demande n° '.$id)
@section('content')
@php
    require resource_path('views/responsable/lecture.php');
    $a = $activite;
@endphp
<div class="grid items-start gap-6 xl:grid-cols-5">
    <section class="panel space-y-5 xl:col-span-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2>{{ $titre($a) }}</h2>
            @include('responsable.statut',['code'=>$statut($a)])
        </div>
        <p>{{ $club($a) }}</p>
        <div><small>Objectif</small><p class="whitespace-pre-line">{{ $champ($a,['objectif','objectifs','description'],'Non renseigné') }}</p></div>
        <dl class="divide-y divide-slate-200">
            @foreach([
                'Dépôt'=>$dateFr($a->date_depot),
                'Début'=>$dateFr($debut($a),'d/m/Y H:i'),
                'Fin'=>$dateFr($champ($a,['date_fin','fin']),'d/m/Y H:i'),
                'Participants prévus'=>$champ($a,['nb_participants_prevus','nb_participants','nombre_participants','participants_prevus'],'—'),
                'Budget (MAD)'=>$champ($a,['budget','budget_previsionnel'],'—'),
                'Étape'=>$etapes[$statut($a)]
            ] as $label=>$valeur)
                <div class="flex flex-wrap justify-between gap-3 py-3"><dt>{{ $label }}</dt><dd class="font-semibold">{{ $valeur }}</dd></div>
            @endforeach
        </dl>
        <button type="button" class="action" onclick="window.print()">Imprimer la demande</button>
    </section>
    <div class="space-y-5 xl:col-span-2">
        <section class="panel">
            <h2 class="mb-4">Décisions enregistrées</h2>
            @if(is_null($decisions))
                <p>Liaison avec les décisions indisponible.</p>
            @else
                @forelse($decisions->get($id,collect()) as $d)
                    <div class="border-t border-slate-200 py-3">
                        <strong>{{ $champ($d,['etape','niveau'],'Décision') }}</strong>
                        <p>{{ $champ($d,['resultat','decision','statut'],'—') }}</p>
                        <time>{{ $dateFr($champ($d,['date_decision','created_at','date']),'d/m/Y H:i') }}</time>
                        <p>{{ $champ($d,['motif','commentaire']) }}</p>
                    </div>
                @empty
                    <p>Aucune décision enregistrée.</p>
                @endforelse
            @endif
        </section>
        @include('responsable.validation',['item'=>$a])
    </div>
</div>
<a class="link no-print inline-block" href="{{ route('responsable.activites') }}">← Retour aux activités</a>
@endsection
