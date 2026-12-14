<?php

namespace Database\Seeders;

use App\Models\Tugas;
use App\Models\Pengajaran;
use Illuminate\Database\Seeder;

class TugasSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Pengajaran::all() as $pengajaran) {

            Tugas::create([
                'pengajaran_id' => $pengajaran->id,
                'judul' => 'Tugas bilangan bulat',
                'deskripsi' => 'Kerjakan soal halaman 10-15',
                'file' => 'img/laporan carakter.pdf',
                'deadline' => now()->addDays(7),
                'status'=> 'aktif'
            ]);

            Tugas::create([
                'pengajaran_id' => $pengajaran->id,
                'judul' => 'Tugas bhs.indonesia',
                'deskripsi' => 'Kerjakan soal latihan',
                'file' => 'tugas/laporan carakter.pdf',
                'deadline' => now()->addDays(14),
                'status' => 'sudah_tidak_aktif'
            ]);
        }
    }
}