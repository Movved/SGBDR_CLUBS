@extends('layouts.app')
@section('title', 'Accueil')
@section('content')
<div class="card" style="text-align:center;padding:2.5rem 1.5rem;margin-top:2rem">
    <img src="{{ asset('images/plannit-logo.png') }}" alt="Plannit" style="width:180px;height:auto;margin:0 auto 1rem;display:block">
    <h1 style="font-size:1.8rem;margin:.5rem 0">Gestion des activités parauniversitaires</h1>
    <p style="max-width:600px;margin:0 auto 1.5rem;color:#4b5563;line-height:1.5">
        Plateforme dédiée aux clubs, à l'ADE et à l'administration pour proposer, valider et suivre
        les activités étudiantes ainsi que la réservation des salles.
    </p>
    @auth
        <a class="btn" href="{{ route('dashboard') }}">Accéder au tableau de bord</a>
    @else
        <a class="btn" href="{{ route('login') }}">Se connecter</a>
    @endauth
</div>

<div class="grille">
    <div class="card">
        <h2>Clubs &amp; Bureaux</h2>
        <p style="color:#4b5563;margin:0">Suivi des clubs, de l'ADE, des mandats annuels et de leurs membres de bureau.</p>
    </div>
    <div class="card">
        <h2>Circuit de validation</h2>
        <p style="color:#4b5563;margin:0">Dépôt des activités par les clubs et validation par le parrain, le responsable et la direction.</p>
    </div>
    <div class="card">
        <h2>Salles &amp; Bilans</h2>
        <p style="color:#4b5563;margin:0">Réservation des salles de l'école et dépôt des bilans après réalisation.</p>
    </div>
</div>
@endsection
