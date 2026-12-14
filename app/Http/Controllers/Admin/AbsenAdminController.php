<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; 
use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsenAdminController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with(['pengajaran', 'siswa'])->get();
        return view('admin.absen.index', compact('absensis'));
    }
}
