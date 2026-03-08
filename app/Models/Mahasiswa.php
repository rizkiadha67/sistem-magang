<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Mahasiswa extends Model
{
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'nim',
        'prodi',
        'ipk',
        'semester',
        'cv_path',
        'portofolio_path',
        'is_validated',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat_domisili',
        'no_telp',
        'linkedin_url',
        'github_url',
        'website_url',
        'tentang_saya',
        'keterampilan',
        'pengalaman_kerja',
        'pendidikan_formal',
        'sertifikasi',
    ];

    protected $casts = [
        'is_validated' => 'boolean',
        'ipk' => 'decimal:2',
        'tanggal_lahir' => 'date',
        'keterampilan' => 'json',
        'pengalaman_kerja' => 'json',
        'pendidikan_formal' => 'json',
        'sertifikasi' => 'json',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lamarans(): HasMany
    {
        return $this->hasMany(Lamaran::class, 'mahasiswa_nim', 'nim');
    }

    public function bimbingans(): HasMany
    {
        return $this->hasMany(Bimbingan::class, 'mahasiswa_nim', 'nim');
    }

    public function bimbingan_latest(): HasOne
    {
        return $this->hasOne(Bimbingan::class, 'mahasiswa_nim', 'nim')->latestOfMany();
    }

    public function logbooks(): HasMany
    {
        return $this->hasMany(Logbook::class, 'mahasiswa_nim', 'nim');
    }

    public function penilaian(): HasOne
    {
        return $this->hasOne(Penilaian::class, 'mahasiswa_nim', 'nim');
    }
}
