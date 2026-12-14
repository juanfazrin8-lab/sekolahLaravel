<?php

namespace App\Http\Controllers\Murid;
use App\Http\Controllers\Controller; 

use Illuminate\Http\Request;

class DashboardSiswaController extends Controller
{
    public function index()
    {
        return view('murid.dashboard');
    }
}
