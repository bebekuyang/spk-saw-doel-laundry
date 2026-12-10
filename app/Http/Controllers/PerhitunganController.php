<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SawService;

class PerhitunganController extends Controller
{
    public function index(Request $request)
    {
        $periode = SawService::periodeAktif($request->query('periode'));

        return view('perhitungan.index', SawService::detail($periode));
    }
}
