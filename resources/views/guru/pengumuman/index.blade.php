@extends('layouts.guru')

@section('admin-content')

@include('admin.header', [
    'title' => 'Pengumuman Kelas',
    'name' => 'Guru',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Pengumuman Kelas</h1>
            <p class="text-gray-500 text-sm mt-1">Informasi & pengumuman untuk siswa</p>
        </div>
        <button class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
            <i class="fas fa-plus text-xs"></i>
            Tambah
        </button>
    </div>

    <!-- Daftar Pengumuman -->
    <div class="space-y-4">
        
    @foreach ($pengumumans as $pengumuman )

        <!-- Pengumuman 1 -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-start">
                <div class="flex-1 min-w-0">
                    <h3 class="text-base font-bold text-gray-900">{{ $pengumuman->judul }}</h3>
                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">{{ $pengumuman->pengajaran->kelas->nama_kelas }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-3">{{ $pengumuman->isi }}</p>
                </div>
                <div class="flex items-center gap-1 ml-4 flex-shrink-0">
                    <button class="w-9 h-9 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors" title="Edit"><i class="fas fa-pen text-xs"></i></button>
                    <button class="w-9 h-9 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                </div>
            </div>
        </div>
        @endforeach

    </div>

</div>

@endsection