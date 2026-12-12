<?php

namespace App\Http\Controllers\Parrain;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Organisation;
use Illuminate\Http\Request;

class ParrainController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $orgIds = Organisation::where('id_parrain', $user->id_utilisateur)->pluck('id_organisation');

        $toutes = Activite::with('mandat.organisation')
            ->where('statut', '<>', 'BROUILLON')
            ->whereHas('mandat', fn ($q) => $q->whereIn('id_organisation', $orgIds))
            ->orderByDesc('date_depot')
            ->get();

        $aExaminer = $toutes->where('statut', 'SOUMISE');
        $stats = [
            'a_examiner' => $aExaminer->count(),
            'validees' => $toutes->whereIn('statut', ['VALIDEE_PARRAIN', 'VALIDEE_RESPONSABLE', 'VALIDEE', 'REALISEE'])->count(),
            'refusees' => $toutes->where('statut', 'REFUSEE')->count(),
        ];

        return view('parrain.index', compact('user', 'stats', 'aExaminer'));
    }

    public function show(int $id) { return view('parrain.demande', compact('id')); }
    public function decider(Request $request, int $id) { return redirect()->route('parrain.index')->with('ok', 'Décision enregistrée.'); }
    public function historique() { return view('parrain.historique'); }
}
