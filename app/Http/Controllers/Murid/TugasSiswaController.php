<?php

namespace App\Http\Controllers\Murid;
use App\Http\Controllers\Controller; 
use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasSiswaController extends Controller
{
    public function index()
    {
        $tugass = Tugas::with(['pengajaran', 'pengajaran.mapel', 'pengajaran.nilai'])->get();
        return view('murid.tugas_saya.index', compact('tugass'));
    }
}
