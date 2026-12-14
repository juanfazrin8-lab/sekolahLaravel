<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class Pendaftaran extends Model
{
    protected $table = 'pendaftarans';
    protected $fillable = [
        'nama_lengkap', 'email', 'password', 'nisn', 'asal_sekolah',
        'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat',
        'no_hp', 'foto', 'dokumen', 'status','created_at'
    ];

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'diterima' => 'emerald',
            'pending' => 'amber',
            'ditolak' => 'red',
            default => 'gray',
        };
    }
}
