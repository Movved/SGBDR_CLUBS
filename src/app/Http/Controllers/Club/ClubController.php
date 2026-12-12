<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use Illuminate\Http\Request;

class ClubController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $orgIds = $user->occupationsActives()
            ->where('type_organisation', 'CLUB')
            ->pluck('id_organisation');

        $activites = Activite::with('mandat.organisation')
            ->whereHas('mandat', fn ($q) => $q->whereIn('id_organisation', $orgIds))
            ->orderByDesc('date_debut')
            ->get();

        return view('club.index', compact('user', 'activites'));
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $mandat = $user->mandatPresidentActif();

        $activites = $mandat
            ? Activite::where('id_mandat', $mandat->id_mandat)->orderByDesc('date_debut')->get()
            : collect();

        $stats = [
            'total' => $activites->count(),
            'brouillons' => $activites->where('statut', 'BROUILLON')->count(),
            'en_attente' => $activites->whereIn('statut', ['SOUMISE', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE'])->count(),
            'validees' => $activites->where('statut', 'VALIDEE')->count(),
            'realisees' => $activites->where('statut', 'REALISEE')->count(),
        ];

        return view('club.dashboard', compact('user', 'mandat', 'stats', 'activites'));
    }
}
