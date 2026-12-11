<?php

namespace App\Http\Controllers;

class BilanController extends Controller
{
    public function index()
    {
        return view('en-construction', [
            'titre' => 'Bilans',
            'description' => 'Bilans post-activité, nombre de participants réels et prix remportés.',
            'dossier' => 'resources/views/bilans/',
        ]);
    }
}
