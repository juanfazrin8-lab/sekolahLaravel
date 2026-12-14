@extends('layouts.admin')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Daftar Siswa',
        'name' => 'Admin',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <p class="text-gray-500 text-sm mt-1">Kelola data siswa sekolah</p>
            </div>

        </div>

        <!-- Table Card -->
        <div
            class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">

            <!-- Search & Filter -->
            <form action="{{ route('siswa_admin') }}" method="GET">
                <div class="flex flex-col md:flex-row gap-3 mb-5">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400 text-sm"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama atau nis siswa..."
                            class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 transition-colors">

                        <a href="{{ route('siswa_admin') }}"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center
            text-gray-400 hover:text-sky-600 transition-colors"
                            title="Reset pencarian">
                            <i class="fas fa-sync-alt text-sm"></i>
                        </a>
                    </div>
                    <select name="kelas" onchange="this.form.submit()"
                        class="w-full md:w-48 py-2.5 px-4 text-sm border border-gray-200 rounded-xl
    focus:outline-none focus:ring-2 focus:ring-sky-500
    focus:border-transparent bg-gray-50 text-gray-600 transition-colors">

                        <option value="">Semua Kelas</option>

                        @foreach ($kelas as $item)
                            <option value="{{ $item->id }}" {{ request('kelas') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kelas }}
                            </option>
                        @endforeach

                    </select>
                </div>
            </form>
            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">NIS</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">JK</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswas as $siswa)
                            <!-- Siswa 1 -->
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-4 text-sm text-gray-500 font-medium"> {{ $loop->iteration }}</td>
                                <td class="py-4 px-4 text-sm text-gray-600 font-mono">{{ $siswa->nis }}</td>
                                <td class="py-4 px-4 text-sm font-semibold text-gray-900">{{ $siswa->user->name }}</td>
                                <td class="py-4 px-4 text-sm text-gray-600">
                                    @foreach ($siswa->kelas as $kelas)
                                        {{ $kelas->nama_kelas }}
                                    @endforeach
                                </td>
                                <td class="py-4 px-4"><span
                                        class="bg-sky-50 text-sky-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $siswa->jenis_kelamin }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ $siswa->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('siswa_admin.show', $siswa->id) }}"
                                            class="w-8 h-8 rounded-lg hover:bg-sky-50 text-gray-400 hover:text-sky-600 flex items-center justify-center transition-colors"
                                            title="Detail"><i class="fas fa-eye text-xs"></i></a>
                                        <a href="{{ route('siswa_admin.edit', $siswa->id) }}"
                                            class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors"
                                            title="Edit"><i class="fas fa-pen text-xs"></i></a>
                                        <form action="{{ route('siswa_admin.destroy', $siswa->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus siswa ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors"
                                                title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                                        </form>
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
