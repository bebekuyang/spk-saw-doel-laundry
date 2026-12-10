<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Services\SawService;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $periode = SawService::periodeAktif($request->query('periode'));

        $jumlahKaryawan  = Karyawan::count();
        $jumlahKriteria  = Kriteria::count();
        $jumlahPenilaian = Penilaian::where('periode', $periode)->count();

        $hasil = SawService::hitung($periode);

        return view('dashboard', compact(
            'jumlahKaryawan',
            'jumlahKriteria',
            'jumlahPenilaian',
            'hasil',
            'periode'
        ));
    }
}
