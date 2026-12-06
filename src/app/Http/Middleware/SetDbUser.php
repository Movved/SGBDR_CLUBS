<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Transmet l'utilisateur connecté à PostgreSQL (variable de session app.user_id) pour que
 * le trigger HISTORIQUE sache qui a modifié le statut d'une activité.
 */
class SetDbUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            DB::select("select set_config('app.user_id', ?, false)", [(string) $request->user()->getKey()]);
        }

        return $next($request);
    }
}
