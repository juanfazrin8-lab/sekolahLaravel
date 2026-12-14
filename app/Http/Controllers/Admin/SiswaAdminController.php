<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SiswaAdminController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->search ?? '');
        $kelasId = $request->kelas;

        $siswas = Siswa::with(['user', 'kelas'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {

                    // Cari berdasarkan NIS
                    $q->where('nis', 'like', '%' . $search . '%')

                        // Cari berdasarkan nama di tabel users
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            // Filter berdasarkan kelas
            ->when($kelasId, function ($query) use ($kelasId) {
                $query->whereHas('kelas', function ($q) use ($kelasId) {
                    $q->where('kelass.id', $kelasId);
                });
            })
            ->get();

        // Ambil semua kelas
        $kelas = Kelas::all();

        return view('admin.siswa.index', compact('siswas', 'kelas'));
    }

    public function edit($id)
    {
        $siswa = Siswa::with('user', 'kelas')->findOrFail($id);
        $kelas = Kelas::all();

        return view('admin.siswa.update', compact('siswa', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);

        $user = $siswa->user;

        $request->validate([
            'name' => 'required|string|max:255',

            'email' => 'required|email|max:255|unique:users,email,' . $user->id,

            'jenis_kelamin' => 'required|in:laki-laki,perempuan',

            'tempat_lahir' => 'required|string|max:255',

            'tanggal_lahir' => 'required|date',

            'agama' => 'required|string|max:255',

            'alamat' => 'required|string|max:500',

            'no_hp' => 'nullable|string|max:20',

            'status' => 'required|in:aktif,nonaktif',

            'role' => 'required|in:siswa',

            'password' => 'nullable|string|min:8|confirmed',
        ]);

        /*
    |--------------------------------------------------------------------------
    | UPDATE USER
    |--------------------------------------------------------------------------
    */

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->status = $request->status;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();


        /*
    |--------------------------------------------------------------------------
    | UPDATE SISWA
    |--------------------------------------------------------------------------
    */

        $siswa->jenis_kelamin = $request->jenis_kelamin;
        $siswa->tempat_lahir = $request->tempat_lahir;
        $siswa->tanggal_lahir = $request->tanggal_lahir;
        $siswa->agama = $request->agama;
        $siswa->alamat = $request->alamat;
        $siswa->no_hp = $request->no_hp;

        $siswa->save();


        /*
    |--------------------------------------------------------------------------
    | KEMBALI KE HALAMAN SISWA
    |--------------------------------------------------------------------------
    */

        return redirect()
            ->route('siswa_admin')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = $siswa->user;

        // Hapus data siswa
        $siswa->delete();

        // Hapus data user terkait
        if ($user) {
            $user->delete();
        }

        return redirect()
            ->route('siswa_admin')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    public function show($id)
    {
        $siswa = Siswa::with('user', 'kelas')->findOrFail($id);
        return view('admin.siswa.aksi', compact('siswa'));
    }
}
