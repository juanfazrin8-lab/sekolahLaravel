<?php

namespace App\Http\Controllers\Murid;
use App\Http\Controllers\Controller; 
use App\Models\Materi;
use Illuminate\Http\Request;

class MateriSiswaController extends Controller
{
    public function index()
    {
        $materis = Materi::with(['pengajaran', 'pengajaran.mapel'])->get();
        return view('murid.materi_belajar.index', compact('materis'));
    }
}
