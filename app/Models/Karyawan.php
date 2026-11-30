<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $fillable = [
        'kode_karyawan',
        'nama_karyawan',
        'jabatan',
        'alamat',
        'no_hp',
        'foto'
    ];

    public function penilaian()
{
    return $this->hasMany(Penilaian::class);
}
    public function ranking()
    {
        return $this->hasOne(HasilRanking::class);
    }
}