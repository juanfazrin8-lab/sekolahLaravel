<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; 
use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiAdminController extends Controller
{
    public function index()
    {

        $nilais = Nilai::with(['pengajaran', 'siswa'])->get();
        return view('admin.nilai.index', compact('nilais'));
    }
}
