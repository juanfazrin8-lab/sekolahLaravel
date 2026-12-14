<?php

namespace App\Http\Controllers\Guru;
use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalMengajarGuruController extends Controller
{
    public function index()
    {

        $jadwals= Jadwal::with('pengajaran.kelas', 'pengajaran.mapel','pengajaran.siswa','pengajaran.nilai','pengajaran.absensis')
        ->get()
        ->unique(function ($jadwals) {

        return $jadwals->pengajaran->kelas_id;

        

    });
        return view('guru.jadwal-mengajar.index', compact('jadwals'));
    }
}
