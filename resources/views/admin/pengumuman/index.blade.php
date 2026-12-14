@extends('layouts.admin')

@section('admin-content')

@include('admin.header', [
    'title' => 'Pengumuman',
    'name' => 'Admin',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Pengumuman</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola informasi & pengumuman sekolah</p>
        </div>
        <button class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
            <i class="fas fa-plus text-xs"></i>
            Tambah
        </button>
    </div>

    <!-- Daftar Pengumuman -->
    <div class="space-y-4">

        <!-- Pengumuman 1 -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h3 class="text-base font-bold text-gray-900">Libur Nasional 25 Januari 2025</h3>
                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        <span class="text-xs text-gray-500">20 Januari 2025</span>
                        <span class="bg-slate-100 text-slate-700 text-xs font-semibold px-2 py-0.5 rounded">Semua</span>
                        <span class="bg-sky-50 text-sky-700 text-xs font-semibold px-2 py-0.5 rounded">Siswa</span>
                        <span class="bg-violet-50 text-violet-700 text-xs font-semibold px-2 py-0.5 rounded">Guru</span>
                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Publish
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mt-3">Diberitahukan kepada seluruh warga sekolah bahwa tanggal 25 Januari 2025 adalah hari libur nasional. Kegiatan belajar mengajar diliburkan.</p>
                </div>
                <div class="flex items-center gap-1 ml-4 flex-shrink-0">
                    <button class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors" title="Edit"><i class="fas fa-pen text-xs"></i></button>
                    <button class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                </div>
            </div>
        </div>

        <!-- Pengumuman 2 -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h3 class="text-base font-bold text-gray-900">Rapat Guru Jumat Pukul 13:00</h3>
                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        <span class="text-xs text-gray-500">22 Januari 2025</span>
                        <span class="bg-violet-50 text-violet-700 text-xs font-semibold px-2 py-0.5 rounded">Guru</span>
                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Publish
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mt-3">Mengundang seluruh guru dan staff untuk menghadiri rapat koordinasi semester genap pada hari Jumat pukul 13:00 di ruang guru.</p>
                </div>
                <div class="flex items-center gap-1 ml-4 flex-shrink-0">
                    <button class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors" title="Edit"><i class="fas fa-pen text-xs"></i></button>
                    <button class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                </div>
            </div>
        </div>

        <!-- Pengumuman 3 -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h3 class="text-base font-bold text-gray-900">Jadwal UTS Semester Genap</h3>
                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        <span class="text-xs text-gray-500">25 Januari 2025</span>
                        <span class="bg-sky-50 text-sky-700 text-xs font-semibold px-2 py-0.5 rounded">Siswa</span>
                        <span class="bg-violet-50 text-violet-700 text-xs font-semibold px-2 py-0.5 rounded">Guru</span>
                        <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Draft
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mt-3">Berikut adalah jadwal pelaksanaan Ujian Tengah Semester Genap untuk tahun ajaran 2024/2025. Mohon disiapkan dengan baik.</p>
                </div>
                <div class="flex items-center gap-1 ml-4 flex-shrink-0">
                    <button class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors" title="Edit"><i class="fas fa-pen text-xs"></i></button>
                    <button class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                </div>
            </div>
        </div>

        <!-- Pengumuman 4 -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h3 class="text-base font-bold text-gray-900">Pendaftaran Ekskul Semester Genap</h3>
                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        <span class="text-xs text-gray-500">28 Januari 2025</span>
                        <span class="bg-sky-50 text-sky-700 text-xs font-semibold px-2 py-0.5 rounded">Siswa</span>
                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Publish
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mt-3">Pendaftaran kegiatan ekstrakurikuler untuk semester genap telah dibuka. Silakan daftar di ruang kesiswaan sebelum tanggal 30 Januari 2025.</p>
                </div>
                <div class="flex items-center gap-1 ml-4 flex-shrink-0">
                    <button class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors" title="Edit"><i class="fas fa-pen text-xs"></i></button>
                    <button class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection