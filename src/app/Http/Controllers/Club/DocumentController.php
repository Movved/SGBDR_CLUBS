<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;

class DocumentController extends Controller
{
    public function index() { return view('club.documents.index'); }
}
