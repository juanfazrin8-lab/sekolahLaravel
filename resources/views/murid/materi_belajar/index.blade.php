@extends('layouts.murid')

@section('admin-content')

@include('admin.header', [
    'title' => 'Materi Pembelajaran',
    'name' => 'Ahmad Fauzi',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="mb-6">
        <p class="text-gray-500 text-sm mt-1">Akses materi, video & dokumen dari guru</p>
    </div>

    <!-- Grid Kartu Materi -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($materis as $materi)
            
        <!-- Materi 1 (PDF) -->
        <div class="bg-white border border-gray-200 rounded-2xl p-5 transition-all duration-300 hover:shadow-lg hover:border-gray-300 flex flex-col">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-bold text-gray-900 truncate">{{ $materi->judul }}</h3>
                    <div class="flex flex-wrap items-center gap-2 mt-1.5">
                        <span class="bg-rose-50 text-rose-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $materi->file }}</span>
                        <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $materi->pengajaran->mapel->nama_mapel }}</span>
                    </div>
                </div>
            </div>
            <p class="text-xs text-gray-500 font-medium mb-4">Ukuran: 2.4 MB</p>

            <div class="mt-auto pt-4 border-t border-gray-100">
                <button class="w-full py-2.5 px-4 text-sm font-semibold rounded-xl bg-slate-50 text-slate-700 hover:bg-slate-100 transition-colors flex items-center justify-center gap-2 border border-slate-200">
                    <i class="fas fa-download text-xs"></i> Download
                </button>
            </div>
        </div>
        @endforeach

    

    </div>

</div>

@endsection