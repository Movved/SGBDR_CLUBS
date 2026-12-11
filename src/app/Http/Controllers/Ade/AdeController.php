<?php

namespace App\Http\Controllers\Ade;

use App\Http\Controllers\Controller;

class AdeController extends Controller
{
    public function index() { return view('ade.index'); }
    public function clubs() { return view('ade.clubs'); }
    public function activites() { return view('ade.activites'); }
}
