<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\Pengajaran;
use App\Models\User;
use Illuminate\Http\Request;

class GuruAdminController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->search ?? '');

        $gurus = Guru::with('user', 'pengajarans.mapel')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nip', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%');
                });
            })
            ->get();

        return view('admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        $mapel = MataPelajaran::all();

        return view('admin.guru.tambah', compact('mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255|unique:users',
            'Photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nip' => 'required|string|max:255|unique:gurus',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required',
            'name' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
            'mapel_id' => 'required|exists:mata_pelajarans,id',
        ]);
        if ($request->hasFile('Photo')) {
            $photo = $request->file('Photo')->store('guru', 'public');
        } else {
            $photo = null;
        }

        // Simpan User
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->photo = $photo;
        $user->password = bcrypt($request->password);
        $user->role = $request->role;
        $user->status = $request->status;
        $user->save();

        // Simpan Guru
        $guru = new Guru();
        $guru->user_id = $user->id;
        $guru->nip = $request->nip;
        $guru->name = $request->name;
        $guru->no_hp = $request->no_hp;
        $guru->save();

        // Hubungkan Guru dengan Mata Pelajaran
        $pengajaran = new Pengajaran();
        $pengajaran->guru_id = $guru->id;
        $pengajaran->mapel_id = $request->mapel_id;
        $pengajaran->save();


        return redirect()
            ->route('guru_admin')
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        $mapel = MataPelajaran::all();
        $pengajaran = $guru->pengajarans()->first();

        return view('admin.guru.update', compact(
            'guru',
            'mapel',
            'pengajaran'
        ));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $user = User::findOrFail($guru->user_id);

        $request->validate([
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'Photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nip' => 'required|string|max:255|unique:gurus,nip,' . $guru->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required',
            'name' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
            'mapel_id' => 'required|exists:mata_pelajarans,id',
        ]);

        // Update User
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('Photo')) {
            $user->photo = $request->Photo;
        }
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->role = $request->role;
        $user->status = $request->status;
        $user->save();

        // Update Guru
        $guru->nip = $request->nip;
        $guru->name = $request->name;
        $guru->no_hp = $request->no_hp;
        $guru->save();

        // Update Mata Pelajaran
        if ($guru->pengajarans()->exists()) {
            $pengajaran = $guru->pengajarans()->first();
            $pengajaran->mapel_id = $request->mapel_id;
            $pengajaran->save();
        } else {
            // Jika belum ada pengajaran, buat baru
            Pengajaran::create([
                'guru_id' => $guru->id,
                'mapel_id' => $request->mapel_id,
            ]);
        }

        return redirect()
            ->route('guru_admin')
            ->with('success', 'Guru berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $user = User::findOrFail($guru->user_id);

        // Hapus pengajaran terkait
        $guru->pengajarans()->delete();

        // Hapus guru
        $guru->delete();

        // Hapus user
        $user->delete();

        return redirect()
            ->route('guru_admin')
            ->with('success', 'Guru berhasil dihapus.');
    }

    public function show($id)
    {
        $guru = Guru::with('user', 'pengajarans.mapel')->findOrFail($id);
        return view('admin.guru.aksi', compact('guru'));
    }
}
