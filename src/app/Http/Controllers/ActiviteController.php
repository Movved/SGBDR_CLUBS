<?php

namespace App\Http\Controllers;

class ActiviteController extends Controller
{
    public function index()
    {
        return view('en-construction', [
            'titre' => 'Activités',
            'description' => 'Consultation, proposition et suivi des activités parauniversitaires.',
            'dossier' => 'resources/views/activites/',
        ]);
    }
}
