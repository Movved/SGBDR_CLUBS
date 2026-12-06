@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('content')
<div class="card">
    <h1>Bonjour {{ $user->prenom }}</h1>
    <p>Profil : <span class="badge">{{ $user->role->libelle }}</span></p>
</div>

<div class="grille">
    <div class="card"><div class="chiffre">{{ $totaux['organisations'] }}</div>Organisations actives</div>
    <div class="card"><div class="chiffre">{{ $parStatut->sum() }}</div>Activités</div>
    <div class="card"><div class="chiffre">{{ $totaux['salles'] }}</div>Salles</div>
    <div class="card"><div class="chiffre">{{ $totaux['prix'] }}</div>Prix remportés</div>
</div>

<div class="card">
    <h2>Activités par statut</h2>
    @forelse($parStatut as $statut => $nb)
        <p><span class="badge">{{ $statut }}</span> {{ $nb }}</p>
    @empty
        <p>Aucune activité pour le moment.</p>
    @endforelse
</div>

<div class="card">
    <h2>Notifications non lues</h2>
    @forelse($notifications as $n)
        <p>{{ $n->message }} <small>({{ $n->date_envoi }})</small></p>
    @empty
        <p>Aucune notification.</p>
    @endforelse
</div>
@endsection
