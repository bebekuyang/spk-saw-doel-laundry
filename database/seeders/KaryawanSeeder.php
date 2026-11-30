<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Karyawan::create([
            'kode_karyawan' => 'K001',
            'nama_karyawan' => 'Budi',
            'jabatan' => 'Kasir',
            'alamat' => 'Jakarta',
            'no_hp' => '08123456789',
            'foto' => null
        ]);

        Karyawan::create([
            'kode_karyawan' => 'K002',
            'nama_karyawan' => 'Andi',
            'jabatan' => 'Admin',
            'alamat' => 'Bekasi',
            'no_hp' => '08987654321',
            'foto' => null
        ]);
    }
}