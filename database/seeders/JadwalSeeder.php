<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Pengajaran;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{


public function run(): void
{
    $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    $pengajarans = Pengajaran::pluck('id')->toArray();

    for ($i = 1; $i <= 10; $i++) {
        Jadwal::create([
            'pengajaran_id' => $pengajarans[array_rand($pengajarans)],
            'hari' => $hari[array_rand($hari)],
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '08:30:00',
            'ruang' => 'Ruang ' . $i
        ]);
    }
}
}
