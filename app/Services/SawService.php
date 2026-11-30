<?php

namespace App\Services;

use App\Models\HasilRanking;
use App\Models\Karyawan;
use App\Models\Kriteria;
use App\Models\Penilaian;

class SawService
{
    /**
     * Hitung nilai preferensi (Vi) SAW untuk semua karyawan.
     * Satu-satunya tempat perhitungan SAW: dipakai Dashboard, Ranking, dan Laporan.
     *
     * rij = xij / max(xij)   (benefit)   |   rij = min(xij) / xij   (cost)
     * Vi  = sum(wj * rij)    dengan wj = bobot / total bobot
     */
    public static function hitung(): array
    {
        $karyawan   = Karyawan::all();
        $kriteria   = Kriteria::all();
        $penilaian  = Penilaian::all()->groupBy('kriteria_id');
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
     * Tulis hasil hitung ke tabel hasil_rankings supaya halaman Ranking
     * selalu sama dengan Dashboard dan Laporan.
     */
    public static function sinkron(): void
    {
        $hasil = self::hitung();

        HasilRanking::query()->delete();

        foreach ($hasil as $h) {
            HasilRanking::create([
                'nama'        => $h['nama'],
                'hasil_akhir' => $h['nilai'],
            ]);
        }
    }
}