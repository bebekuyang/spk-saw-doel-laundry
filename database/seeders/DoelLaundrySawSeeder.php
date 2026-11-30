<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\HasilRanking;

class DoelLaundrySawSeeder extends Seeder
{
    public function run(): void
    {
        // ======================
        // 1. KOSONGKAN DATA LAMA
        // ======================
        // Urutan penting: hapus child dulu sebelum parent (foreign key)
        Penilaian::query()->delete();
        HasilRanking::query()->delete();
        Karyawan::query()->delete();
        Kriteria::query()->delete();

        // ======================
        // 2. KRITERIA (4 kriteria dari data SAW.xlsx)
        // ======================
        $kriteriaList = [
            ['kode_kriteria' => 'C1', 'nama_kriteria' => 'Kedisiplinan',    'bobot' => 30, 'atribut' => 'benefit'],
            ['kode_kriteria' => 'C2', 'nama_kriteria' => 'Kualitas Cucian', 'bobot' => 30, 'atribut' => 'benefit'],
            ['kode_kriteria' => 'C3', 'nama_kriteria' => 'Ketepatan Waktu', 'bobot' => 20, 'atribut' => 'benefit'],
            ['kode_kriteria' => 'C4', 'nama_kriteria' => 'Sikap',           'bobot' => 20, 'atribut' => 'benefit'],
        ];

        $kriteriaMap = []; // kode => id

        foreach ($kriteriaList as $k) {
            $kriteria = Kriteria::create($k);
            $kriteriaMap[$k['kode_kriteria']] = $kriteria->id;
        }

        // ======================
        // 3. KARYAWAN + NILAI MENTAH (dari Matriks Keputusan X)
        // ======================
        $data = [
            // kode, nama,    C1, C2, C3, C4
            ['A1', 'Andi',  21, 80, 90, 85],
            ['A2', 'Budi',  23, 85, 80, 90],
            ['A3', 'Citra', 20, 95, 85, 75],
            ['A4', 'Dedi',  24, 75, 85, 80],
            ['A5', 'Eka',   24, 90, 75, 85],
            ['A6', 'Gita',  22, 85, 95, 90],
            ['A7', 'Fara',  23, 80, 90, 95],
        ];

        $karyawanMap = []; // kode => Karyawan model

        foreach ($data as $row) {
            [$kode, $nama, $c1, $c2, $c3, $c4] = $row;

            $karyawan = Karyawan::create([
                'kode_karyawan' => $kode,
                'nama_karyawan' => $nama,
                'jabatan'       => 'Staff Laundry',
                'alamat'        => '-',
                'no_hp'         => '-',
            ]);

            $karyawanMap[$kode] = $karyawan;

            Penilaian::create(['karyawan_id' => $karyawan->id, 'kriteria_id' => $kriteriaMap['C1'], 'nilai' => $c1]);
            Penilaian::create(['karyawan_id' => $karyawan->id, 'kriteria_id' => $kriteriaMap['C2'], 'nilai' => $c2]);
            Penilaian::create(['karyawan_id' => $karyawan->id, 'kriteria_id' => $kriteriaMap['C3'], 'nilai' => $c3]);
            Penilaian::create(['karyawan_id' => $karyawan->id, 'kriteria_id' => $kriteriaMap['C4'], 'nilai' => $c4]);
        }

        // ======================
        // 4. HASIL RANKING (Vi) — sudah dihitung manual di Excel
        // ======================
        $hasilRanking = [
            ['Andi',  0.88355263157894737],
            ['Budi',  0.91381578947368425],
            ['Citra', 0.88684210526315799],
            ['Dedi',  0.88421052631578945],
            ['Eka',   0.92105263157894746],
            ['Gita',  0.93289473684210533], // Karyawan Terbaik (Ranking 1)
            ['Fara',  0.92960526315789482],
        ];

        foreach ($hasilRanking as [$nama, $nilai]) {
            HasilRanking::create([
                'nama'        => $nama,
                'hasil_akhir' => $nilai,
            ]);
        }
    }
}