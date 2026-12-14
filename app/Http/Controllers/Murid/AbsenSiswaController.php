<?php

namespace App\Http\Controllers\Murid;
use App\Http\Controllers\Controller; 
use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsenSiswaController extends Controller
{
    public function index()
    {
    
        $absensis = Absensi::with('pengajaran')->get();
        return view('murid.riwayat_absensi.index', compact('absensis'));
    }
}
