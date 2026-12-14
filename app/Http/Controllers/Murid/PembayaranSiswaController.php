<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranSiswaController extends Controller
{


    public function index()
    {
        $sudahDibayar = Pembayaran::where('status', 'lunas')
            ->sum('jumlah');

        $belumDibayar = Pembayaran::where('status', 'belum_lunas')
            ->sum('jumlah');

        $pembayarans = Pembayaran::all();

        return view('murid.pembayaran.index', compact(
            'sudahDibayar',
            'belumDibayar',
            'pembayarans'
        ));
    }


    // public function index()
    // {
    //     $siswa = auth()->user()->siswa;

    //     $sudahDibayar = Pembayaran::where('siswa_id', $siswa->id)
    //         ->where('status', 'lunas')
    //         ->sum('jumlah');

    //     $belumDibayar = Pembayaran::where('siswa_id', $siswa->id)
    //         ->where('status', 'belum_lunas')
    //         ->sum('jumlah');

    //     return view('siswa.dashboard', compact(
    //         'sudahDibayar',
    //         'belumDibayar'
    //     ));
    // }
}
