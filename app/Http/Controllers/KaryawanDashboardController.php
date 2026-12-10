<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\HasilRanking;
use App\Models\Karyawan;
use App\Services\SawService;

class KaryawanDashboardController extends Controller
{
    public function index(Request $request)
    {
        $periode = SawService::periodeAktif($request->query('periode'));
        $user    = Auth::user();

        // Ambil ranking periode ini, urutkan dari nilai tertinggi
        $semuaHasil = HasilRanking::where('periode', $periode)
            ->orderBy('hasil_akhir', 'desc')
            ->get();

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

        // Ambil detail penilaian per kriteria untuk karyawan ini pada periode terpilih
        $penilaian = collect();

        if ($karyawan) {
            $penilaian = $karyawan->penilaian()
                ->where('periode', $periode)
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
            'periode'   => $periode,
        ]);
    }
}
