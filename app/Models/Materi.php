<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class Materi extends Model
{
    protected $table = 'materis';
    protected $fillable = ['pengajaran_id', 'judul', 'deskripsi', 'file'];

    public function pengajaran(): BelongsTo
    {
        return $this->belongsTo(Pengajaran::class);
    }
}