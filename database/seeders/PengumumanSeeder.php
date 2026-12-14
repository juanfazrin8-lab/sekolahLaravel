<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengumuman;
use App\Models\Pengajaran;
use Faker\Factory as Faker;

class PengumumanSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $pengajaranIds = Pengajaran::pluck('id')->toArray();

        if (empty($pengajaranIds)) {
            $this->command->warn('Data pengajaran belum tersedia.');
            return;
        }

        for ($i = 0; $i < 10; $i++) {
            Pengumuman::create([
                'pengajaran_id' => $faker->randomElement($pengajaranIds),
                'judul' => $faker->randomElement([
                    'Pengumuman Ujian Tengah Semester',
                    'Jadwal Ujian Akhir Semester',
                    'Jadwal Libur Sekolah',
                    'Pembagian Jadwal Pelajaran',
                    'Informasi Kegiatan Sekolah',
                    'Pengumpulan Tugas Siswa',
                    'Rapat Orang Tua dan Guru',
                    'Kegiatan Ekstrakurikuler',
                    'Perubahan Jadwal Pembelajaran',
                    'Informasi Pembayaran Sekolah',
                ]),
                'isi' => $faker->paragraph(1),
                'status' => $faker->randomElement([
                    'aktif',
                    'aktif',
                    'aktif',
                    'draft',
                ]),
                'prioritas' => $faker->randomElement([
                    'rendah',
                    'sedang',
                    'sedang',
                    'tinggi',
                ]),
            ]);
        }
    }
}