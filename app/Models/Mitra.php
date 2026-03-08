<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mitra extends Model
{
    protected $fillable = [
        'user_id',
        'nama_perusahaan',
        'nama_pic',
        'jabatan_pic',
        'email_pic',
        'telepon_pic',
        'website',
        'bidang_usaha',
        'deskripsi',
        'alamat',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lowongans(): HasMany
    {
        return $this->hasMany(Lowongan::class);
    }
}
