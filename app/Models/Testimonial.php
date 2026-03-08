<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'nama',
        'nim',
        'perusahaan_magang',
        'posisi',
        'kutipan',
        'foto_path',
        'angkatan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
