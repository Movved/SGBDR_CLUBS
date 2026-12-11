@extends('layouts.app')
@section('title', 'Connexion')
@section('content')
<div class="card" style="max-width:420px;margin:3rem auto">
    <img src="{{ asset('images/plannit-logo.png') }}" alt="Plannit" style="width:140px;height:auto;margin:0 auto 1rem;display:block">
    <h1 style="text-align:center">Connexion</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email') <div class="erreur">{{ $message }}</div> @enderror

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required>

        <label style="font-weight:400"><input type="checkbox" name="remember" value="1"> Se souvenir de moi</label>
        <p><button type="submit">Se connecter</button></p>
    </form>
    <p style="font-size:.85rem;color:#6b7280">Les comptes sont créés par l'administrateur.</p>
</div>
@endsection
