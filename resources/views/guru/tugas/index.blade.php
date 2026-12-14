@extends('layouts.guru')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Tugas',
        'name' => 'Guru',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Tugas</h1>
                <p class="text-gray-500 text-sm mt-1">Kelola tugas & pantau pengumpulan siswa</p>
            </div>
            <button
                class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
                <i class="fas fa-plus text-xs"></i>
                Tambah
            </button>
        </div>


        <!-- Daftar Kartu Tugas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

            @foreach ($Tugass as $tugas)
                <!-- Tugas 1 (Aktif) -->
                <div
                    class="bg-white border border-gray-200 rounded-2xl p-5 transition-all duration-300 hover:shadow-lg hover:border-gray-300 flex flex-col">
                    <div class="flex justify-between items-center mb-3">
                        <span
                            class="inline-flex items-center gap-1.5 bg-sky-50 text-sky-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> {{ $tugas->status }}
                        </span>
                        <span class="text-xs text-gray-400">{{ $tugas->created_at->format('d-m-Y H:i') }}</span>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 mb-1">{{ $tugas->judul }}</h3>
                    <p class="text-xs text-gray-500 font-semibold mb-2">{{ $tugas->nama_kelas }}</p>
                    <p class="text-sm text-gray-600 mb-4 flex-1">{{ $tugas->deskripsi }}</p>

                    <div class="mb-4">
                        <div class="flex justify-between mb-1">
                            <span class="text-xs font-semibold text-gray-700"> dikumpulkan</span>
                            <span class="text-xs font-semibold text-sky-700">{{ $tugas->pengumpulanTugas->count() }}</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            @php
                                $totalSiswa = $tugas->pengajaran->siswa->count();
                                $sudahKumpul = $tugas->pengumpulanTugas->count();

                                $persentase = $totalSiswa > 0 ? round(($sudahKumpul / $totalSiswa) * 100) : 0;
                            @endphp
                            <div class="bg-sky-500 h-2 rounded-full" style="width: {{ $persentase }}%"></div>
                        </div>
                    </div>
                    {{-- @endforeach --}}

                    <!-- Tombol Aksi Kartu -->
                    <div class="flex items-center gap-2 mt-auto pt-4 border-t border-gray-100 ">
                        <button
                            class="flex-1 py-2 px-3 text-sm font-semibold rounded-xl bg-red-500 text-white hover:bg-slate-100 transition-colors flex items-center justify-center gap-2 border border-slate-200">
                            <i class="fas fa-file-alt text-xs"></i> {{ $tugas->file }}
                        </button>
                        <button
                            class="w-9 h-9 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors"
                            title="Edit"><i class="fas fa-pen text-xs"></i></button>
                        <button
                            class="w-9 h-9 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors"
                            title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                    </div>
                </div>
            @endforeach



        </div>

        <!-- Tabel Daftar Pengumpulan Per Siswa -->
        <div
            class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <h3 class="text-base font-bold text-gray-900 mb-5">Daftar Pengumpulan Per Siswa</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tugas</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Siswa</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">
                                Status</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($Tugass as $tugas)
                            <!-- Baris 1 -->
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-4 text-sm font-semibold text-gray-900">{{ $tugas->judul }}</td>
                                <td class="py-4 px-4"><span
                                        class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $tugas->pengajaran->kelas->nama_kelas }}
                                    </span></td>
                                <td class="py-4 px-4 text-sm text-gray-600">{{ $tugas->pengumpulanTugas->first()->siswa->name ?? 'belum diumpulkan' }}</td>
                                <td class="py-4 px-4 text-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                        <i class="fas fa-check text-emerald-500"></i> {{ $tugas->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <button
                                        class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 inline-flex items-center justify-center transition-colors"
                                        title="Edit Status"><i class="fas fa-pen text-xs"></i></button>
                                </td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
