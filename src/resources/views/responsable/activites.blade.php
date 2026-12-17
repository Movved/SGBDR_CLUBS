@extends('responsable.layout')
@section('title','Gestion des activités')
@section('subtitle','Suivez les demandes à partir de l’accord du parrain.')
@section('content')
@php
    require resource_path('views/responsable/lecture.php');
@endphp
@include('responsable.filtre')
<section class="panel space-y-4">
    <h2>Activités ({{ $activites->count() }})</h2>
    <div class="overflow-x-auto"><table>
        <thead><tr><th>Activité</th><th>Dépôt</th><th>Statut</th><th>Étape</th><th>Action</th></tr></thead>
        <tbody>
        @forelse($activites as $a)
            <tr>
                <td><strong>{{ $titre($a) }}</strong><small class="block">{{ $club($a) }}</small></td>
                <td><time>{{ $dateFr($a->date_depot) }}</time></td>
                <td>@include('responsable.statut',['code'=>$statut($a)])</td>
                <td>{{ $etapes[$statut($a)] }}</td>
                <td><a class="link" href="{{ route('responsable.demandes.show',$a->getKey()) }}">{{ $statut($a)==='VALIDEE_PARRAIN' ? 'Examiner' : 'Consulter' }}</a></td>
            </tr>
        @empty
            <tr><td colspan="5">Aucune activité pour cette sélection.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
