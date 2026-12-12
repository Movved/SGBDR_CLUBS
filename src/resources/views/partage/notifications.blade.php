@extends('layouts.app')
@section('title', 'Notifications')

@section('topbar_actions')
    @if($nbNonLues > 0)
        <form method="POST" action="{{ route('notifications.tout_lire') }}" style="margin:0">
            @csrf
            <button type="submit" class="btn-secondaire">Tout marquer comme lu</button>
        </form>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="flex-between" style="margin-bottom:1rem">
        <div>
            <h1>Notifications</h1>
            <p class="legende" style="margin:0">
                {{ $nbNonLues === 0 ? 'Aucune notification non lue.' : $nbNonLues.' notification(s) non lue(s).' }}
            </p>
        </div>
        @if($nbNonLues > 0)
            <form method="POST" action="{{ route('notifications.tout_lire') }}" style="margin:0">
                @csrf
                <button type="submit" class="btn-secondaire">Tout marquer comme lu</button>
            </form>
        @endif
    </div>

    @if($notifications->isEmpty())
        <p class="legende" style="margin:0">Vous n'avez reçu aucune notification pour le moment.</p>
    @else
        <div>
            @foreach($notifications as $n)
                <div class="notif-item {{ $n->lue ? '' : 'notif-non-lue' }}">
                    <div style="flex:1;min-width:0">
                        <div class="flex-row" style="margin-bottom:.35rem">
                            <span class="badge {{ $n->lue ? 'statut-brouillon' : 'statut-attente' }}">
                                {{ $n->lue ? 'Lue' : 'Non lue' }}
                            </span>
                            <span class="legende">{{ \Carbon\Carbon::parse($n->date_envoi)->format('d/m/Y à H:i') }}</span>
                        </div>
                        <p style="margin:0 0 .4rem">{{ $n->message }}</p>
                        @if($n->activite)
                            <a href="{{ route('activites.show', $n->activite->id_activite) }}">
                                Voir l'activité : {{ $n->activite->titre }}
                            </a>
                        @endif
                    </div>

                    @if(! $n->lue)
                        <form method="POST" action="{{ route('notifications.lire', $n->id_notification) }}" style="margin:0;flex-shrink:0">
                            @csrf
                            <button type="submit" class="btn-secondaire">Marquer comme lue</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>

        <div style="margin-top:1rem">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
