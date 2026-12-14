<?php



namespace App\Http\Controllers\Guru;
use App\Http\Controllers\Controller; 
use App\Models\Materi;
use Illuminate\Http\Request;

class MateriGuruController extends Controller
{
    public function index()
    {
        $materis = Materi::with('pengajaran.kelas','pengajaran.mapel')->get();
        return view('guru.materi.index', compact('materis'));
    }
}
