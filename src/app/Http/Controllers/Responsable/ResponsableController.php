<?php

namespace App\Http\Controllers\Responsable;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResponsableController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();

        // Uniquement les activités ayant déjà passé l'étape Parrain (pas de BROUILLON ni SOUMISE).
        $activites = Activite::with('mandat.organisation')
            ->whereIn('statut', ['VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE', 'VALIDEE', 'REALISEE', 'ARCHIVEE'])
            ->orderByDesc('date_depot')
            ->get();

        $stats = [
            'a_valider' => $activites->where('statut', 'VALIDEE_PARRAIN')->count(),
            'en_direction' => $activites->where('statut', 'VALIDEE_RESPONSABLE')->count(),
            'validees' => $activites->where('statut', 'VALIDEE')->count(),
            'realisees' => $activites->where('statut', 'REALISEE')->count(),
            'prix' => (int) DB::table('bilans')->sum('nb_prix'),
        ];

        return view('responsable.dashboard', compact('user', 'stats', 'activites'));
    }

    public function activites() { return view('responsable.activites'); }
    public function showDemande(int $id) { return view('responsable.demande', compact('id')); }
    public function decider(Request $request, int $id) { return redirect()->route('responsable.activites')->with('ok', 'Décision enregistrée.'); }
    public function documents() { return view('responsable.documents'); }
    public function historique() { return view('responsable.historique'); }
    public function statistiques() { return view('responsable.statistiques'); }
}
