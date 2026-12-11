<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index() { return view('admin.salles.index'); }
    public function create() { return view('admin.salles.form'); }
    public function store(Request $request) { return redirect()->route('admin.salles.index'); }
    public function edit(int $id) { return view('admin.salles.form', compact('id')); }
    public function update(Request $request, int $id) { return redirect()->route('admin.salles.index'); }
}
