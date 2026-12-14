<?php

namespace Database\Seeders;

use App\Models\Pembayaran;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        $siswaIds = Siswa::pluck('id');

        if ($siswaIds->isEmpty()) {
            $this->command->warn('Belum ada data siswa.');
            return;
        }

        $jenisPembayaran = [
            'SPP',
            'Uang Gedung',
            'Ujian',
            'Praktikum',
            'Kegiatan Sekolah',
            'Seragam',
        ];

        $bulan = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember',
        ];

        foreach ($siswaIds as $siswaId) {
            foreach ($bulan as $namaBulan) {
                $status = fake()->randomElement([
                    'lunas',
                    'lunas',
                    'lunas',
                    'belum_lunas',
                ]);

                Pembayaran::create([
                    'siswa_id' => $siswaId,
                    'jenis_pembayaran' => fake()->randomElement($jenisPembayaran),
                    'bulan' => $namaBulan,
                    'tahun' => fake()->randomElement([2025, 2026]),
                    'jumlah' => fake()->randomElement([
                        100000,
                        150000,
                        200000,
                        250000,
                        300000,
                        350000,
                        500000,
                    ]),
                    'tanggal_bayar' => fake()->dateTimeBetween(
                        '2025-01-01',
                        '2026-12-31'
                    )->format('Y-m-d'),
                    'status' => $status,
                    'bukti' => $status === 'lunas'
                        ? 'bukti_' . fake()->unique()->numberBetween(1, 100) . '.jpg'
                        : null,
                ]);
            }
        }

        $this->command->info('Data pembayaran berhasil dibuat.');
    }
}