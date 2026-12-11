<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Vérifie le statut étudiant dans un bureau :
 *   CheckEtudiantStatut:president_club
 *   CheckEtudiantStatut:membre_club
 *   CheckEtudiantStatut:ade
 */
class CheckEtudiantStatut
{
    public function handle(Request $request, Closure $next, string $statut): Response
    {
        $user = $request->user();
        $autorise = $user && $user->actif && match ($statut) {
            'president_club' => $user->estPresidentClub(),
            'membre_club' => $user->estMembreClub(),
            'ade' => $user->estMembreAde(),
            default => false,
        };

        abort_unless($autorise, 403, 'Accès refusé pour votre fonction de bureau.');

        return $next($request);
    }
}
