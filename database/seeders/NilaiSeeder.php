<?php

namespace Database\Seeders;

use App\Models\Nilai;
use App\Models\Pengajaran;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class NilaiSeeder extends Seeder
{
    public function run(): void
    {
        $pengajarans = Pengajaran::all();
        $siswas = Siswa::all();

        foreach ($pengajarans as $pengajaran) {
            foreach ($siswas as $siswa) {

                $tugas = rand(70, 100);
                $uts = rand(70, 100);
                $uas = rand(70, 100);

                $nilaiAkhir = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);

                Nilai::create([
                    'pengajaran_id' => $pengajaran->id,
                    'siswa_id' => $siswa->id,
                    'tugas' => $tugas,
                    'uts' => $uts,
                    'uas' => $uas,
                    'nilai_akhir' => round($nilaiAkhir),
                ]);
            }
        }
    }
}