@extends('layouts.murid')

@section('admin-content')

@include('admin.header', [
    'title' => 'Jadwal Pelajaran',
    'name' => 'Ahmad Fauzi',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Jadwal Pelajaran</h1>
        <p class="text-gray-500 text-sm mt-1">Jadwal mata pelajaran mingguan kelas Anda</p>
    </div>

    <!-- Info Kelas -->
    <div class="mb-6">
        <div class="inline-flex items-center gap-2 bg-white border border-gray-200 rounded-xl py-2 px-4 text-sm text-gray-600 font-semibold shadow-sm">
            <i class="fas fa-graduation-cap text-sky-500"></i> Kelas VII - A &bull; Tahun Ajaran 2024/2025
        </div>
    </div>

    <!-- Tabel Jadwal Card -->
    <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-max">
                <thead>
                    <tr>
                        <th class="py-3 px-4 border-b border-gray-200 bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider w-40">Waktu</th>
                        <th class="py-3 px-4 border-b border-gray-200 bg-sky-50 text-xs font-bold text-sky-700 uppercase tracking-wider text-center">Senin</th>
                        <th class="py-3 px-4 border-b border-gray-200 bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Selasa</th>
                        <th class="py-3 px-4 border-b border-gray-200 bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Rabu</th>
                        <th class="py-3 px-4 border-b border-gray-200 bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Kamis</th>
                        <th class="py-3 px-4 border-b border-gray-200 bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Jumat</th>
                    </tr>
                </thead>
                <tbody>
                    
                    @foreach ($jadwals as $jadwal)
                        
                   
                    <!-- Jam 1 -->
                    <tr>
                        <td class="py-4 px-4 border-b border-gray-100 text-sm font-mono font-semibold text-gray-700 align-top bg-gray-50">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                        <td class="py-4 px-4 border-b border-gray-100 align-top text-center border-l border-r border-gray-50">
                            <div class="text-sm font-bold text-gray-900">{{ $jadwal->pengajaran->mapel->nama_mapel }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $jadwal->pengajaran->guru->name }}</div>
                            <div class="mt-2"><span class="bg-violet-50 text-violet-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $jadwal->ruang }}</span></div>
                        </td>
                        <td class="py-4 px-4 border-b border-gray-100 align-top text-center border-r border-gray-50">
                            <div class="text-sm font-bold text-gray-900">{{ $jadwal->pengajaran->mapel->nama_mapel }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $jadwal->pengajaran->guru->name }}</div>
                            <div class="mt-2"><span class="bg-violet-50 text-violet-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $jadwal->ruang }}</span></div>
                        </td>
                        <td class="py-4 px-4 border-b border-gray-100 align-top text-center border-r border-gray-50">
                            <div class="text-sm font-bold text-gray-900">{{ $jadwal->pengajaran->mapel->nama_mapel }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $jadwal->pengajaran->guru->name }}</div>
                            <div class="mt-2"><span class="bg-violet-50 text-violet-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $jadwal->ruang }}</span></div>
                        </td>
                        <td class="py-4 px-4 border-b border-gray-100 align-top text-center border-r border-gray-50">
                            <div class="text-sm font-bold text-gray-900">{{ $jadwal->pengajaran->mapel->nama_mapel }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $jadwal->pengajaran->guru->name }}</div>
                            <div class="mt-2"><span class="bg-violet-50 text-violet-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $jadwal->ruang }}</span></div>
                        </td>
                        <td class="py-4 px-4 border-b border-gray-100 align-top text-center border-r border-gray-50">
                            <div class="text-sm font-bold text-gray-900">{{ $jadwal->pengajaran->mapel->nama_mapel }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $jadwal->pengajaran->guru->name }}</div>
                            <div class="mt-2"><span class="bg-amber-50 text-amber-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $jadwal->ruang }}</span></div>
                        </td>
                    </tr>

                   
         @endforeach

                   

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection