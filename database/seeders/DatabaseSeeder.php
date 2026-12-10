<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            DoelLaundrySawSeeder::class,   // kriteria, karyawan, penilaian, ranking
            DoelLaundryUserSeeder::class,  // akun login karyawan
            AdminSeeder::class,            // akun admin
        ]);
    }
}