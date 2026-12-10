<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PerhitunganController;
use App\Http\Controllers\SawController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanDashboardController;

Route::get('/', function () {

    return view('welcome');

});


// ======================
// ADMIN
// ======================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    Route::resource(
        'karyawan',
        KaryawanController::class
    );

    Route::resource(
        'kriteria',
        KriteriaController::class
    );

    Route::resource(
        'penilaian',
        PenilaianController::class
    );

    Route::get(
        '/perhitungan',
        [PerhitunganController::class, 'index']
    )->name('perhitungan');

    Route::resource(
        'ranking',
        SawController::class
    )->only(['index']);

    Route::get(
        '/laporan',
        [LaporanController::class, 'index']
    );

});


// ======================
// KARYAWAN
// ======================

Route::middleware(['auth', 'role:karyawan'])->group(function () {

    Route::get(
        '/dashboard-karyawan',
        [KaryawanDashboardController::class, 'index']
    );

    Route::get('/ranking-karyawan', function (\Illuminate\Http\Request $request) {

        $user = Auth::user();

        $periode = \App\Services\SawService::periodeAktif($request->query('periode'));

        // Pastikan ranking selalu sama dengan hasil hitung SAW terbaru
        \App\Services\SawService::sinkron($periode);

        // Ambil semua ranking periode ini
        $hasil = \App\Models\HasilRanking::where('periode', $periode)
            ->orderBy('hasil_akhir', 'desc')
            ->get();

        $rankingSaya = null;

        // Cari ranking user login
        foreach ($hasil as $index => $item) {

            if (
                strtolower($item->nama)
                ==
                strtolower($user->name)
            ) {

                // Tambahkan ranking otomatis
                $item->ranking = $index + 1;

                $rankingSaya = $item;

                break;
            }
        }

        return view(
            'karyawan.ranking',
            ['hasil' => $rankingSaya, 'periode' => $periode]
        );

    });

    Route::get('/profil-karyawan', function () {

        $karyawan = \App\Models\Karyawan::where(
            'nama_karyawan',
            Auth::user()->name
        )->first();

        return view('karyawan.profil', compact('karyawan'));

    });

});


// ======================
// PROFIL (semua user yang login)
// ======================

Route::post(
    '/update-profil',
    [ProfileController::class, 'updateProfil']
)->middleware('auth');


require __DIR__.'/auth.php';