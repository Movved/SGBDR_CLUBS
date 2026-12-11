<?php

namespace App\Http\Controllers;

class NotificationController extends Controller
{
    public function index()
    {
        return view('en-construction', [
            'titre' => 'Notifications',
            'description' => 'Historique des notifications reçues et suivi des lectures.',
            'dossier' => 'resources/views/notifications/',
        ]);
    }
}
