<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SawService;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $periode = SawService::periodeAktif($request->query('periode'));

        $hasil = SawService::hitung($periode);

        $pdf = Pdf::loadView('laporan.pdf', compact('hasil', 'periode'));

        return $pdf->download('laporan-ranking-' . $periode . '.pdf');
    }
}
