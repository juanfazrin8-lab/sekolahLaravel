@extends('layouts.admin')

@section('admin-content')

@include('admin.header', [
    'title' => 'Pengaturan',
    'name' => 'Admin',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Setting Sekolah</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola informasi & pengaturan dasar sekolah</p>
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Kolom Kiri: Form Profil Sekolah (2/3 lebar) -->
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <h3 class="text-base font-bold text-gray-900 mb-6 flex items-center gap-2">
                <i class="fas fa-school text-sky-500"></i> Profil Sekolah
            </h3>
            <form>
                <div class="space-y-5">
                    <!-- Nama Sekolah -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Sekolah</label>
                        <input type="text" value="SMP Negeri 1 Surabaya" class="w-full py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 transition-colors">
                    </div>

                    <!-- NPSN -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">NPSN</label>
                        <input type="text" value="20100101" class="w-full py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 transition-colors font-mono">
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat</label>
                        <textarea rows="3" class="w-full py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 transition-colors resize-none">Jl. Pemuda No.1, Surabaya</textarea>
                    </div>

                    <!-- Email & Telepon (2 kolom) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                            <input type="email" value="info@smpn1surabaya.sch.id" class="w-full py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Telepon</label>
                            <input type="text" value="031-12345678" class="w-full py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 transition-colors font-mono">
                        </div>
                    </div>

                    <!-- Kepala Sekolah -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kepala Sekolah</label>
                        <input type="text" value="Dr. Hj. Siti Aminah, M.Pd" class="w-full py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 transition-colors">
                    </div>
                </div>

                <!-- Tombol Simpan -->
                <div class="mt-6">
                    <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
                        <i class="fas fa-save text-xs"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Kolom Kanan: Logo & Backup (1/3 lebar) -->
        <div class="space-y-6">

            <!-- Logo Sekolah -->
            <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
                <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-image text-violet-500"></i> Logo Sekolah
                </h3>
                <div class="flex flex-col items-center">
                    <div class="w-32 h-32 rounded-2xl bg-gray-50 border-2 border-dashed border-gray-200 flex items-center justify-center text-gray-300 mb-4">
                        <i class="fas fa-school text-5xl text-gray-200"></i>
                    </div>
                    <label class="w-full cursor-pointer bg-slate-50 hover:bg-slate-100 text-slate-700 font-semibold text-sm py-2.5 px-4 rounded-xl transition-colors flex items-center justify-center gap-2 border border-slate-200">
                        <i class="fas fa-upload text-xs"></i> Upload Logo
                        <input type="file" class="hidden" accept="image/*">
                    </label>
                    <p class="text-xs text-gray-400 mt-2">Format: PNG, JPG (Max 2MB)</p>
                </div>
            </div>

            <!-- Backup Database -->
            <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
                <h3 class="text-base font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <i class="fas fa-database text-amber-500"></i> Backup Database
                </h3>
                <p class="text-sm text-gray-500 mb-4">Buat cadangan data sekolah secara menyeluruh.</p>
                <button class="w-full bg-amber-50 text-amber-700 hover:bg-amber-100 font-semibold text-sm py-2.5 px-4 rounded-xl transition-colors flex items-center justify-center gap-2 border border-amber-200">
                    <i class="fas fa-download text-xs"></i> Backup Sekarang
                </button>
                <p class="text-xs text-gray-400 mt-3 text-center">Backup terakhir: 15 Jan 2025, 08:00</p>
            </div>

        </div>

    </div>

</div>

@endsection