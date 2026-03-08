<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AspekPenilaian extends Model
{
    protected $fillable = [
        'tipe_penilai',
        'nama_aspek',
        'deskripsi',
        'bobot',
    ];
}
