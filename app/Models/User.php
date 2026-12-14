<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Admin;
use App\Models\Guru;
use App\Models\Siswa;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'photo', 'status'
    ];

    protected $hidden = ['password', 'remember_token'];

    // Relasi ke Guru (One-to-One)
    public function guru()
    {
        return $this->hasOne(Guru::class);
    }

    // Relasi ke Siswa (One-to-One)
    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }
    public function admin()
    {
        return $this->hasOne(Admin::class);
    }
}