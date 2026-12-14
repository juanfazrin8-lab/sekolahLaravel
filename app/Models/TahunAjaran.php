<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;



class TahunAjaran extends Model
{
    protected $table = 'tahun_ajarans';
    protected $fillable = ['nama_tahun', 'status', 'semester'];

   public function siswakelas(): HasMany
    {
        return $this->hasMany(SiswaKelas::class, 'tahun_ajaran_id');
    }

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class, 'tahun_ajaran_id');
    }
}
