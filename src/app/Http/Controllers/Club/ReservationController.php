<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(int $id) { return view('club.reservations.index', compact('id')); }
    public function store(Request $request, int $id) { return back()->with('ok', 'Demande de salle enregistrée.'); }
}
