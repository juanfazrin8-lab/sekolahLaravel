<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PengumpulanTugas;

class Pengumpulans extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PengumpulanTugas::create([
            'tugass_id' => 1,
            'siswa_id' => 1,
            'file_jawaban' => 'jawaban1.pdf',
            'tanggal_kumpul' => '2023-06-01',
            'nilai' => 90,
            'komentar' => 'Bagus',
        ]);

        PengumpulanTugas::create([
            'tugass_id' => 2,
            'siswa_id' => 2,
            'file_jawaban' => 'jawaban2.pdf',
            'tanggal_kumpul' => '2023-06-02',
            'nilai' => 85,
            'komentar' => 'Cukup baik',
        ]);

      
    }
}
