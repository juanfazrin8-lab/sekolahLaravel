<?php

namespace Database\Seeders;

use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        TahunAjaran::create([
            'nama_tahun' => '2026/2027',
            'status' => 'aktif',
            'semester'=>'semester4'
        ]);
        TahunAjaran::create([
            'nama_tahun' => '2025/2026',
            'status' => 'aktif',
            'semester'=>'semester3'
        ]);
        TahunAjaran::create([
            'nama_tahun' => '2024/2025',
            'status' => 'aktif',
            'semester'=>'semester2'
        ]);
    }


}