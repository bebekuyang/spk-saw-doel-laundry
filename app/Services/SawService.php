<?php

namespace App\Services;

use App\Models\HasilRanking;
use App\Models\Karyawan;
use App\Models\Kriteria;
use App\Models\Penilaian;

class SawService
{
    public const FORMAT_PERIODE = 'Y-m';

    /**
     * Validasi periode (YYYY-MM). Kalau kosong/tidak valid, pakai bulan berjalan.
     */
    public static function periodeAktif(?string $periode = null): string
    {
        if ($periode && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            return $periode;
        }

        return now()->format(self::FORMAT_PERIODE);
    }

    /**
     * Daftar periode yang punya data (penilaian/ranking) + bulan berjalan.
     */
    public static function daftarPeriode(): array
    {
        return Penilaian::query()->distinct()->pluck('periode')
            ->merge(HasilRanking::query()->distinct()->pluck('periode'))
            ->push(now()->format(self::FORMAT_PERIODE))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }

    /**
     * Label periode, contoh: "Desember 2026".
     */
    public static function labelPeriode(string $periode): string
    {
        return \Carbon\Carbon::createFromFormat(self::FORMAT_PERIODE, $periode)
            ->locale('id')
            ->translatedFormat('F Y');
    }

    /**
     * Hitung nilai preferensi (Vi) SAW untuk semua karyawan.
     * Satu-satunya tempat perhitungan SAW: dipakai Dashboard, Ranking, dan Laporan.
     *
     * rij = xij / max(xij)   (benefit)   |   rij = min(xij) / xij   (cost)
     * Vi  = sum(wj * rij)    dengan wj = bobot / total bobot
     */
    public static function hitung(?string $periode = null): array
    {
        $periode    = self::periodeAktif($periode);
        $karyawan   = Karyawan::all();
        $kriteria   = Kriteria::all();
        $penilaian  = Penilaian::where('periode', $periode)->get()->groupBy('kriteria_id');
        $totalBobot = (float) $kriteria->sum('bobot');

        $hasil = [];

        foreach ($karyawan as $k) {

            $total = 0;

            foreach ($kriteria as $kr) {

                $kolom = $penilaian->get($kr->id, collect());
                $baris = $kolom->firstWhere('karyawan_id', $k->id);
                $nilai = $baris ? (float) $baris->nilai : 0;

                if ($kr->atribut == 'benefit') {
                    $max = (float) $kolom->max('nilai');
                    $r   = $max > 0 ? $nilai / $max : 0;
                } else {
                    $min = (float) $kolom->min('nilai');
                    $r   = $nilai > 0 ? $min / $nilai : 0;
                }

                $bobot  = $totalBobot > 0 ? ((float) $kr->bobot) / $totalBobot : 0;
                $total += $r * $bobot;
            }

            $hasil[] = [
                'id'    => $k->id,
                'nama'  => $k->nama_karyawan,
                'nilai' => round($total, 4),
            ];
        }

        usort($hasil, function ($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        return $hasil;
    }

    /**
     * Rincian langkah SAW (matriks keputusan, normalisasi, preferensi)
     * untuk ditampilkan di halaman Perhitungan.
     */
    public static function detail(?string $periode = null): array
    {
        $periode    = self::periodeAktif($periode);
        $karyawan   = Karyawan::orderBy('id')->get();
        $kriteria   = Kriteria::orderBy('id')->get();
        $penilaian  = Penilaian::where('periode', $periode)->get();
        $totalBobot = (float) $kriteria->sum('bobot');

        // Matriks keputusan X[karyawan_id][kriteria_id]
        $x = [];
        foreach ($penilaian as $p) {
            $x[$p->karyawan_id][$p->kriteria_id] = (float) $p->nilai;
        }

        // Nilai maksimum dan minimum tiap kriteria
        $maks = [];
        $min  = [];
        foreach ($kriteria as $kr) {
            $kolom = $penilaian->where('kriteria_id', $kr->id)
                ->pluck('nilai')
                ->map(fn ($v) => (float) $v);

            $maks[$kr->id] = $kolom->max() ?? 0;
            $min[$kr->id]  = $kolom->min() ?? 0;
        }

        // Normalisasi R[karyawan_id][kriteria_id] dan nilai preferensi
        $r = [];
        $v = [];
        foreach ($karyawan as $k) {

            $total = 0;

            foreach ($kriteria as $kr) {

                $nilai = $x[$k->id][$kr->id] ?? 0;

                if ($kr->atribut == 'benefit') {
                    $norm = $maks[$kr->id] > 0 ? $nilai / $maks[$kr->id] : 0;
                } else {
                    $norm = $nilai > 0 ? $min[$kr->id] / $nilai : 0;
                }

                $bobot = $totalBobot > 0 ? ((float) $kr->bobot) / $totalBobot : 0;

                $r[$k->id][$kr->id] = $norm;
                $total += $norm * $bobot;
            }

            $v[$k->id] = $total;
        }

        // Urutkan ranking dari nilai tertinggi
        $ranking = [];
        foreach ($karyawan as $k) {
            $ranking[] = [
                'id'    => $k->id,
                'nama'  => $k->nama_karyawan,
                'nilai' => round($v[$k->id], 4),
            ];
        }

        usort($ranking, function ($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        return compact(
            'karyawan',
            'kriteria',
            'totalBobot',
            'x',
            'maks',
            'min',
            'r',
            'ranking',
            'periode'
        );
    }

    /**
     * Tulis hasil hitung ke tabel hasil_rankings supaya halaman Ranking
     * selalu sama dengan Dashboard dan Laporan. Hanya periode yang dipilih
     * yang ditimpa, periode lain tetap aman.
     */
    public static function sinkron(?string $periode = null): void
    {
        $periode = self::periodeAktif($periode);
        $hasil   = self::hitung($periode);

        HasilRanking::where('periode', $periode)->delete();

        foreach ($hasil as $h) {
            HasilRanking::create([
                'nama'        => $h['nama'],
                'periode'     => $periode,
                'hasil_akhir' => $h['nilai'],
            ]);
        }
    }
}