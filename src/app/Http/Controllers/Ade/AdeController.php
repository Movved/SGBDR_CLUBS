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

    public function clubs() { return view('ade.clubs'); }
    public function activites() { return view('ade.activites'); }
}
