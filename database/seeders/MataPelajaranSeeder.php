<?php

namespace Database\Seeders;

use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        MataPelajaran::create([
            'kode_mapel' => 'MTK001',
            'nama_mapel' => 'Matematika',
            'deskripsi' => 'Pelajaran Matematika',
            'jam_mulai' => '07:00',
            'jam_selesai' => '09:30'
     ]);
        MataPelajaran::create([
            'kode_mapel' => 'BHS002',
            'nama_mapel' => 'Bahasa Indonesia',
            'deskripsi' => 'Pelajaran Bahasa Indonesia',
            'jam_mulai' => '10:00',
            'jam_selesai' => '12:30'
     ]);
        MataPelajaran::create([
            'kode_mapel' => 'IPA003',
            'nama_mapel' => 'Ilmu Pengetahuan Alam',
            'deskripsi' => 'Pelajaran Ilmu Pengetahuan Alam',
            'jam_mulai' => '13:00',
            'jam_selesai' => '15:30'
     ]);
        
    }
        
   
}