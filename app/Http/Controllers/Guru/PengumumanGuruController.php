<?php



namespace App\Http\Controllers\Guru;
use App\Http\Controllers\Controller; 
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanGuruController extends Controller
{
    public function index()
    {
        $pengumumans = Pengumuman::with('pengajaran.kelas')->get();
        return view('guru.pengumuman.index', compact('pengumumans'));
    }
}
