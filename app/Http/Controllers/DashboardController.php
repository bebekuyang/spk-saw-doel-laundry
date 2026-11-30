<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Services\SawService;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahKaryawan  = Karyawan::count();
        $jumlahKriteria  = Kriteria::count();
        $jumlahPenilaian = Penilaian::count();

        $hasil = SawService::hitung();

        return view('dashboard', compact(
            'jumlahKaryawan',
            'jumlahKriteria',
            'jumlahPenilaian',
            'hasil'
        ));
    }
}