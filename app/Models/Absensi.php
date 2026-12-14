<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $table = 'absensis';
    protected $fillable = ['pengajaran_id', 'siswa_id', 'tanggal', 'status', 'keterangan'];

    public function pengajaran(): BelongsTo
    {
        return $this->belongsTo(Pengajaran::class, 'pengajaran_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function getStatusClassAttribute()
    {
        return match ($this->status) {
            'hadir' => 'bg-emerald-50 text-emerald-700',
            'sakit' => 'bg-blue-50 text-blue-700',
            'izin' => 'bg-yellow-50 text-yellow-700',
            'alpha' => 'bg-red-50 text-red-700',
            default => 'bg-gray-50 text-gray-700',
        };
    }
}
