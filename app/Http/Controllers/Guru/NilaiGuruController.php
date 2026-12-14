<?php



namespace App\Http\Controllers\Guru;
use App\Http\Controllers\Controller;
use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiGuruController extends Controller
{
    public function index()
    {
        $nilais=Nilai::with('pengajaran.mapel','pengajaran.kelas','siswa')->get();
        return view('guru.nilai.index', compact('nilais'));
    }
}
