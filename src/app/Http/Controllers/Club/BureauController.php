<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use App\Models\Fonction;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BureauController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $mandat = $user->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $organisation = $mandat->organisation()->with('parrain.utilisateur')->first();

        $membres = DB::table('occupations as oc')
            ->join('fonctions as f', 'f.id_fonction', '=', 'oc.id_fonction')
            ->join('etudiants as e', 'e.id_utilisateur', '=', 'oc.id_etudiant')
            ->join('utilisateurs as u', 'u.id_utilisateur', '=', 'e.id_utilisateur')
            ->where('oc.id_mandat', $mandat->id_mandat)
            ->whereRaw("CURRENT_DATE BETWEEN oc.date_debut AND COALESCE(oc.date_fin, DATE '9999-12-31')")
            ->select(
                'u.id_utilisateur',
                'u.nom',
                'u.prenom',
                'u.email',
                'u.telephone',
                'e.cne',
                'e.filiere',
                'f.id_fonction',
                'f.libelle as fonction',
                'oc.date_debut',
                'oc.date_fin'
            )
            ->orderByRaw("CASE f.libelle
                WHEN 'Président' THEN 1
                WHEN 'Vice-président' THEN 2
                WHEN 'Secrétaire' THEN 3
                WHEN 'Trésorier' THEN 4
                ELSE 5 END")
            ->orderBy('u.nom')
            ->get();

        $idsActuels = $membres->pluck('id_utilisateur')->all();

        $etudiantsDisponibles = User::with('etudiant')
            ->where('actif', true)
            ->whereHas('role', fn ($q) => $q->where('libelle', 'ETUDIANT'))
            ->whereHas('etudiant')
            ->whereNotIn('id_utilisateur', $idsActuels)
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        // Le président du mandat est géré par l'administrateur (règle R3 : un seul président à la fois).
        $fonctions = Fonction::where('libelle', '<>', 'Président')
            ->orderBy('id_fonction')
            ->get();

        return view('club.bureau.index', compact(
            'organisation',
            'mandat',
            'membres',
            'etudiantsDisponibles',
            'fonctions'
        ));
    }

    public function store(Request $request)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $data = $request->validate([
            'id_etudiant' => ['required', 'integer', 'exists:etudiants,id_utilisateur'],
            'id_fonction' => ['required', 'integer', 'exists:fonctions,id_fonction'],
            'date_debut' => ['nullable', 'date'],
        ]);

        $dateDebut = $data['date_debut'] ?? now()->toDateString();
        $debutMandat = \Carbon\Carbon::parse($mandat->date_debut)->toDateString();
        if ($dateDebut < $debutMandat) {
            $dateDebut = $debutMandat;
        }

        try {
            // Clé composite sur occupations : insertion via DB::table (trigger R3 vérifie les règles).
            DB::table('occupations')->insert([
                'id_etudiant' => $data['id_etudiant'],
                'id_mandat' => $mandat->id_mandat,
                'id_fonction' => $data['id_fonction'],
                'date_debut' => $dateDebut,
                'date_fin' => null,
            ]);
        } catch (QueryException $e) {
            return $this->retourErreurPg($e);
        }

        return redirect()
            ->route('club.bureau.index')
            ->with('ok', 'Membre ajouté au bureau.');
    }

    public function destroy(Request $request, int $id)
    {
        $user = $request->user();
        $mandat = $user->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        if ((int) $id === (int) $user->id_utilisateur) {
            return back()->with('erreur', 'Vous ne pouvez pas vous retirer vous-même de la présidence du bureau.');
        }

        $occupation = DB::table('occupations')
            ->where('id_mandat', $mandat->id_mandat)
            ->where('id_etudiant', $id)
            ->whereRaw("CURRENT_DATE BETWEEN date_debut AND COALESCE(date_fin, DATE '9999-12-31')")
            ->first();

        if (! $occupation) {
            return back()->with('erreur', 'Aucune fonction active trouvée pour cet étudiant.');
        }

        $hier = now()->subDay()->toDateString();

        try {
            if ($occupation->date_debut >= now()->toDateString()) {
                DB::table('occupations')
                    ->where('id_mandat', $mandat->id_mandat)
                    ->where('id_etudiant', $id)
                    ->where('id_fonction', $occupation->id_fonction)
                    ->where('date_debut', $occupation->date_debut)
                    ->delete();
            } else {
                DB::table('occupations')
                    ->where('id_mandat', $mandat->id_mandat)
                    ->where('id_etudiant', $id)
                    ->where('id_fonction', $occupation->id_fonction)
                    ->where('date_debut', $occupation->date_debut)
                    ->update(['date_fin' => $hier]);
            }
        } catch (QueryException $e) {
            return $this->retourErreurPg($e);
        }

        return redirect()
            ->route('club.bureau.index')
            ->with('ok', 'Membre retiré du bureau.');
    }
}
