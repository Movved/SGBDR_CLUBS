<?php

namespace App\Http\Controllers\Parrain;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ParrainController extends Controller
{
    public function index() { return view('parrain.index'); }
    public function show(int $id) { return view('parrain.demande', compact('id')); }
    public function decider(Request $request, int $id) { return redirect()->route('parrain.index')->with('ok', 'Décision enregistrée.'); }
    public function historique() { return view('parrain.historique'); }
}
