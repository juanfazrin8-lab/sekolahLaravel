@extends('layouts.murid')

@section('admin-content')

@include('admin.header', [
    'title' => 'Dashboard Siswa',
    'name' => 'Ahmad Fauzi',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header -->
    <header class="mb-6">
        <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Dashboard Siswa</h1>
        <p class="text-gray-500 text-sm mt-0.5">Selamat datang kembali! Semangat belajar hari ini.</p>
    </header>

    <!-- 4 Kartu Statistik -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <!-- Rata-rata Nilai -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-sky-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Rata-rata Nilai</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900"></div>
        </div>

        <!-- Kehadiran -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-emerald-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Kehadiran</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900">8 <span class="text-base font-bold text-gray-400">/ 10</span></div>
        </div>

        <!-- Tugas Pending -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-amber-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Tugas Pending</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900">2</div>
        </div>

        <!-- Tagihan Belum -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-rose-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Tagihan Belum</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900">2</div>
        </div>

    </section>

    <!-- Jadwal & Nilai Terbaru -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        <!-- Jadwal Hari Ini -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <h3 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fas fa-calendar-day text-sky-500"></i> Jadwal Hari Ini (Senin)
            </h3>
            <div class="space-y-3">
                <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl">
                    <div class="text-sm font-mono text-gray-600 w-28 flex-shrink-0">07:00 - 08:30</div>
                    <div class="flex-1 text-sm font-semibold text-gray-900">Matematika</div>
                    <span class="bg-violet-50 text-violet-700 text-xs font-semibold px-2.5 py-1 rounded-md">R - 101</span>
                </div>
                <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl">
                    <div class="text-sm font-mono text-gray-600 w-28 flex-shrink-0">08:30 - 10:00</div>
                    <div class="flex-1 text-sm font-semibold text-gray-900">B. Indonesia</div>
                    <span class="bg-violet-50 text-violet-700 text-xs font-semibold px-2.5 py-1 rounded-md">R - 101</span>
                </div>
                <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl">
                    <div class="text-sm font-mono text-gray-600 w-28 flex-shrink-0">10:00 - 11:30</div>
                    <div class="flex-1 text-sm font-semibold text-gray-900">IPA</div>
                    <span class="bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-md">Lab IPA</span>
                </div>
                <div class="flex items-center gap-4 p-3 bg-sky-50 rounded-xl border border-sky-100">
                    <div class="text-sm font-mono text-sky-700 w-28 flex-shrink-0 font-semibold">11:30 - 12:30</div>
                    <div class="flex-1 text-sm font-semibold text-sky-800">Istirahat</div>
                    <span class="bg-sky-100 text-sky-700 text-xs font-semibold px-2.5 py-1 rounded-md">Kantin</span>
                </div>
                <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl">
                    <div class="text-sm font-mono text-gray-600 w-28 flex-shrink-0">12:30 - 14:00</div>
                    <div class="flex-1 text-sm font-semibold text-gray-900">IPS</div>
                    <span class="bg-violet-50 text-violet-700 text-xs font-semibold px-2.5 py-1 rounded-md">R - 102</span>
                </div>
            </div>
        </div>

        <!-- Nilai Terbaru -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <h3 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fas fa-star text-amber-500"></i> Nilai Terbaru
            </h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <div class="text-sm font-semibold text-gray-900">Matematika</div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-bold text-gray-900">79</span>
                        <span class="bg-amber-50 text-amber-700 text-xs font-bold px-2.5 py-1 rounded-md w-10 text-center">C</span>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <div class="text-sm font-semibold text-gray-900">B. Indonesia</div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-bold text-gray-900">85</span>
                        <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-2.5 py-1 rounded-md w-10 text-center">A</span>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <div class="text-sm font-semibold text-gray-900">IPA</div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-bold text-gray-900">72</span>
                        <span class="bg-sky-50 text-sky-700 text-xs font-bold px-2.5 py-1 rounded-md w-10 text-center">B-</span>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <div class="text-sm font-semibold text-gray-900">B. Inggris</div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-bold text-gray-900">88</span>
                        <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-2.5 py-1 rounded-md w-10 text-center">A</span>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <div class="text-sm font-semibold text-gray-900">IPS</div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-bold text-gray-900">65</span>
                        <span class="bg-rose-50 text-rose-700 text-xs font-bold px-2.5 py-1 rounded-md w-10 text-center">D</span>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- Tugas & Pengumuman -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Tugas Pending -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <h3 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fas fa-tasks text-amber-500"></i> Tugas Pending
            </h3>
            <div class="space-y-4">
                <!-- Tugas 1 -->
                <div class="border border-gray-100 rounded-xl p-4 hover:bg-gray-50 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="text-sm font-bold text-gray-900">PR Persamaan Linear Bab 3</h4>
                        <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-md flex-shrink-0 ml-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pending
                        </span>
                    </div>
                    <p class="text-xs text-gray-500">Matematika - Kelas VII - A</p>
                    <p class="text-xs text-rose-600 font-semibold mt-2"><i class="fas fa-clock text-xs mr-1"></i> Deadline: 25 Januari 2025</p>
                </div>

                <!-- Tugas 2 -->
                <div class="border border-gray-100 rounded-xl p-4 hover:bg-gray-50 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="text-sm font-bold text-gray-900">Latihan Soal Pecahan</h4>
                        <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-md flex-shrink-0 ml-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pending
                        </span>
                    </div>
                    <p class="text-xs text-gray-500">Matematika - Kelas VII - A</p>
                    <p class="text-xs text-rose-600 font-semibold mt-2"><i class="fas fa-clock text-xs mr-1"></i> Deadline: 28 Januari 2025</p>
                </div>
            </div>
        </div>

        <!-- Pengumuman -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <h3 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fas fa-bullhorn text-rose-500"></i> Pengumuman
            </h3>
            <div class="space-y-4">
                <!-- Pengumuman 1 -->
                <div class="border-l-4 border-sky-500 pl-4 py-1">
                    <h4 class="text-sm font-bold text-gray-900">Pengumpulan Tugas Mandiri Diperpanjang</h4>
                    <p class="text-xs text-gray-500 mt-1">Batas pengumpulan diperpanjang hingga 25 Januari 2025 pukul 12:00 WIB.</p>
                </div>

                <!-- Pengumuman 2 -->
                <div class="border-l-4 border-amber-500 pl-4 py-1">
                    <h4 class="text-sm font-bold text-gray-900">Persiapan UAS Semester 2</h4>
                    <p class="text-xs text-gray-500 mt-1">Pastikan semua materi sudah dipelajari dan cek jadwal ujian.</p>
                </div>

                <!-- Pengumuman 3 -->
                <div class="border-l-4 border-emerald-500 pl-4 py-1">
                    <h4 class="text-sm font-bold text-gray-900">Try Out UN Matematika</h4>
                    <p class="text-xs text-gray-500 mt-1">Pelaksanaan pada 25 Januari di Ruang R - 302. Harap hadir pukul 07:30 WIB.</p>
                </div>
            </div>
        </div>

    </section>

</div>

@endsection