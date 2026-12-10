<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilRanking extends Model
{
    use HasFactory;

    protected $fillable = [

        'nama',
        'periode',
        'hasil_akhir'

    ];

    protected static function booted(): void
    {
        static::creating(function (HasilRanking $ranking) {
            if (empty($ranking->periode)) {
                $ranking->periode = now()->format('Y-m');
            }
        });
    }
}