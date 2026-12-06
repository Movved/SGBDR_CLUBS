<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Usage : Route::middleware(CheckRole::class.':ADMINISTRATEUR,VICE_DIRECTEUR') */
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        abort_unless($user && $user->actif && $user->aLeRole(...$roles), 403, 'Accès refusé pour votre profil.');

        return $next($request);
    }
}
