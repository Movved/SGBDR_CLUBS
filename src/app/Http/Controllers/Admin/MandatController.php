<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MandatController extends Controller
{
    public function index() { return view('admin.mandats.index'); }
    public function create() { return view('admin.mandats.form'); }
    public function store(Request $request) { return redirect()->route('admin.mandats.index'); }
}
