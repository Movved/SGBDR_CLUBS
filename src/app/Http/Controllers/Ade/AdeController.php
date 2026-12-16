<?php

namespace App\Http\Controllers\Ade;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Organisation;
use Illuminate\Http\Request;

class AdeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $activites = Activite::with('mandat.organisation')
            ->where('statut', '<>', 'BROUILLON')
            ->orderByDesc('date_depot')
            ->get();

        $stats = [
            'clubs' => Organisation::where('type_organisation', 'CLUB')->where('actif', true)->count(),
            'en_attente' => $activites->whereIn('statut', ['SOUMISE', 'VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE'])->count(),
            'validees' => $activites->where('statut', 'VALIDEE')->count(),
            'realisees' => $activites->where('statut', 'REALISEE')->count(),
        ];

        return view('ade.index', compact('user', 'stats', 'activites'));
    }

    public function clubs()
    {
        $organisations = Organisation::with(['parrain.utilisateur', 'mandats'])
            ->orderBy('type_organisation')
            ->orderBy('nom')
            ->get();

        return view('ade.clubs', compact('organisations'));
    }
    public function activites(Request $request)
    {
        $statut = $request->query('statut');
        $clubId = $request->query('club');

        $query = Activite::with(['mandat.organisation', 'deposant.utilisateur'])
            ->where('statut', '<>', 'BROUILLON')
            ->orderByDesc('date_depot');

        if ($statut) {
            $query->where('statut', $statut);
        }
        if ($clubId) {
            $query->whereHas('mandat', fn ($q) => $q->where('id_organisation', $clubId));
        }

        $activites = $query->get();
        $clubs = Organisation::where('type_organisation', 'CLUB')->orderBy('nom')->get();

        return view('ade.activites', compact('activites', 'clubs', 'statut', 'clubId'));
    }
}
