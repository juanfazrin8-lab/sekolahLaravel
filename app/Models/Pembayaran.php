<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class Pembayaran extends Model
{
    protected $table = 'pembayarans';
    protected $fillable = [
        'siswa_id', 'jenis_pembayaran', 'bulan', 'tahun', 
        'jumlah', 'tanggal_bayar', 'status', 'bukti'
    ];

    public function siswa(): BelongsTo 
    {
        return $this->BelongsTo(Siswa::class);
    }
   
}
