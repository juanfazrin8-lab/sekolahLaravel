<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; 
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranAdminController extends Controller
{
    public function index()

    {   
        $mataPelajarans = MataPelajaran::with('pengajarans.guru')->get();
        return view('admin.mata_pelajaran.index', compact('mataPelajarans'));
       
    }
}
