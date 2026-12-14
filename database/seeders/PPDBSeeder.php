<?php

namespace Database\Seeders;

use App\Models\Pendaftaran;
use GuzzleHttp\Promise\Create;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PPDBSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pendaftaran::create([
            'nomor_pendaftaran' => 'PPDB2024001',
            'nama_lengkap' => 'John Doe',
            'email' => 'johndoe@example.com',
            'password' => bcrypt('password'),
            'nisn' => '1234567890',
            'asal_sekolah' => 'SMPN 1 Jakarta',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta',
            'no_hp' => '081234567890',
            'foto' => 'foto_johndoe.jpg',
            'dokumen' => 'dokumen_johndoe.pdf',
            'status' => 'pending',
            'created_at' => now(),
            
        ]); 
    }
}
