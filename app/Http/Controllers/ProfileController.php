<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function updateProfil(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Cari data karyawan milik user ini (dicocokkan dari nama lama)
        $karyawan = Karyawan::where('nama_karyawan', $user->name)->first();

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        if ($karyawan) {

            $foto = $karyawan->foto;

            if ($request->hasFile('foto')) {

                if ($karyawan->foto) {
                    Storage::disk('public')->delete($karyawan->foto);
                }

                $foto = $request->file('foto')
                    ->store('foto-karyawan', 'public');
            }

            $karyawan->update([
                'nama_karyawan' => $request->name,
                'foto'          => $foto,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Profil berhasil diupdate');
    }
}
