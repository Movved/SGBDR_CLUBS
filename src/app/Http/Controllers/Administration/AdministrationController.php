<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Reservation;
use Illuminate\Http\Request;

class AdministrationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Uniquement les demandes validées par le Parrain et le Responsable.
        $demandes = Activite::with('mandat.organisation')
            ->where('statut', 'VALIDEE_RESPONSABLE')
            ->orderByDesc('date_depot')
            ->get();

        $stats = [
            'demandes_en_attente' => $demandes->count(),
            'reservations_en_attente' => Reservation::where('statut', 'EN_ATTENTE')
                ->whereHas('activite', fn ($q) => $q->whereIn('statut', ['VALIDEE_RESPONSABLE', 'VALIDEE']))
                ->count(),
            'validees' => Activite::where('statut', 'VALIDEE')->count(),
            'realisees' => Activite::where('statut', 'REALISEE')->count(),
        ];

        return view('administration.index', compact('user', 'stats', 'demandes'));
    }

    public function reservations() { return view('administration.reservations'); }
    public function deciderReservation(Request $request, int $id) { return back()->with('ok', 'Décision de réservation enregistrée.'); }
    public function showDemande(int $id) { return view('administration.demande', compact('id')); }
    public function deciderDemande(Request $request, int $id) { return redirect()->route('administration.index')->with('ok', 'Décision finale enregistrée.'); }
    public function historique() { return view('administration.historique'); }
}
