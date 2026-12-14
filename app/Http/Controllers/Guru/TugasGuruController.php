<?php



namespace App\Http\Controllers\Guru;
use App\Http\Controllers\Controller; 
use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasGuruController extends Controller
{
    
    public function index()
{
    $Tugass = Tugas::with(['pengajaran.kelas','pengumpulanTugas'])->get();

    return view('guru.tugas.index', compact('Tugass'));
}
    }