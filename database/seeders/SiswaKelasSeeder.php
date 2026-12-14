<?php

namespace Database\Seeders;

use App\Models\SiswaKelas;
use Illuminate\Database\Seeder;

class SiswaKelasSeeder extends Seeder
{
    public function run(): void
    {
        SiswaKelas::create([
            'siswa_id' => 1,
            'kelas_id' => 1,
            'tahun_ajaran_id' => 1
        ]);
       
        SiswaKelas::create([
            'siswa_id' => 2,
            'kelas_id' => 2,
            'tahun_ajaran_id' => 1
        ]);
        SiswaKelas::create([
            'siswa_id' => 3,
            'kelas_id' => 3,
            'tahun_ajaran_id' => 1
        ]); 
    }
}