<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Balasan_Diskusi extends Model



{
    protected $table = 'balasan_diskusis';
    protected $fillable = ['diskusi_id', 'user_id', 'pesan'];

   
}
