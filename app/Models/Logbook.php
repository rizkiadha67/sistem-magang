<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Logbook extends Model
{
    protected $fillable = [
        'mahasiswa_nim',
        'tanggal',
        'aktivitas',
        'komentar_supervisor',
        'bukti_path',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class , 'mahasiswa_nim', 'nim');
    }
}
