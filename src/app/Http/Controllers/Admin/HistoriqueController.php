<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class HistoriqueController extends Controller
{
    public function index() { return view('admin.historique.index'); }
}
