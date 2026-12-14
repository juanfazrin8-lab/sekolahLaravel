<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Pengajaran extends Model
{
    protected $table = 'pengajarans';
    protected $fillable = [
        'guru_id', 'kelas_id', 'mapel_id', 'tahun_ajaran_id', 'semester_id', 'siswa_id',
    ];

   public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'pengajaran_id');
    }

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class, 'pengajaran_id');
    }   
    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'pengajaran_id');
    }   

    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class);
    }

    public function materi(): HasMany
    {
        return $this->hasMany(Materi::class, 'pengajaran_id');
    }
    
    public function pengumumans(): HasMany
    {
        return $this->hasMany(Pengumuman::class, 'pengajaran_id');
    }
}
