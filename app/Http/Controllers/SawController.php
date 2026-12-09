<?php

namespace App\Http\Controllers;

use App\Models\HasilRanking;
use App\Services\SawService;

class SawController extends Controller
{
    public function index()
    {
        SawService::sinkron();

        $hasil = HasilRanking::orderBy(
            'hasil_akhir',
            'desc'
        )->get();

        return view(
            'ranking.index',
            compact('hasil')
        );
    }
}