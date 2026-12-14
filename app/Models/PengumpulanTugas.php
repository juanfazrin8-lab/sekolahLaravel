<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class PengumpulanTugas extends Model
{
    protected $table = 'pengumpulan_tugas';
    protected $fillable = ['tugass_id', 'siswa_id', 'file_jawaban', 'tanggal_kumpul', 'nilai', 'komentar'];

    

    public function tugas(): BelongsTo
    {
        return $this->belongsTo(Tugas::class, 'tugass_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }
}
