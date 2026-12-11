<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActiviteController extends Controller
{
    public function index() { return view('club.activites.index'); }
    public function create() { return view('club.activites.create'); }
    public function store(Request $request) { return redirect()->route('club.activites.index'); }
    public function show(int $id) { return view('club.activites.show', compact('id')); }
    public function edit(int $id) { return view('club.activites.edit', compact('id')); }
    public function update(Request $request, int $id) { return redirect()->route('club.activites.show', $id); }
    public function deposer(int $id) { return back()->with('ok', 'Activité déposée.'); }
}
