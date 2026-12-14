<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiSiswaController extends Controller
{
    public function index()
    {
        $nilais = Nilai::with(['pengajaran', 'pengajaran.mapel', 'pengajaran.guru'])->get();

        $rataRata = round($nilais->avg('nilai_akhir'));
        $tertinggi = $nilais->max('nilai_akhir');
        $terendah = $nilais->min('nilai_akhir');

        return view('murid.nilai_saya.index', compact(
            'nilais',
            'rataRata',
            'tertinggi',
            'terendah'
        ));
    }
}
