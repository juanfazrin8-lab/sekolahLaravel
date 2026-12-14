<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranAdminController extends Controller
{
    public function index()
    {

        $ajarans= TahunAjaran::all();
        return view('admin.tahunajaran.index', compact('ajarans'));
    }
}
