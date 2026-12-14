<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengumuman extends Model
{
    /**
     * Nama tabel yang terkait dengan model.
     * Kita set secara eksplisit karena Laravel terkadang bingung 
     * dengan pluralisasi kata bahasa Indonesia.
     */
    protected $table = 'pengumumans';

    protected $fillable = [
        'pengajaran_id',
        'judul',
        'isi',
        'status',
        'prioritas',
    ];

    public function pengajaran(): BelongsTo
    {
        return $this->belongsTo(Pengajaran::class);
    }
   
}