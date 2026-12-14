<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
         $users = User::where('role', 'siswa')->get();

        
        Siswa::create([
            'user_id' => $users->first()->id,
            'nis' => '20260001',
            'nisn' => '1234567890',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Garut',
            'tanggal_lahir' => '2010-01-01',
            'agama' => 'Islam',
            'alamat' => 'Garut',
            'no_hp' => '081111111111',
            'status' => 'aktif'
        ]);
        Siswa::create([
            'user_id' => $users->skip(1)->first()->id,
            'nis' => '20260002',
            'nisn' => '1234567891',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2010-01-01',
            'agama' => 'Islam',
            'alamat' => 'Garut',
            'no_hp' => '081111111111',
            'status' => 'aktif'
        ]);
        Siswa::create([
            'user_id' => $users->skip(2)->first()->id,
            'nis' => '20260003',
            'nisn' => '1234567892',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Garut',
            'tanggal_lahir' => '2010-01-01',
            'agama' => 'Islam',
            'alamat' => 'Garut',
            'no_hp' => '081111111111',
            'status' => 'aktif'
        ]);
        
        
    }
}