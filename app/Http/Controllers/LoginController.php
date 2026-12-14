<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;




class LoginController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        $data = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($data)) {

            $user = Auth::user();

            if ($user->role == 'admin') {
                return redirect()->route('dashboard');
            } elseif ($user->role == 'guru') {
                return redirect()->route('dashboard_guru');
            } elseif ($user->role == 'siswa') {
                return redirect()->route('dashboard_murid');
            }
        }

        return redirect()->back()->with('error', 'Email atau Password salah');
    }
}
