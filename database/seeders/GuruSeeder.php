<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run(): void
    {

     $users = User::where('role', 'guru')->get();
        Guru::create([
            'user_id' => $users->first()->id,
            'nip' => '19890001',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Bandung',    
            'tanggal_lahir' => '1989-01-01',
            'no_hp' => '08123456789',
            'alamat' => 'Bandung',
            'pendidikan' => 'S1 Pendidikan',
            'status' => 'aktif'
        ]);
        Guru::create([
            'user_id' => $users->skip(1)->first()->id,
            'nip' => '19890002',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1989-02-02',
            'no_hp' => '08123456789',
            'alamat' => 'Bandung',
            'pendidikan' => 'S1 Pendidikan',
            'status' => 'aktif'
        ]);
          
        Guru::create([
            'user_id' => $users->skip(2)->first()->id,
            'nip' => '19890003',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Surabaya',
            'tanggal_lahir' => '1989-03-03',
            'no_hp' => '08123456789',
            'alamat' => 'Bandung',
            'pendidikan' => 'S1 Pendidikan',
            'status' => 'aktif'
        ]);
          
    }
}