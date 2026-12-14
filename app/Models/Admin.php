<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admins';
    protected $fillable = ['user_id',  'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'no_hp', 'alamat'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
