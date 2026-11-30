<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasilRanking;
use App\Models\Karyawan;
use App\Models\Kriteria;
use App\Models\Penilaian;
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

    public function edit($id)
    {
        $hasil = HasilRanking::findOrFail($id);

        return view(
            'ranking.edit',
            compact('hasil')
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'hasil_akhir' => 'required|numeric',
        ]);

        $hasil = HasilRanking::findOrFail($id);

        $hasil->update([
            'nama' => $request->nama,
            'hasil_akhir' => $request->hasil_akhir,
        ]);

        return redirect()
            ->route('ranking.index')
            ->with(
                'success',
                'Ranking berhasil diupdate'
            );
    }

    public function destroy($id)
    {
        $hasil = HasilRanking::findOrFail($id);

        $hasil->delete();

        return redirect()
            ->route('ranking.index')
            ->with(
                'success',
                'Ranking berhasil dihapus'
            );
    }
}