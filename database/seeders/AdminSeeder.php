<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
   {
        Admin::create([
            'user_id' => 1,
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta'
        ]);
        Admin::create([
            'user_id' => 2,
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta'
        ]);
        Admin::create([
            'user_id' => 3,
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta'
        ]);
        Admin::create([
            'user_id' => 4,
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta'
        ]);
        Admin::create([
            'user_id' => 5,
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta'
        ]);
        Admin::create([
            'user_id' => 6,
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta'
        ]);
   }
}
