<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    protected $fillable = [
        'mahasiswa_nim',
        'nilai_mitra',
        'detail_nilai_mitra',
        'nilai_dosen',
        'detail_nilai_dosen',
        'nilai_akhir',
        'file_path',
    ];

    protected $casts = [
        'nilai_mitra' => 'decimal:2',
        'detail_nilai_mitra' => 'array',
        'nilai_dosen' => 'decimal:2',
        'detail_nilai_dosen' => 'array',
        'nilai_akhir' => 'decimal:2',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class , 'mahasiswa_nim', 'nim');
    }
}
