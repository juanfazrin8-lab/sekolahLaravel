<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Siswa extends Model
{
    protected $table = 'siswas';
    protected $fillable = [
        'user_id', 'nis', 'nisn', 'jenis_kelamin', 'tempat_lahir',
        'tanggal_lahir', 'agama', 'alamat', 'no_hp', 'foto', 'status'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function siswakelas(): HasMany
    {
        return $this->hasMany(SiswaKelas::class, 'siswa_id');
    }
    public function kelas(): belongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'siswa_kelas', 'siswa_id', 'kelas_id')
                    ->withPivot('tahun_ajaran_id')
                    ->withTimestamps();
    }

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }

    public function pengumpulanTugas(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class, 'siswa_id');
    }
   
   
}
