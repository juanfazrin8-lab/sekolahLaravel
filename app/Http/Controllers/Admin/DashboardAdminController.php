<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; 

use App\Models\User;
use Illuminate\Http\Request;

class DashboardAdminController extends Controller
{
    public function index()
    {
       
    // $siswa = User::where('role', 'siswa')->count();
    // $guru = User::where('role', 'guru')->count();

    return view('admin.dashboard');
    }

}
