<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $organisation = $mandat->organisation()->with('parrain.utilisateur')->first();

        $activites = Activite::with([
            'decisions' => fn ($q) => $q->orderBy('date_decision'),
            'decisions.personnel.utilisateur',
            'reservations.salle',
            'deposant.utilisateur',
        ])
            ->where('id_mandat', $mandat->id_mandat)
            ->orderByDesc('date_creation')
            ->get();

        $activiteId = $request->integer('activite') ?: null;
        $activiteSelectionnee = $activiteId
            ? $activites->firstWhere('id_activite', $activiteId)
            : $activites->first();

        $membres = DB::table('occupations as oc')
            ->join('fonctions as f', 'f.id_fonction', '=', 'oc.id_fonction')
            ->join('etudiants as e', 'e.id_utilisateur', '=', 'oc.id_etudiant')
            ->join('utilisateurs as u', 'u.id_utilisateur', '=', 'e.id_utilisateur')
            ->where('oc.id_mandat', $mandat->id_mandat)
            ->whereRaw("CURRENT_DATE BETWEEN oc.date_debut AND COALESCE(oc.date_fin, DATE '9999-12-31')")
            ->select('u.nom', 'u.prenom', 'u.email', 'e.cne', 'e.filiere', 'f.libelle as fonction')
            ->orderByRaw("CASE f.libelle
                WHEN 'Président' THEN 1
                WHEN 'Vice-président' THEN 2
                WHEN 'Secrétaire' THEN 3
                WHEN 'Trésorier' THEN 4
                ELSE 5 END")
            ->orderBy('u.nom')
            ->get();

        return view('club.documents.index', compact(
            'organisation',
            'mandat',
            'activites',
            'activiteSelectionnee',
            'membres'
        ));
    }
}
