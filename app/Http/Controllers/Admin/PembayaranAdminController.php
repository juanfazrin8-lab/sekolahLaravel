<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; 
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranAdminController extends Controller
{
    public function index()
    {
        $spps= Pembayaran::with('siswa')->get();
        return view('admin.pembayaran-spp.index', compact('spps'));
    }
}
