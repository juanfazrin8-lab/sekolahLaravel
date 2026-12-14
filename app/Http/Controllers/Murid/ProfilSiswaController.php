<?php

namespace App\Http\Controllers\Murid;
use App\Http\Controllers\Controller; 
use App\Models\Siswa;
use Illuminate\Http\Request;

class ProfilSiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with( 'siswakelas.kelas')->first();
            // ->where('user_id', auth()->user()->id)
            // ->first();
        return view('murid.profil.index', compact('siswa'));
    }
}