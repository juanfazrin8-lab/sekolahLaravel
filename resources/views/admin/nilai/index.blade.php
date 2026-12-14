@extends('layouts.admin')

@section('admin-content')

@include('admin.header', [
    'title' => 'Data Nilai',
    'name' => 'Admin',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Data Nilai</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola nilai & rapor siswa</p>
        </div>
        <button class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
            <i class="fas fa-plus text-xs"></i>
            Tambah
        </button>
    </div>

    <!-- Table Card -->
    <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
        
        <!-- Filter Section -->
        <div class="flex flex-col md:flex-row gap-3 mb-5">
            <select class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                <option>Semua Kelas</option>
                @foreach ($nilais->unique('siswa.kelas') as $nilai)
                    <option>{{ $nilai->siswa->kelas->first()?->nama_kelas }}</option>
                @endforeach
            </select>
            <select class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                <option>Semua Mapel</option>
                @foreach ($nilais->unique('pengajaran.mapel') as $nilai)
                    <option>{{ $nilai->pengajaran->mapel->nama_mapel }}</option>
                @endforeach
            </select>
            <button class="w-full md:w-auto py-2.5 px-5 text-sm border border-gray-200 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 font-semibold transition-colors flex items-center justify-center gap-2">
                <i class="fas fa-print text-xs"></i>
                Cetak Raport
            </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">NIS</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Mapel</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Tugas</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">UTS</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">UAS</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Rata-rata</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Grade</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($nilais as $nilai)
                    <!-- Nilai 1 -->
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600 font-mono">{{ $nilai->siswa->nis }}</td>
                        <td class="py-4 px-4 text-sm font-semibold text-gray-900">{{ $nilai->siswa->name }}</td>
                        <td class="py-4 px-4">
                            <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">{{ $nilai->siswa->kelas->first()->nama_kelas }}</span>
                        </td>
                        <td class="py-4 px-4 text-sm text-gray-600">{{ $nilai->pengajaran->mapel->nama_mapel }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600 text-center">{{ $nilai->tugas }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600 text-center">{{ $nilai->uts }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600 text-center">{{ $nilai->uas }}</td>
                        <td class="py-4 px-4 text-sm font-bold text-gray-900 text-center">{{ $nilai->nilai_akhir }}</td>
                        <td class="py-4 px-4 text-center">
                            <span class="bg-sky-50 text-sky-700 text-xs font-bold px-2.5 py-1 rounded-md">{{ $nilai->grade }}</span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center justify-center gap-1">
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