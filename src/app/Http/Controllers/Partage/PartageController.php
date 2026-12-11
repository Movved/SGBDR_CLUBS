<?php

namespace App\Http\Controllers\Partage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PartageController extends Controller
{
    public function activite(int $id) { return view('partage.activite-detail', compact('id')); }
    public function calendrier() { return view('partage.calendrier'); }
    public function trombinoscope(int $id) { return view('partage.trombinoscope', compact('id')); }
    public function notifications() { return view('partage.notifications'); }
    public function marquerLue(int $id) { return back()->with('ok', 'Notification marquée comme lue.'); }
    public function profil() { return view('partage.profil'); }
    public function updateProfil(Request $request) { return back()->with('ok', 'Profil mis à jour.'); }
}
