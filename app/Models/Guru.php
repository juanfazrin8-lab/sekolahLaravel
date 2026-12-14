<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Guru extends Model
{
    protected $table = 'gurus'; // Sesuaikan nama tabel jika jamak tidak standar
    protected $fillable = [
        'user_id', 'nip', 'jenis_kelamin', 'tempat_lahir', 
        'tanggal_lahir', 'no_hp', 'alamat', 'pendidikan', 'status'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pengajarans(): HasMany
    {
        return $this->hasMany(Pengajaran::class);
    }
}

