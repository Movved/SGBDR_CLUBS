<?php

namespace App\Http\Controllers;

class ReservationController extends Controller
{
    public function index()
    {
        return view('en-construction', [
            'titre' => 'Réservations',
            'description' => 'Demandes et confirmations de réservation de salles pour les activités.',
            'dossier' => 'resources/views/reservations/',
        ]);
    }
}
