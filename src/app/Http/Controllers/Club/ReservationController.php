<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Reservation;
use App\Models\Salle;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request, int $id)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $activite = Activite::with([
            'reservations' => fn ($q) => $q->orderBy('date_utilisation')->orderBy('heure_debut'),
            'reservations.salle',
            'reservations.confirmeur.utilisateur',
        ])
            ->where('id_mandat', $mandat->id_mandat)
            ->findOrFail($id);

        $salles = Salle::where('actif', true)
            ->orderBy('capacite')
            ->orderBy('nom')
            ->get();

        return view('club.reservations.index', compact('activite', 'salles'));
    }

    public function store(Request $request, int $id)
    {
        $mandat = $request->user()->mandatPresidentActif();
        abort_unless($mandat, 403, 'Aucun mandat actif de président trouvé.');

        $activite = Activite::where('id_mandat', $mandat->id_mandat)->findOrFail($id);

        if (in_array($activite->statut, ['REFUSEE', 'REALISEE', 'ARCHIVEE'], true)) {
            return back()->with('erreur', 'Impossible d\'ajouter une réservation pour une activité clôturée ou refusée.');
        }

        $data = $request->validate([
            'id_salle' => ['required', 'integer', 'exists:salles,id_salle'],
            'date_utilisation' => ['required', 'date'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
        ], [
            'heure_fin.after' => 'L\'heure de fin doit être strictement postérieure à l\'heure de début.',
        ]);

        // Règle métier : une seule demande active (en attente ou confirmée) par jour pour cette activité.
        $dejaDemandeCeJour = Reservation::where('id_activite', $activite->id_activite)
            ->whereDate('date_utilisation', $data['date_utilisation'])
            ->whereIn('statut', ['EN_ATTENTE', 'CONFIRMEE'])
            ->exists();

        if ($dejaDemandeCeJour) {
            return back()->withInput()->with('erreur', 'Une demande de salle existe déjà pour cette activité à cette date (une demande par jour maximum).');
        }

        try {
            Reservation::create([
                'id_activite' => $activite->id_activite,
                'id_salle' => $data['id_salle'],
                'date_utilisation' => $data['date_utilisation'],
                'heure_debut' => $data['heure_debut'],
                'heure_fin' => $data['heure_fin'],
                'statut' => 'EN_ATTENTE',
            ]);
        } catch (QueryException $e) {
            return $this->retourErreurPg($e);
        }

        return redirect()
            ->route('club.activites.reservations.index', $activite->id_activite)
            ->with('ok', 'Demande de salle enregistrée (en attente de confirmation par la Direction).');
    }
}
