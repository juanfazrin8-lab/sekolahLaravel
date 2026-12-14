<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semester extends Model


{
    protected $fillable = [
        'nama',
        'status',
    ];

    // Opsional: Jika Anda ingin memastikan data selalu string (meskipun di DB enum)
    protected $casts = [
        'nama' => 'string',
        'status' => 'string',
    ];

    /**
     * Relasi ke Pengajaran
     * Satu Semester bisa memiliki banyak Pengajaran (di berbagai kelas/mapel)
     */
  
}