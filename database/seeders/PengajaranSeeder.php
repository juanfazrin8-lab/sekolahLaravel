<?php

namespace Database\Seeders;

use App\Models\Pengajaran;
use Illuminate\Database\Seeder;

class PengajaranSeeder extends Seeder
{
    public function run(): void
    {
        Pengajaran::create([
            'siswa_id'=> 1,
            'guru_id' => 1,
            'kelas_id' => 1,
            'mapel_id' => 1,
            'tahun_ajaran_id' => 1,
            'semester_id' => 1
        ]);
        Pengajaran::create([
            'siswa_id'=> 2,
            'guru_id' => 2,
            'kelas_id' => 2,
            'mapel_id' => 2,
            'tahun_ajaran_id' => 1,
            'semester_id' => 1
        ]);
        Pengajaran::create([
            'siswa_id'=> 3,
            'guru_id' => 3,
            'kelas_id' => 3,
            'mapel_id' => 3,
            'tahun_ajaran_id' => 1,
            'semester_id' => 1
        ]);
    }
}