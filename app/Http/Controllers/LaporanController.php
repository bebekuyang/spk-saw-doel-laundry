<?php

namespace App\Http\Controllers;

use App\Services\SawService;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $hasil = SawService::hitung();

        $pdf = Pdf::loadView('laporan.pdf', compact('hasil'));

        return $pdf->download('laporan-ranking.pdf');
    }
}