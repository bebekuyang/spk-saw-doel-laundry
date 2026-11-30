<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\HasilRanking;
use App\Models\Karyawan;

class KaryawanDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil semua ranking, urutkan dari nilai tertinggi
        $semuaHasil = HasilRanking::orderBy('hasil_akhir', 'desc')->get();

        $ranking = '-';
        $total = 0;

        foreach ($semuaHasil as $index => $item) {
            if (strtolower($item->nama) == strtolower($user->name)) {
                $ranking = $index + 1;
                $total = $item->hasil_akhir;
                break;
            }
        }

        // Cari data karyawan berdasarkan nama user yang login
        $karyawan = Karyawan::where('nama_karyawan', $user->name)->first();

        // Ambil detail penilaian per kriteria untuk karyawan ini
        $penilaian = collect();

        if ($karyawan) {
            $penilaian = $karyawan->penilaian()
                ->with('kriteria')
                ->get()
                ->map(function ($item) {
                    return [
                        'kriteria' => $item->kriteria->nama_kriteria,
                        'nilai'    => $item->nilai,
                    ];
                });
        }

        return view('karyawan.dashboard', [
            'ranking'   => $ranking,
            'total'     => $total,
            'penilaian' => $penilaian,
        ]);
    }
}