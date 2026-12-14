<?php

namespace App\Http\Controllers\Murid;
use App\Http\Controllers\Controller; 
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalPelajaranSiswaController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with('pengajaran.guru','pengajaran.mapel')->get();
        return view('murid.jadwal_pelajaran.index', compact('jadwals'));
    }
}
