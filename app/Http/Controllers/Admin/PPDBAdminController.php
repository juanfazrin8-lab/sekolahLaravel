<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PPDBAdminController extends Controller
{
    public function index()
    {
        $diterima = Pendaftaran::where('status', 'diterima')->count();
        $pending = Pendaftaran::where('status', 'pending')->count();
        $ditolak = Pendaftaran::where('status', 'ditolak')->count();


        $pendaftarans = Pendaftaran::all();
        return view('admin.ppdb.index', compact('pendaftarans', 'diterima', 'pending', 'ditolak'));
    }
}
