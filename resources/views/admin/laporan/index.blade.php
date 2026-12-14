@extends('layouts.admin')

@section('admin-content')

@include('admin.header', [
    'title' => 'Laporan',
    'name' => 'Admin',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Laporan</h1>
        <p class="text-gray-500 text-sm mt-1">Cetak laporan lengkap sekolah</p>
    </div>

    <!-- Report Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- 1. Laporan Siswa -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300 flex flex-col">
            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl mb-4">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h3 class="text-base font-bold text-gray-900 mb-1">Laporan Siswa</h3>
            <p class="text-sm text-gray-500 mb-6 flex-1">Data lengkap seluruh siswa yang terdaftar di sekolah.</p>
            <div class="flex gap-3 mt-auto">
                <button class="flex-1 py-2 px-4 text-sm font-semibold rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
                <button class="flex-1 py-2 px-4 text-sm font-semibold rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
            </div>
        </div>

        <!-- 2. Laporan Guru -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300 flex flex-col">
            <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center text-xl mb-4">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <h3 class="text-base font-bold text-gray-900 mb-1">Laporan Guru</h3>
            <p class="text-sm text-gray-500 mb-6 flex-1">Data tenaga pendidik dan staff pengajar sekolah.</p>
            <div class="flex gap-3 mt-auto">
                <button class="flex-1 py-2 px-4 text-sm font-semibold rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
                <button class="flex-1 py-2 px-4 text-sm font-semibold rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
            </div>
        </div>

        <!-- 3. Laporan Absensi -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300 flex flex-col">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl mb-4">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <h3 class="text-base font-bold text-gray-900 mb-1">Laporan Absensi</h3>
            <p class="text-sm text-gray-500 mb-6 flex-1">Rekap kehadiran harian dan bulanan seluruh siswa.</p>
            <div class="flex gap-3 mt-auto">
                <button class="flex-1 py-2 px-4 text-sm font-semibold rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
                <button class="flex-1 py-2 px-4 text-sm font-semibold rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
            </div>
        </div>

        <!-- 4. Laporan Nilai -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300 flex flex-col">
            <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-xl mb-4">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3 class="text-base font-bold text-gray-900 mb-1">Laporan Nilai</h3>
            <p class="text-sm text-gray-500 mb-6 flex-1">Hasil akademik dan rapor siswa per semester.</p>
            <div class="flex gap-3 mt-auto">
                <button class="flex-1 py-2 px-4 text-sm font-semibold rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
                <button class="flex-1 py-2 px-4 text-sm font-semibold rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
            </div>
        </div>

        <!-- 5. Laporan Pembayaran -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300 flex flex-col">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <h3 class="text-base font-bold text-gray-900 mb-1">Laporan Pembayaran</h3>
            <p class="text-sm text-gray-500 mb-6 flex-1">Riwayat pembayaran SPP dan arus kas sekolah.</p>
            <div class="flex gap-3 mt-auto">
                <button class="flex-1 py-2 px-4 text-sm font-semibold rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
                <button class="flex-1 py-2 px-4 text-sm font-semibold rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
            </div>
        </div>

    </div>

</div>

@endsection