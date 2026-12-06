@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('content')
<div class="card">
    <h1>Utilisateurs</h1>
    <p><a class="btn" href="{{ route('admin.utilisateurs.create') }}">Nouvel utilisateur</a></p>
    <table>
        <tr><th>Nom</th><th>Email</th><th>Profil</th><th>Actif</th><th></th></tr>
        @foreach($users as $u)
            <tr>
                <td>{{ $u->nom_complet }}</td>
                <td>{{ $u->email }}</td>
                <td><span class="badge">{{ $u->role->libelle }}</span></td>
                <td>{{ $u->actif ? 'Oui' : 'Non' }}</td>
                <td><a href="{{ route('admin.utilisateurs.edit', $u) }}">Modifier</a></td>
            </tr>
        @endforeach
    </table>
    {{ $users->links() }}
</div>
@endsection
