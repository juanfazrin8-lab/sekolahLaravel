<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Pengajaran;
use App\Models\Siswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AbsensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

public function run(): void
{
    $statuses = ['hadir', 'izin', 'sakit', 'alpha'];

    for ($i = 0; $i < 10; $i++) {
        Absensi::create([
            'pengajaran_id' => Pengajaran::inRandomOrder()->first()->id,
            'siswa_id' => Siswa::inRandomOrder()->first()->id,
            'tanggal' => now()->subDays(rand(0, 90)),
            'status' => $statuses[array_rand($statuses)],
            'keterangan' => fake()->sentence(),
        ]);
    }
}
}
