<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $fillable = [
        'karyawan_id',
        'kriteria_id',
        'periode',
        'nilai'
    ];

    protected static function booted(): void
    {
        static::creating(function (Penilaian $penilaian) {
            if (empty($penilaian->periode)) {
                $penilaian->periode = now()->format('Y-m');
            }
        });
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}