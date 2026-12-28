<?php

namespace App\Http\Controllers\Responsable;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Decision;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\QueryException;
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

    public function decider(Request $request, int $id)
    {
        $data = $request->validate([
            'resultat' => ['required', 'in:VALIDEE,REFUSEE'],
            'motif' => ['nullable', 'required_if:resultat,REFUSEE', 'string', 'max:1000'],
        ], [
            'motif.required_if' => 'Le motif est obligatoire en cas de refus.',
        ]);

        $user = $request->user();
        $activite = Activite::where('statut', 'VALIDEE_PARRAIN')->findOrFail($id);

        try {
            DB::transaction(function () use ($activite, $user, $data) {
                Decision::create([
                    'id_activite' => $activite->id_activite,
                    'id_personnel' => $user->id_utilisateur,
                    'etape' => 'RESPONSABLE',
                    'resultat' => $data['resultat'],
                    'motif' => ! empty($data['motif']) ? trim($data['motif']) : null,
                ]);

                if ($data['resultat'] === 'VALIDEE') {
                    if ($activite->id_deposant) {
                        Notification::create([
                            'id_destinataire' => $activite->id_deposant,
                            'id_activite' => $activite->id_activite,
                            'message' => "Votre demande « {$activite->titre} » a été validée par la Vie estudiantine et transmise à la Direction.",
                        ]);
                    }

                    $direction = User::whereHas('role', fn ($q) => $q->whereIn('libelle', ['VICE_DIRECTEUR', 'SECRETAIRE_GENERALE']))->get();
                    foreach ($direction as $dest) {
                        Notification::create([
                            'id_destinataire' => $dest->id_utilisateur,
                            'id_activite' => $activite->id_activite,
                            'message' => "La demande « {$activite->titre} » attend la confirmation de salle et la validation finale.",
                        ]);
                    }
                } elseif ($activite->id_deposant) {
                    Notification::create([
                        'id_destinataire' => $activite->id_deposant,
                        'id_activite' => $activite->id_activite,
                        'message' => "Votre demande « {$activite->titre} » a été refusée par la Vie estudiantine. Motif : {$data['motif']}",
                    ]);
                }
            });
        } catch (QueryException $e) {
            return $this->retourErreurPg($e);
        }

        $msg = $data['resultat'] === 'VALIDEE'
            ? 'Demande validée et transmise à la Direction.'
            : 'Demande refusée avec motif.';

        return redirect()->route('responsable.activites')->with('ok', $msg);
    }

    public function documents() { return view('responsable.documents'); }
    public function historique() { return view('responsable.historique'); }
    public function statistiques() { return view('responsable.statistiques'); }
}
