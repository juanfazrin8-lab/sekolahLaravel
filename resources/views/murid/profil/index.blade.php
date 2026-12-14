@extends('layouts.murid')

@section('admin-content')

@include('admin.header', [
    'title' => 'Profil Siswa',
    'name' => 'Ahmad Fauzi',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Profil Siswa</h1>
        <p class="text-gray-500 text-sm mt-1">Lihat & kelola informasi data diri</p>
    </div>

    <!-- Layout 2 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Kolom Kiri: Kartu Profil -->
        <div class="lg:col-span-1 bg-white border border-gray-200 rounded-2xl p-6 flex flex-col items-center transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            
            <!-- Avatar -->
            <div class="w-32 h-32 rounded-full bg-sky-100 text-sky-500 flex items-center justify-center text-6xl mb-4 border-4 border-white shadow-md">
                <i class="fas fa-user"></i>
            </div>

            <!-- Identitas -->
            <h2 class="text-xl font-bold text-gray-900">{{ $siswa->name }}</h2>
            <p class="text-sm text-gray-500 font-mono mt-1">NIS: {{ $siswa->nis }}</p>
            <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md mt-2">{{ $siswa->siswakelas->first()?->kelas?->nama_kelas ?? 'Belum ada kelas' }}</span>

            <!-- Tombol Aksi -->
            <div class="w-full mt-6 space-y-3">
                <button class="w-full bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm py-2.5 px-4 rounded-xl transition-colors flex items-center justify-center gap-2 shadow-sm shadow-sky-100">
                    <i class="fas fa-pen text-xs"></i> Edit Profil
                </button>
                <label class="w-full cursor-pointer bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold text-sm py-2.5 px-4 rounded-xl transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-camera text-xs"></i> Upload Foto
                    <input type="file" class="hidden" accept="image/*">
                </label>
            </div>
        </div>

        <!-- Kolom Kanan: Informasi Pribadi -->
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                <i class="fas fa-id-card text-sky-500"></i> Informasi Pribadi
            </h3>

            <div class="space-y-0">
                <!-- NIS -->
                <div class="flex justify-between items-center py-4 border-b border-gray-100">
                    <span class="text-sm text-gray-500 font-medium">NIS</span>
                    <span class="text-sm font-semibold text-gray-900 font-mono">{{ $siswa->nis }}</span>
                </div>

                <!-- Nama Lengkap -->
                <div class="flex justify-between items-center py-4 border-b border-gray-100">
                    <span class="text-sm text-gray-500 font-medium">Nama Lengkap</span>
                    <span class="text-sm font-semibold text-gray-900">{{ $siswa->name }}</span>
                </div>

                <!-- Kelas -->
                <div class="flex justify-between items-center py-4 border-b border-gray-100">
                    <span class="text-sm text-gray-500 font-medium">Kelas</span>
                    <span class="text-sm font-semibold text-gray-900">{{ $siswa->siswakelas->first()?->kelas?->nama_kelas ?? 'Belum ada kelas' }}</span>
                </div>

                <!-- Jenis Kelamin -->
                <div class="flex justify-between items-center py-4 border-b border-gray-100">
                    <span class="text-sm text-gray-500 font-medium">Jenis Kelamin</span>
                    <span class="text-sm font-semibold text-gray-900">{{ $siswa->jenis_kelamin }}</span>
                </div>

                <!-- Telepon -->
                <div class="flex justify-between items-center py-4 border-b border-gray-100">
                    <span class="text-sm text-gray-500 font-medium">Telepon</span>
                    <span class="text-sm font-semibold text-gray-900 font-mono">{{ $siswa->no_hp }}</span>
                </div>

                <!-- Orang Tua -->
                <div class="flex justify-between items-center py-4 border-b border-gray-100">
                    <span class="text-sm text-gray-500 font-medium">Orang Tua</span>
                    <span class="text-sm font-semibold text-gray-900">Hasan Basri</span>
                </div>

                <!-- Alamat -->
                <div class="flex justify-between items-start py-4">
                    <span class="text-sm text-gray-500 font-medium flex-shrink-0 pt-0.5">Alamat</span>
                    <span class="text-sm font-semibold text-gray-900 text-right ml-4">{{ $siswa->tempat_lahir }}</span>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection