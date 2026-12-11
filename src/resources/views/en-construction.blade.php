@extends('layouts.app')
@section('title', $titre)
@section('content')
<div class="card">
    <h1>{{ $titre }}</h1>
    <p>{{ $description }}</p>
    <p class="legende">Module prêt à être développé dans <code>{{ $dossier }}</code>.</p>
</div>
@endsection
