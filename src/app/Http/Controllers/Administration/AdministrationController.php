<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdministrationController extends Controller
{
    public function index() { return view('administration.index'); }
    public function reservations() { return view('administration.reservations'); }
    public function deciderReservation(Request $request, int $id) { return back()->with('ok', 'Décision de réservation enregistrée.'); }
    public function showDemande(int $id) { return view('administration.demande', compact('id')); }
    public function deciderDemande(Request $request, int $id) { return redirect()->route('administration.index')->with('ok', 'Décision finale enregistrée.'); }
    public function historique() { return view('administration.historique'); }
}
