<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Bilan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BilanController extends Controller
{
    public function edit(Request $request, int $id)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $activite = Activite::with('bilan')
            ->where('id_mandat', $mandat->id_mandat)
            ->findOrFail($id);

        $estEligible = in_array($activite->statut, ['VALIDEE', 'REALISEE', 'ARCHIVEE'], true)
            && \Carbon\Carbon::parse($activite->date_fin)->lte(now());

        return view('club.bilan.edit', compact('activite', 'estEligible'));
    }

    public function store(Request $request, int $id)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $activite = Activite::with('bilan')
            ->where('id_mandat', $mandat->id_mandat)
            ->findOrFail($id);

        $data = $request->validate([
            'nb_participants_reels' => ['required', 'integer', 'min:0', 'max:10000'],
            'nb_prix' => ['required', 'integer', 'min:0', 'max:500'],
            'date_bilan' => ['nullable', 'date'],
            'resume' => ['required', 'string', 'max:4000'],
            'difficultes' => ['nullable', 'string', 'max:2000'],
            'liens_medias' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            DB::transaction(function () use ($activite, $data) {
                if ($activite->bilan) {
                    $activite->bilan->update([
                        'nb_participants_reels' => $data['nb_participants_reels'],
                        'nb_prix' => $data['nb_prix'],
                        'date_bilan' => $data['date_bilan'] ?? now()->toDateString(),
                        'resume' => $data['resume'],
                        'difficultes' => $data['difficultes'] ?? null,
                        'liens_medias' => $data['liens_medias'] ?? null,
                    ]);
                } else {
                    // Le trigger PostgreSQL R11 vérifie que l'activité est validée et terminée.
                    Bilan::create([
                        'id_activite' => $activite->id_activite,
                        'nb_participants_reels' => $data['nb_participants_reels'],
                        'nb_prix' => $data['nb_prix'],
                        'date_bilan' => $data['date_bilan'] ?? now()->toDateString(),
                        'resume' => $data['resume'],
                        'difficultes' => $data['difficultes'] ?? null,
                        'liens_medias' => $data['liens_medias'] ?? null,
                    ]);

                    if ($activite->statut === 'VALIDEE') {
                        $activite->update(['statut' => 'REALISEE']);
                    }
                }
            });
        } catch (QueryException $e) {
            return $this->retourErreurPg($e);
        }

        return redirect()
            ->route('club.activites.show', $activite->id_activite)
            ->with('ok', 'Bilan enregistré avec succès.');
    }
}
