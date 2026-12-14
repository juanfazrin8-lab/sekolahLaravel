@extends('layouts.guru')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Absensi Siswa',
        'name' => 'Guru',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Absensi Siswa</h1>
                <p class="text-gray-500 text-sm mt-1">Rekap kehadiran harian siswa</p>
            </div>
            <button
                class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
                <i class="fas fa-plus text-xs"></i>
                Tambah
            </button>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <!-- Hadir -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-emerald-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div
                    class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Hadir</div>
                <div class="text-2xl font-black tracking-tight leading-none text-gray-900">{{ $absens->where('status','hadir')->count() }}</div>
            </div>

            <!-- Sakit -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-amber-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg mb-3">
                    <i class="fas fa-medkit"></i>
                </div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Sakit</div>
                <div class="text-2xl font-black tracking-tight leading-none text-gray-900">{{ $absens->where('status','sakit')->count() }}</div>
            </div>

            <!-- Izin -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-sky-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg mb-3">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Izin</div>
                <div class="text-2xl font-black tracking-tight leading-none text-gray-900">{{ $absens->where('status','izin')->count() }}</div>
            </div>

            <!-- Alfa -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-rose-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg mb-3">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Alfa</div>
                <div class="text-2xl font-black tracking-tight leading-none text-gray-900">{{ $absens->where('status','alpha')->count() }} </div>
            </div>
        </div>

        <!-- Table Card -->
        <div
            class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">

            <!-- Filter Section -->
            <div class="flex flex-col md:flex-row gap-3 mb-5">
                <input type="date" value="2025-01-25"
                    class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                <select
                    class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                    <option>Semua Kelas</option>
                    @foreach ($absens->unique('pengajaran.kelas') as $absen)
                    <option>{{$absen->pengajaran->kelas->nama_kelas }}</option>
                    @endforeach
                   
                </select>
                <select
                    class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                    <option>Semua Status</option>
                    @foreach ($absens->unique('status') as $absen)
                        
                    <option>{{ $absen->status }}</option>
                    @endforeach
                    
                </select>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">NIS</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">
                                Status</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Keterangan</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($absens as $absen)
                            <!-- Siswa 1 (Hadir) -->
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-4 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                                <td class="py-4 px-4 text-sm text-gray-600 font-mono">{{ $absen->siswa->nis }}</td>
                                <td class="py-4 px-4 text-sm font-semibold text-gray-900">{{ $absen->siswa->name }}</td>
                                <td class="py-4 px-4"><span
                                        class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $absen->pengajaran->kelas->nama_kelas }}</span></td>
                                <td class="py-4 px-4 text-sm text-gray-600">{{ $absen->tanggal }}</td>
                                <td class="py-4 px-4 text-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ $absen->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm text-gray-400">{{ $absen->keterangan }}</td>
                                <td class="py-4 px-4 text-center">
                                    <button
                                        class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 inline-flex items-center justify-center transition-colors"
                                        title="Edit"><i class="fas fa-pen text-xs"></i></button>
                                </td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>
            </div>

        </div>

    </div>
@endsection
