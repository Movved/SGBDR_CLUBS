<?php

namespace App\Http\Controllers\Parrain;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Decision;
use App\Models\Notification;
use App\Models\Occupation;
use App\Models\Organisation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function show(Request $request, int $id)
    {
        $user = $request->user();
        $orgIds = Organisation::where('id_parrain', $user->id_utilisateur)->pluck('id_organisation');

        $activite = Activite::with([
            'mandat.organisation',
            'deposant.utilisateur',
            'reservations.salle',
            'decisions.personnel.utilisateur',
            'historiques.utilisateur',
        ])
            ->where('statut', '<>', 'BROUILLON')
            ->whereHas('mandat', fn ($q) => $q->whereIn('id_organisation', $orgIds))
            ->findOrFail($id);

        return view('parrain.demande', compact('activite'));
    }
    public function decider(Request $request, int $id)
    {
        $data = $request->validate([
            'resultat' => ['required', 'in:VALIDEE,REFUSEE'],
            'motif' => ['nullable', 'required_if:resultat,REFUSEE', 'string', 'max:1000'],
        ], [
            'motif.required_if' => 'Le motif est obligatoire en cas de refus.',
        ]);

        $user = $request->user();
        $orgIds = Organisation::where('id_parrain', $user->id_utilisateur)->pluck('id_organisation');

        $activite = Activite::where('statut', 'SOUMISE')
            ->whereHas('mandat', fn ($q) => $q->whereIn('id_organisation', $orgIds))
            ->findOrFail($id);

        DB::transaction(function () use ($activite, $user, $data) {
            // Les triggers PostgreSQL mettent à jour activites.statut et historiques automatiquement.
            Decision::create([
                'id_activite' => $activite->id_activite,
                'id_personnel' => $user->id_utilisateur,
                'etape' => 'PARRAIN',
                'resultat' => $data['resultat'],
                'motif' => $data['resultat'] === 'REFUSEE' ? trim($data['motif']) : null,
            ]);

            if ($data['resultat'] === 'VALIDEE') {
                if ($activite->id_deposant) {
                    Notification::create([
                        'id_destinataire' => $activite->id_deposant,
                        'id_activite' => $activite->id_activite,
                        'message' => "Votre demande « {$activite->titre} » a été validée par le parrain.",
                    ]);
                }

                $rves = User::whereHas('role', fn ($q) => $q->where('libelle', 'RESPONSABLE_VIE_ESTUDIANTINE'))->get();
                foreach ($rves as $rve) {
                    Notification::create([
                        'id_destinataire' => $rve->id_utilisateur,
                        'id_activite' => $activite->id_activite,
                        'message' => "La demande « {$activite->titre} » a été validée par le parrain et attend votre validation.",
                    ]);
                }

                $adeUserIds = Occupation::whereHas('mandat.organisation', fn ($q) => $q->where('type_organisation', 'ADE'))
                    ->whereDate('date_debut', '<=', now())
                    ->where(fn ($q) => $q->whereNull('date_fin')->orWhereDate('date_fin', '>=', now()))
                    ->pluck('id_etudiant')
                    ->unique();

                foreach ($adeUserIds as $adeUserId) {
                    Notification::create([
                        'id_destinataire' => $adeUserId,
                        'id_activite' => $activite->id_activite,
                        'message' => "Avis ADE : l'activité « {$activite->titre} » a été validée par son parrain.",
                    ]);
                }
            } elseif ($activite->id_deposant) {
                Notification::create([
                    'id_destinataire' => $activite->id_deposant,
                    'id_activite' => $activite->id_activite,
                    'message' => "Votre demande « {$activite->titre} » a été refusée par le parrain. Motif : {$data['motif']}",
                ]);
            }
        });

        $msg = $data['resultat'] === 'VALIDEE'
            ? 'Demande validée, ADE avisée et transmise à la Responsable de la Vie Estudiantine.'
            : 'Demande refusée avec motif.';

        return redirect()->route('parrain.index')->with('ok', $msg);
    }
    public function historique(Request $request)
    {
        $decisions = Decision::with(['activite.mandat.organisation'])
            ->where('id_personnel', $request->user()->id_utilisateur)
            ->where('etape', 'PARRAIN')
            ->orderByDesc('date_decision')
            ->get();

        return view('parrain.historique', compact('decisions'));
    }
}
