<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; 
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalPelajaranAdminController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with('pengajaran.guru', 'pengajaran.mapel', 'pengajaran.kelas')->get();
        return view('admin.jadwal_pelajaran.index', compact('jadwals'));
    }
}
