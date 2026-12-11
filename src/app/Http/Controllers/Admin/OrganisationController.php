<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrganisationController extends Controller
{
    public function index() { return view('admin.organisations.index'); }
    public function create() { return view('admin.organisations.form'); }
    public function store(Request $request) { return redirect()->route('admin.organisations.index'); }
    public function edit(int $id) { return view('admin.organisations.form', compact('id')); }
    public function update(Request $request, int $id) { return redirect()->route('admin.organisations.index'); }
}
