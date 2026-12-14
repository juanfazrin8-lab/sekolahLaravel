<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanSiswaController extends Controller
{
    public function index(Request $request)
    {
        // Statistik
        $totalPengumuman = Pengumuman::count();

        $sedangAktif = Pengumuman::where('status', 'aktif')->count();

        $draft = Pengumuman::where('status', 'draft')->count();

        $prioritasTinggi = Pengumuman::where('prioritas', 'tinggi')->count();

        // Query pengumuman
        $query = Pengumuman::with('pengajaran');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('isi', 'like', '%' . $search . '%');
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Ambil hasil
        $pengumumans = $query->latest()->get();

        return view('murid.pengumuman.index', compact(
            'totalPengumuman',
            'sedangAktif',
            'draft',
            'prioritasTinggi',
            'pengumumans'
        ));
    }
}