@extends('layouts.admin')

@section('admin-content')

@include('admin.header', [
    'title' => 'Absensi Siswa',
    'name' => 'Admin',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <p class="text-gray-500 text-sm mt-1">Rekap kehadiran & status absensi harian</p>
        </div>
        <a href="" class="bg-green-500 w-auto flex items-center justify-center text-white py-2 px-4 rounded-lg hover:bg-green-600 transition-colors duration-300"> + Tambah</a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-4 md:grid-cols-4 gap-4 mb-6">
        <!-- Hadir -->
        <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm text-gray-500 font-medium">Hadir</p>
                <p class="text-xl font-bold text-gray-900">67%</p>
                <div class="w-full bg-gray-100 rounded-full h-1.5 mt-2">
                    <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 67%"></div>
                </div>
            </div>
        </div>

        <!-- Izin -->
        <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm text-gray-500 font-medium">Izin</p>
                <p class="text-xl font-bold text-gray-900">17%</p>
                <div class="w-full bg-gray-100 rounded-full h-1.5 mt-2">
                    <div class="bg-sky-500 h-1.5 rounded-full" style="width: 17%"></div>
                </div>
            </div>
        </div>

        <!-- Sakit -->
        <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fas fa-medkit"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm text-gray-500 font-medium">Sakit</p>
                <p class="text-xl font-bold text-gray-900">8%</p>
                <div class="w-full bg-gray-100 rounded-full h-1.5 mt-2">
                    <div class="bg-amber-500 h-1.5 rounded-full" style="width: 8%"></div>
                </div>
            </div>
        </div>

        <!-- Alfa -->
        <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm text-gray-500 font-medium">Alfa</p>
                <p class="text-xl font-bold text-gray-900">8%</p>
                <div class="w-full bg-gray-100 rounded-full h-1.5 mt-2">
                    <div class="bg-rose-500 h-1.5 rounded-full" style="width: 8%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
        
        <!-- Filter Section -->
        <div class="flex flex-col md:flex-row gap-3 mb-5">
            <select class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                <option>Semua Kelas</option>
                @foreach ($absensis->unique('pengajaran.kelas.id') as $absensi)
                    <option value="{{ $absensi->pengajaran->kelas->id }}">
                        {{ $absensi->pengajaran->kelas->nama_kelas }}
                    </option>
                    
                @endforeach
                <option>VII - A</option>
               
            </select>
            <input type="date" value="{{ date('Y-m-d') }}" class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full table-fixed text-left">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">NIS</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Ket</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    
                    @foreach ($absensis as $absensi)
                    <!-- Siswa 1 (Hadir) -->
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600 font-mono">{{ $absensi->siswa->nis }}</td>
                        <td class="py-4 px-4 text-sm font-semibold text-gray-900">{{ $absensi->siswa->name }}</td>
                        <td class="py-4 px-4">
                            <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">{{ $absensi->pengajaran->kelas->nama_kelas }}</span>
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-600">{{ $absensi->tanggal }}</td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ ucfirst($absensi->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-400">{{ $absensi->keterangan }}</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center justify-center">
                                <button class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors" title="Edit"><i class="fas fa-pen text-xs"></i></button>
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