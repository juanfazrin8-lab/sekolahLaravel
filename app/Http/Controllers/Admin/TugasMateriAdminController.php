<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; 
use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasMateriAdminController extends Controller
{
    public function index()
    {
        $tugass=Tugas::with('pengajaran')->get();
        return view('admin.tugas-materi.index',compact('tugass'));
        // dd($Tugass);

    }
}
