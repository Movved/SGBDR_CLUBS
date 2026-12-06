<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user()->load('role');

        $parStatut = DB::table('activites')
            ->select('statut', DB::raw('count(*) as nb'))
            ->groupBy('statut')->orderBy('statut')->pluck('nb', 'statut');

        $totaux = [
            'organisations' => DB::table('organisations')->where('actif', true)->count(),
            'salles' => DB::table('salles')->where('actif', true)->count(),
            'prix' => (int) DB::table('bilans')->sum('nb_prix'),
        ];

        $notifications = $user->notifications()->where('lue', false)->latest('date_envoi')->limit(5)->get();

        return view('dashboard', compact('user', 'parStatut', 'totaux', 'notifications'));
    }
}
