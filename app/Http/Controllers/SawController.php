<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasilRanking;
use App\Services\SawService;

class SawController extends Controller
{
    public function index(Request $request)
    {
        $periode = SawService::periodeAktif($request->query('periode'));

        SawService::sinkron($periode);

        $hasil = HasilRanking::where('periode', $periode)
            ->orderBy('hasil_akhir', 'desc')
            ->get();

        return view(
            'ranking.index',
            compact('hasil', 'periode')
        );
    }
}
