<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    /**
     * Redirige chaque utilisateur connecté vers la page d'accueil de son espace.
     */
    public function __invoke(): RedirectResponse
    {
        $user = auth()->user();

        if ($user->aLeRole('ADMINISTRATEUR')) {
            return redirect()->route('admin.utilisateurs.index');
        }

        if ($user->aLeRole('RESPONSABLE_VIE_ESTUDIANTINE')) {
            return redirect()->route('responsable.dashboard');
        }

        if ($user->aLeRole('VICE_DIRECTEUR', 'SECRETAIRE_GENERALE')) {
            return redirect()->route('administration.index');
        }

        if ($user->aLeRole('PARRAIN')) {
            return redirect()->route('parrain.index');
        }

        if ($user->aLeRole('ETUDIANT')) {
            if ($user->estPresidentClub()) {
                return redirect()->route('club.dashboard');
            }
            if ($user->estMembreClub()) {
                return redirect()->route('club.index');
            }
            if ($user->estMembreAde()) {
                return redirect()->route('ade.index');
            }
        }

        return redirect()->route('calendrier.index');
    }
}
