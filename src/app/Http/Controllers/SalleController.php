<?php

namespace App\Http\Controllers;

class SalleController extends Controller
{
    public function index()
    {
        return view('en-construction', [
            'titre' => 'Salles',
            'description' => 'Liste des salles, amphithéâtres, capacités et disponibilités.',
            'dossier' => 'resources/views/salles/',
        ]);
    }
}
