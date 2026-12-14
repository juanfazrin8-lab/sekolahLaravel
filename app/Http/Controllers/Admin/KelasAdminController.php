<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class KelasAdminController extends Controller
{
   public function index(Request $request)
   {

      $kelass = Kelas::with('waliKelas', 'siswa', 'tahunAjaran')->get();

      return view('admin.kelas.index', compact('kelass'));
   }

   public function create()
   {
      // Ambil semua guru untuk pilihan wali kelas
      $guru = Guru::all();

      // Ambil semua tahun ajaran
      $tahunAjaran = TahunAjaran::all();

      return view('admin.kelas.tambah', compact('guru', 'tahunAjaran'));
   }

   public function store(Request $request)
   {
      $request->validate([
         'nama_kelas' => 'required|string|max:255',

         // Harus ke tabel gurus
         'wali_kelas_id' => 'required|exists:gurus,id',

         // Sesuaikan dengan nama tabel migration kamu
         'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',

         'kapasitas' => 'required|integer|min:1',


         'tingkat' => 'required|string|max:50',
      ]);

      Kelas::create([
         'nama_kelas' => $request->nama_kelas,
         'tingkat' => $request->tingkat,
         'wali_kelas_id' => $request->wali_kelas_id,
         'tahun_ajaran_id' => $request->tahun_ajaran_id,
         'kapasitas' => $request->kapasitas,
      ]);

      return redirect()
         ->route('kelas_admin')
         ->with('success', 'Kelas berhasil ditambahkan.');
   }
}
