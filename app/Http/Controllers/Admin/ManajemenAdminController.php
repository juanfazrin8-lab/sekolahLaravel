<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;

class ManajemenAdminController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->search ?? '');

        $admin = Admin::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->get();

        return view('admin.manajemen.index', compact('admin'));
    }


    public function create()
    {
        return view('admin.manajemen.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required',
            'status' => 'required',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->role = $request->role;
        $user->status = $request->status;
        $user->save();

        $admin = new Admin();
        $admin->user_id = $user->id;
        $admin->name = $request->name;
        $admin->save();

        return redirect()
            ->route('manajemen_admin')
            ->with('success', 'Admin berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('admin.manajemen.update', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required',
            'status' => 'required',
        ]);

        $admin = Admin::findOrFail($id);
        $user = User::findOrFail($admin->user_id);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->role = $request->role;
        $user->status = $request->status;
        $user->save();

        $admin->name = $request->name;
        $admin->save();

        return redirect()
            ->route('manajemen_admin')
            ->with('success', 'Admin berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $user = User::findOrFail($admin->user_id);

        $admin->delete();
        $user->delete();

        return redirect()
            ->route('manajemen_admin')
            ->with('success', 'Admin berhasil dihapus.');
    }

    public function show($id)
    {
        $admin = Admin::findOrFail($id);
        return view('admin.manajemen.aksi', compact('admin'));
    }
}
