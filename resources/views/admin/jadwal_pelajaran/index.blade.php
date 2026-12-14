@extends('layouts.admin')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Jadwal Pelajaran',
        'name' => 'Admin',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <p class="text-gray-500 text-sm mt-1">Kelola jadwal & ruang pelajaran</p>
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

            <!-- Filter Section -->
            <div class="flex flex-col md:flex-row gap-3 mb-5">
                <select
                    class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                    <option value="">Semua Hari</option>

                    @foreach ($jadwals->unique('hari') as $item)
                        <option value="{{ $item->hari }}">
                            {{ $item->hari }}
                        </option>
                    @endforeach

                </select>
                <select
                    class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                    <option value="">Semua Kelas</option>

                    @foreach ($jadwals->unique('pengajaran.kelas.id') as $jadwal)
                        <option value="{{ $jadwal->pengajaran->kelas->id }}">
                            {{ $jadwal->pengajaran->kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
                <select
                    class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                    <option value="">Semua Ruang</option>
                    @foreach ($jadwals->unique('ruang') as $jadwal)
                        <option value="{{ $jadwal->ruang }}">
                            {{ $jadwal->ruang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Hari</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Jam</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Mapel</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Guru</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Ruang</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($jadwals as $jadwal)
                            <!-- Jadwal 1 -->
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-4 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                                <td class="py-4 px-4">
                                    <span
                                        class="bg-sky-50 text-sky-700 text-xs font-bold px-2.5 py-1 rounded-md">{{ $jadwal->hari }}</span>
                                </td>
                                <td class="py-4 px-4 text-sm text-gray-600 font-mono">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                                <td class="py-4 px-4 text-sm font-semibold text-gray-900">{{ $jadwal->pengajaran->mapel->nama_mapel }}</td>
                                <td class="py-4 px-4 text-sm text-gray-600">{{ $jadwal->pengajaran->guru->name }}</td>
                                <td class="py-4 px-4">
                                    <span
                                        class="bg-violet-50 text-violet-700 text-xs font-semibold px-2.5 py-1 rounded-md">{{ $jadwal->ruang }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">{{ $jadwal->pengajaran->kelas->nama_kelas }}</span>
                                </td>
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
