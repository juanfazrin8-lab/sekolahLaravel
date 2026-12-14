<?php

namespace App\Models;

use App\Models\Pengajaran;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Tugas extends Model
{
    protected $table = 'tugass';
    protected $fillable = ['pengajaran_id', 'judul', 'deskripsi', 'file', 'deadline', 'status'];

   public function pengajaran(): BelongsTo
    {
        return $this->belongsTo(Pengajaran::class);
    }

    public function pengumpulanTugas(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class, 'tugass_id');
    }
}
