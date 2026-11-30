<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DoelLaundryUserSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar karyawan yang akan dibuatkan akun login
        // Nama HARUS sama persis dengan kolom 'nama_karyawan' di tabel karyawans
        $karyawanList = [
            'Andi',
            'Budi',
            'Citra',
            'Dedi',
            'Eka',
            'Gita',
            'Fara',
        ];

        foreach ($karyawanList as $nama) {

            $email = strtolower($nama) . '@doellaundry.com';

            User::updateOrCreate(
                ['email' => $email], // cari berdasarkan email, biar tidak duplikat kalau dijalankan ulang
                [
                    'name'     => $nama,
                    'password' => Hash::make('password123'), // password default, bisa diganti nanti
                    'role'     => 'karyawan',
                ]
            );
        }
    }
}