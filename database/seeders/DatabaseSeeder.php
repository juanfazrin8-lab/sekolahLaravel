<?php

namespace Database\Seeders;

// use App\Models\User;

use App\Models\Nilai;
use Database\Seeders\TugasMateriSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    $this->call([
        UserSeeder::class,
        GuruSeeder::class,
        SiswaSeeder::class,
        TahunAjaranSeeder::class,
        SemesterSeeder::class,
        KelasSeeder::class,
        MataPelajaranSeeder::class,
        PengajaranSeeder::class,
        SiswaKelasSeeder::class,
        AbsensiSeeder::class,
        AdminSeeder::class,
        JadwalSeeder::class,
        NilaiSeeder::class,
        PPDBSeeder::class,
        SPPSeeder::class,
        TugasSeeder::class,
        Pengumpulans::class,
        MateriSeeder::class,
        PengumumanSeeder::class,
        PembayaranSeeder::class,
    ]);
}
}
