<?php



namespace App\Http\Controllers\Guru;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsenGuruController extends Controller
{
    public function index()
    {

    $absens= Absensi::with('pengajaran.kelas', 'siswa')->get();
        return view('guru.absen.index',compact('absens'));
    }
}
