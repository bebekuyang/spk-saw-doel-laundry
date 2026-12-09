<?php

namespace App\Http\Controllers;

use App\Services\SawService;

class PerhitunganController extends Controller
{
    public function index()
    {
        return view('perhitungan.index', SawService::detail());
    }
}