@extends('layouts.guru')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Data Nilai Siswa',
        'name' => 'Guru',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Data Nilai Siswa</h1>
                <p class="text-gray-500 text-sm mt-1">Kelola nilai & status ketuntasan belajar siswa</p>
            </div>
            <button
                class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
                <i class="fas fa-plus text-xs"></i>
                Tambah
            </button>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <!-- Rata-rata Keseluruhan -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-sky-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg mb-3">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Rata-rata Keseluruhan</div>
                <div class="text-3xl font-black tracking-tight leading-none text-gray-900">73</div>
            </div>

            <!-- Tuntas (KKM) -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-emerald-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div
                    class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Tuntas (KKM)</div>
                <div class="text-3xl font-black tracking-tight leading-none text-emerald-700">{{ $nilais->where('status', 'tuntas')->count() }}<span
                        class="pl-2 text-sm font-bold text-gray-500">Siswa</span></div>
            </div>

            <!-- Belum Tuntas -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-rose-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg mb-3">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Belum Tuntas</div>
                <div class="text-3xl font-black tracking-tight leading-none text-rose-700 ">{{ $nilais->where('status', 'tidak_tuntas')->count() }} <span
                        class="text-sm font-bold text-gray-500">Siswa</span></div>
            </div>
        </div>

        <!-- Table Card -->
        <div
            class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">

            <!-- Filter Section -->
            <div class="flex flex-col md:flex-row gap-3 mb-5">
                <select
                    class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                    <option>Semua Kelas</option>
                    @foreach ($nilais->unique('pengajaran.kelas') as $nilai)
                        <option>{{ $nilai->pengajaran->kelas->nama_kelas }}</option>
                    @endforeach

                </select>
                <select
                    class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                    <option>Semua Mapel</option>
                    @foreach ($nilais->unique('pengajaran.mapel') as $nilai)
                        
                    <option>{{ $nilai->pengajaran->mapel->nama_mapel }}</option>
                    @endforeach
                   
                </select>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">NIS</th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">MTK
                            </th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">BIN
                            </th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">IPA
                            </th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Total
                            </th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Grade
                            </th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">
                                Status</th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($nilais as $nilai)
                            

                        <!-- Siswa 1 (Tuntas) -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-3 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                            <td class="py-4 px-3 text-sm text-gray-600 font-mono">{{ $nilai->siswa->nis }}</td>
                            <td class="py-4 px-3 text-sm font-semibold text-gray-900">{{ $nilai->siswa->name }}</td>
                            <td class="py-4 px-3"><span
                                    class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $nilai->pengajaran->kelas->nama_kelas }}</span></td>
                            <td class="py-4 px-3 text-sm text-gray-600 text-center">{{$nilai->tugas }}</td>
                            <td class="py-4 px-3 text-sm text-gray-600 text-center">{{$nilai->tugas }}</td>
                            <td class="py-4 px-3 text-sm text-gray-600 text-center">{{$nilai->tugas }}</td>
                            <td class="py-4 px-3 text-sm text-gray-600 text-center">{{$nilai->nilai_akhir }}</td>
                            <td class="py-4 px-3 text-center"><span
                                    class="bg-sky-50 text-sky-700 text-xs font-bold px-2.5 py-1 rounded-md">{{ $nilai->grade }}</span></td>
                            <td class="py-4 px-3 text-center">
                                <span
                                    class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ $nilai->status }}
                                </span>
                            </td>
                            <td class="py-4 px-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button
                                        class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors"
                                        title="Edit"><i class="fas fa-pen text-xs"></i></button>
                                    <button
                                        class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors"
                                        title="Hapus"><i class="fas fa-trash text-xs"></i></button>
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
