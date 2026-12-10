<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@doellaundry.com']);

        $admin->name = 'Admin';
        $admin->role = 'admin';

        // Password hanya diisi saat akun baru dibuat, jadi kalau sudah diganti
        // lewat aplikasi atau tinker, seeder tidak menimpanya.
        if (! $admin->exists) {
            $admin->password = 'admindoel123'; // otomatis di-hash oleh cast 'hashed'
        }

        $admin->save();
    }
}