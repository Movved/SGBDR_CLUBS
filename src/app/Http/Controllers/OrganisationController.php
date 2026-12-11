<?php

namespace App\Http\Controllers;

class OrganisationController extends Controller
{
    public function index()
    {
        return view('en-construction', [
            'titre' => 'Organisations et bureaux',
            'description' => 'Gestion des clubs, de l\'ADE, des mandats annuels et des membres de bureau.',
            'dossier' => 'resources/views/organisations/',
        ]);
    }
}
