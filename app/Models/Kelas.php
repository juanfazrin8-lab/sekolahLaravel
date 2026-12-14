<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Kelas extends Model
{
    protected $table = 'kelass';
    protected $fillable = [
        'nama_kelas', 'tingkat', 'wali_kelas_id', 'kapasitas', 'tahun_ajaran_id'
    ];

   public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    public function siswakelas(): HasMany
    {
        return $this->hasMany(SiswaKelas::class, 'kelas_id');
    }
    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function siswa(): BelongsToMany
    {
        return $this->belongsToMany(Siswa::class, 'siswa_kelas', 'kelas_id', 'siswa_id')
                    ->withPivot('tahun_ajaran_id')
                    ->withTimestamps();
    }

    public function pengajarans(): HasMany
    {
        return $this->hasMany(Pengajaran::class, 'kelas_id');
    }
}
