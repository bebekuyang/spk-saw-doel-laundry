<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function updateProfil(Request $request)
    {
        $user = auth()->user();

        $aturan = [
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ];

        // Nama karyawan dikunci karena peringkat dicocokkan lewat nama.
        if ($user->role !== 'karyawan') {
            $aturan['name'] = ['required', 'string', 'max:255'];
        }

        $data = $request->validate($aturan);

        $user->update($data);

        return redirect()->back()
            ->with('success', 'Profil berhasil diperbarui');
    }
}