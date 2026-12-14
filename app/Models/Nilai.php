<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class Nilai extends Model
{
    protected $table = 'nilais';
    protected $fillable = ['pengajaran_id', 'siswa_id', 'tugas', 'uts', 'uas', 'nilai_akhir'];

    
    public function pengajaran(): BelongsTo
    {
        return $this->belongsTo(Pengajaran::class);
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

     public function getGradeAttribute()
    {
        return match (true) {
            $this->nilai_akhir >= 90 => 'A',
            $this->nilai_akhir >= 80 => 'B',
            $this->nilai_akhir >= 70 => 'C',
            $this->nilai_akhir >= 60 => 'D',
        default => 'E',
        };
    }
    public function getStatusAttribute()
{
    return match (true) {
        $this->nilai_akhir >= 80 => 'tuntas',
        $this->nilai_akhir >= 70 => 'biasaaja',
        $this->nilai_akhir >= 60 => 'tidak_tuntas',
        default => 'gagal',
    };
}
}
