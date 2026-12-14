<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $table = 'jadwals';
    protected $fillable = ['pengajaran_id', 'hari', 'jam_mulai', 'jam_selesai', 'ruang'];

    public function pengajaran(): BelongsTo
    {
        return $this->belongsTo(Pengajaran::class);
    }

    
}