<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;

class ClubController extends Controller
{
    public function index() { return view('club.index'); }
    public function dashboard() { return view('club.dashboard'); }
}
