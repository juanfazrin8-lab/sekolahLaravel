<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajarans';
    protected $fillable = [
        'kode_mapel',
        'nama_mapel', 
        'deskripsi',
         'jam_mulai', 
         'jam_selesai'];

   public function pengajarans(): HasMany
    {
        return $this->hasMany(Pengajaran::class, 'mapel_id');
    }

}