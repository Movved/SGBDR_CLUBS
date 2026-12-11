<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BureauController extends Controller
{
    public function index() { return view('club.bureau.index'); }
    public function store(Request $request) { return back()->with('ok', 'Membre ajouté au bureau.'); }
    public function destroy(int $id) { return back()->with('ok', 'Membre retiré du bureau.'); }
}
