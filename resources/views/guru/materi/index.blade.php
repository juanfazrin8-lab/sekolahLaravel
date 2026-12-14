@extends('layouts.guru')

@section('admin-content')

@include('admin.header', [
    'title' => 'Materi & Fileshare',
    'name' => 'Guru',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Fileshare</h1>
            <p class="text-gray-500 text-sm mt-1">Upload materi, video & file PDF/DOC</p>
        </div>
        <button class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
            <i class="fas fa-plus text-xs"></i>
            Tambah
        </button>
    </div>

    <!-- Grid Kartu File -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($materis as $item)
            
     
        <!-- File 1 (PDF) -->
        <div class="bg-white border border-gray-200 rounded-2xl p-5 transition-all duration-300 hover:shadow-lg hover:border-gray-300 flex flex-col">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-bold text-gray-900 truncate">{{ $item->judul }}</h3>
                    <div class="flex flex-wrap items-center gap-2 mt-1.5">
                        <span class="bg-rose-50 text-rose-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $item->file }}</span>
                        <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $item->pengajaran->kelas->nama }}</span>

                    </div>
                </div>
            </div>
            
            <div class="mt-auto pt-4 border-t border-gray-100 flex items-center gap-2">
                <button class="flex-1 py-2 px-3 text-sm font-semibold rounded-xl bg-slate-50 text-slate-700 hover:bg-slate-100 transition-colors flex items-center justify-center gap-2 border border-slate-200">
                    <i class="fas fa-download text-xs"></i> Unduh
                </button>
                <button class="w-9 h-9 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
            </div>
        </div>

        @endforeach
    </div>

</div>

@endsection