@extends('layouts.admin')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Mata Pelajaran',
        'name' => 'Admin',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <p class="text-gray-500 text-sm mt-1">Kelola mata pelajaran & jam mengajar</p>
            </div>
            <button
                class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
                <i class="fas fa-plus text-xs"></i>
                Tambah
            </button>
        </div>

        <!-- Table Card -->
        <div
            class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">

            <!-- Search Bar -->
            <div class="mb-5">
                <div class="relative w-full md:w-1/3">
                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400 text-sm"></i>
                    </div>
                    <input type="text" placeholder="Cari pelajaran..."
                        class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 transition-colors">
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Kode</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Guru</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Jam</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mataPelajarans as $pelajaran)
                            <!-- Pelajaran 1 -->
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-4 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                                <td class="py-4 px-4">
                                    <span
                                        class="bg-slate-100 text-slate-800 text-xs font-bold px-2.5 py-1 rounded-md">{{ $pelajaran->kode_mapel }}</span>
                                </td>
                                <td class="py-4 px-4 text-sm font-semibold text-gray-900">{{ $pelajaran->nama_mapel }}</td>
                                <td class="py-4 px-4 text-sm text-gray-600">
                                    {{ $pelajaran->pengajarans->first()?->guru->name ?? '-' }}
                                </td>
                                <td class="py-4 px-4 text-sm text-gray-600">{{ substr($pelajaran->jam_mulai, 0, 5) }} - {{ substr($pelajaran->jam_selesai, 0, 5) }}</td>
                                <td class="py-4 px-4">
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
