<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Diskusi extends Model
{
    protected $table = 'diskusis';
    protected $fillable = ['pengajaran_id', 'user_id', 'pesan'];

   
}
