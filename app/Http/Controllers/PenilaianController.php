<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penilaian;
use App\Models\Karyawan;
use App\Models\Kriteria;

class PenilaianController extends Controller
{
    public function index()
    {
        $penilaian = Penilaian::all();

        return view('penilaian.index', compact('penilaian'));
    }

    public function create()
    {
        $karyawan = Karyawan::all();
        $kriteria = Kriteria::all();

        return view(
            'penilaian.create',
            compact('karyawan', 'kriteria')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required',
            'kriteria_id' => 'required',
            'nilai' => 'required|numeric',
        ]);

        Penilaian::create([
            'karyawan_id' => $request->karyawan_id,
            'kriteria_id' => $request->kriteria_id,
            'nilai' => $request->nilai,
        ]);

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $penilaian = Penilaian::findOrFail($id);

        $karyawan = Karyawan::all();
        $kriteria = Kriteria::all();

        return view(
            'penilaian.edit',
            compact(
                'penilaian',
                'karyawan',
                'kriteria'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'karyawan_id' => 'required',
            'kriteria_id' => 'required',
            'nilai' => 'required|numeric',
        ]);

        $penilaian = Penilaian::findOrFail($id);

        $penilaian->update([
            'karyawan_id' => $request->karyawan_id,
            'kriteria_id' => $request->kriteria_id,
            'nilai' => $request->nilai,
        ]);

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $penilaian = Penilaian::findOrFail($id);

        $penilaian->delete();

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
