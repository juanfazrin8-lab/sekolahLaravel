<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        Kelas::create([
            'nama_kelas' => 'X-A',
            'tingkat' => '10',
            'wali_kelas_id' => 1,
            'kapasitas' => 30,
            'tahun_ajaran_id' => 1
        ]);
        Kelas::create([
            'nama_kelas' => 'XI-A',
            'tingkat' => '11',
            'wali_kelas_id' => 2,
            'kapasitas' => 30,
            'tahun_ajaran_id' => 1
        ]);
        Kelas::create([
            'nama_kelas' => 'XII-A',
            'tingkat' => '12',
            'wali_kelas_id' => 3,
            'kapasitas' => 30,
            'tahun_ajaran_id' => 1
        ]);
    }
}