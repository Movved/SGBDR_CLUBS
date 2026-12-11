<?php

namespace App\Http\Controllers;

class ValidationController extends Controller
{
    public function index()
    {
        return view('en-construction', [
            'titre' => 'Validations',
            'description' => 'Circuit de validation des activités (parrain, responsable, vice-directeur, secrétaire générale).',
            'dossier' => 'resources/views/validations/',
        ]);
    }
}
