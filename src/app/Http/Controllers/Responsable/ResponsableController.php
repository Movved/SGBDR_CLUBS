<?php

namespace App\Http\Controllers\Responsable;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResponsableController extends Controller
{
    public function dashboard() { return view('responsable.dashboard'); }
    public function activites() { return view('responsable.activites'); }
    public function showDemande(int $id) { return view('responsable.demande', compact('id')); }
    public function decider(Request $request, int $id) { return redirect()->route('responsable.activites')->with('ok', 'Décision enregistrée.'); }
    public function documents() { return view('responsable.documents'); }
    public function historique() { return view('responsable.historique'); }
    public function statistiques() { return view('responsable.statistiques'); }
}
