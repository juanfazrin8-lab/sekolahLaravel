@extends('layouts.admin')

@section('admin-content')

@include('admin.header', [
    'title' => 'PPDB',
    'name' => 'Admin',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">PPDB</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola pendaftaran peserta didik baru</p>
        </div>
        <button class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
            <i class="fas fa-plus text-xs"></i>
            Tambah
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <!-- Diterima -->
        <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Diterima</p>
                <p class="text-2xl font-bold text-gray-900">{{ $diterima }}</p>
            </div>
        </div>

        <!-- Menunggu -->
        <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Menunggu</p>
                <p class="text-2xl font-bold text-gray-900">{{ $pending }}</p>
            </div>
        </div>

        <!-- Ditolak -->
        <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                <i class="fas fa-times-circle"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Ditolak</p>
                <p class="text-2xl font-bold text-gray-900">{{ $ditolak }}</p>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
        
        <!-- Search Bar -->
        <div class="mb-5">
            <div class="relative w-full md:w-1/3">
                <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400 text-sm"></i>
                </div>
                <input type="text" placeholder="Cari pendaftar..." class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 transition-colors">
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">No. Daftar</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Asal Sekolah</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">HP</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Berkas</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tgl</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendaftarans as $pendaftaran)
                    <!-- Pendaftar 1 (Diterima) -->
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600 font-mono">{{ $pendaftaran->nomor_pendaftaran }}</td>
                        <td class="py-4 px-4 text-sm font-semibold text-gray-900">{{ $pendaftaran->nama_lengkap }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600">{{ $pendaftaran->asal_sekolah }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600">{{ $pendaftaran->no_hp }}</td>
                        <td class="py-4 px-4">
                            <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">{{ $pendaftaran->dokumen }}</span>
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-600">{{ $pendaftaran->created_at->format('d M Y') }}</td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center gap-1.5 bg-{{ $pendaftaran->getStatusColorAttribute() }}-50 text-{{ $pendaftaran->getStatusColorAttribute() }}-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-{{ $pendaftaran->getStatusColorAttribute() }}-500"></span> {{ ucfirst($pendaftaran->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center justify-center gap-1">
                                <button class="w-8 h-8 rounded-lg hover:bg-sky-50 text-gray-400 hover:text-sky-600 flex items-center justify-center transition-colors" title="Detail"><i class="fas fa-eye text-xs"></i></button>
                                <button class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors" title="Edit"><i class="fas fa-pen text-xs"></i></button>
                                <button class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                            </div>
                        </td>
                    </tr>
                    @endforeach

                   

                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection