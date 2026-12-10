<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penilaian;
use App\Models\Karyawan;
use App\Models\Kriteria;
use App\Services\SawService;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $periode = SawService::periodeAktif($request->query('periode'));

        $karyawan = Karyawan::orderBy('nama_karyawan')->get();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        // Nilai per karyawan: [karyawan_id => [kriteria_id => nilai]]
        $nilai = Penilaian::where('periode', $periode)
            ->get()
            ->groupBy('karyawan_id')
            ->map(fn ($rows) => $rows->pluck('nilai', 'kriteria_id')->all());

        $jumlahNilai = Penilaian::where('periode', $periode)->count();

        return view(
            'penilaian.index',
            compact('karyawan', 'kriteria', 'nilai', 'jumlahNilai', 'periode')
        );
    }

    public function create(Request $request)
    {
        $karyawan = Karyawan::orderBy('nama_karyawan')->get();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();
        $periode  = SawService::periodeAktif($request->query('periode'));

        $karyawanTerpilih = $request->query('karyawan_id')
            ?: $karyawan->first()?->id;

        // Nilai yang sudah pernah diisi untuk karyawan + periode ini
        $nilai = [];

        if ($karyawanTerpilih) {
            $nilai = Penilaian::where('periode', $periode)
                ->where('karyawan_id', $karyawanTerpilih)
                ->pluck('nilai', 'kriteria_id')
                ->all();
        }

        return view(
            'penilaian.create',
            compact('karyawan', 'kriteria', 'periode', 'karyawanTerpilih', 'nilai')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'periode'     => 'required|date_format:Y-m',
            'nilai'       => 'required|array',
            'nilai.*'     => 'nullable|numeric',
        ]);

        $kriteriaValid = Kriteria::pluck('id')->all();
        $disimpan      = 0;

        foreach ($request->nilai as $kriteriaId => $nilai) {

            if ($nilai === null || $nilai === '' || ! in_array((int) $kriteriaId, $kriteriaValid)) {
                continue;
            }

            Penilaian::updateOrCreate(
                [
                    'karyawan_id' => $request->karyawan_id,
                    'kriteria_id' => $kriteriaId,
                    'periode'     => $request->periode,
                ],
                ['nilai' => $nilai]
            );

            $disimpan++;
        }

        return redirect()
            ->route('penilaian.index', ['periode' => $request->periode])
            ->with('success', "Penilaian berhasil disimpan ({$disimpan} kriteria).");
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
            'periode'     => 'required|date_format:Y-m',
            'nilai'       => 'required|numeric',
        ]);

        $penilaian = Penilaian::findOrFail($id);

        if ($this->sudahAda($request, $penilaian->id)) {
            return back()->withInput()->withErrors([
                'periode' => 'Penilaian karyawan ini untuk kriteria dan periode tersebut sudah ada.',
            ]);
        }

        $penilaian->update([
            'karyawan_id' => $request->karyawan_id,
            'kriteria_id' => $request->kriteria_id,
            'periode'     => $request->periode,
            'nilai'       => $request->nilai,
        ]);

        return redirect()
            ->route('penilaian.index', ['periode' => $penilaian->periode])
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $periode   = $penilaian->periode;

        $penilaian->delete();

        return redirect()
            ->route('penilaian.index', ['periode' => $periode])
            ->with('success', 'Data berhasil dihapus');
    }

    private function sudahAda(Request $request, ?int $kecualiId = null): bool
    {
        return Penilaian::where('karyawan_id', $request->karyawan_id)
            ->where('kriteria_id', $request->kriteria_id)
            ->where('periode', $request->periode)
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->exists();
    }
}
