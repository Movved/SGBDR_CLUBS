<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BilanController extends Controller
{
    public function edit(int $id) { return view('club.bilan.edit', compact('id')); }
    public function store(Request $request, int $id) { return back()->with('ok', 'Bilan enregistré.'); }
}
