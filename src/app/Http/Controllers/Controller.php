<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    /**
     * Extrait le message métier lisible d'une exception PostgreSQL (triggers R1..R12, XT).
     */
    protected function messageErreurPg(QueryException $e): string
    {
        $brut = $e->errorInfo[2] ?? $e->getMessage();

        if (preg_match('/ERROR:\s*(.+?)(?:\nCONTEXT:|\nDETAIL:|$)/s', $brut, $m)) {
            return trim($m[1]);
        }

        return 'Opération refusée par la base de données.';
    }

    /**
     * Redirige vers la page précédente avec le message d'erreur PostgreSQL dans la bannière rouge.
     */
    protected function retourErreurPg(QueryException $e): RedirectResponse
    {
        return back()->withInput()->with('erreur', $this->messageErreurPg($e));
    }
}
