<?php

namespace Database\Seeders;

use App\Models\Materi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MateriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Materi::create([
            'judul' => 'Materi 1',
            'deskripsi' => 'Deskripsi Materi 1',
            'file' => 'materi1.pdf',
            'pengajaran_id' => 1,
        ]);
        Materi::create([
            'judul' => 'Materi 2',
            'deskripsi' => 'Deskripsi Materi 2',
            'file' => 'materi2.pdf',
            'pengajaran_id' => 2,
        ]);
        Materi::create([
            'judul' => 'Materi 3',
            'deskripsi' => 'Deskripsi Materi 3',
            'file' => 'materi3.pdf',
            'pengajaran_id' => 3,
        ]);
    }
}
