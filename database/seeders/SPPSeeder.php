<?php

namespace Database\Seeders;

use App\Models\Pembayaran;
use App\Models\Siswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SPPSeeder extends Seeder
{
     public function run(): void
    {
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
            'Desember'
        ];

        foreach (Siswa::all() as $siswa) {

            foreach ($bulan as $item) {

                Pembayaran::create([
                    'siswa_id' => $siswa->id,
                    'jenis_pembayaran' => 'SPP',
                    'bulan' => $item,
                    'tahun' => 2026,
                    'jumlah' => 250000,
                    'tanggal_bayar' => now(),
                    'status' => rand(0, 1) ? 'lunas' : 'belum_lunas',
                    'bukti' => 'bukti/bayar.jpg',
                ]);
            }
        }
    }
}

