<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bimbingan extends Model
{
    protected $fillable = [
        'mahasiswa_nim',
        'dosen_id',
        'supervisor_id',
        'status',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class , 'mahasiswa_nim', 'nim');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class , 'dosen_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class , 'supervisor_id');
    }
}
