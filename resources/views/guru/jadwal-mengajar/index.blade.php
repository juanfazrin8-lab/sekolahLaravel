@extends('layouts.guru')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Jadwal Mengajar',
        'name' => 'Guru',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <!-- Header Section -->
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Sistem Jadwal</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola & pantau jadwal mengajar Anda</p>
        </div>

        <!-- Kartu Ringkasan Kelas -->

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

            <!-- Kelas VII - A -->
            @foreach ($jadwals as $jadwal)
                <div
                    class="bg-white border border-gray-200 rounded-2xl p-5 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
                    <div class="flex items-center justify-between mb-4">

                        <h3 class="text-lg font-bold text-gray-900">{{ $jadwal->pengajaran->kelas->nama_kelas }}</h3>

                        <span
                            class="bg-sky-50 text-sky-700 text-xs font-bold px-2.5 py-1 rounded-md">{{ $jadwal->pengajaran->mapel->nama_mapel }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500">Siswa</p>
                            <p class="text-lg font-bold text-gray-900">{{ $jadwal->pengajaran->siswa->user_id }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500">Pertemuan</p>
                            <p class="text-lg font-bold text-gray-900">2x / Minggu</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500">Rata-rata</p>
                            <p class="text-lg font-bold text-sky-700">
                                {{ round($jadwal->pengajaran->nilai->avg('nilai_akhir') ?? 0) }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-500">Kehadiran</p>
                            <p class="text-lg font-bold text-emerald-700">
                                {{ $jadwal->pengajaran->absensis->count() > 0
                                    ? round(
                                        ($jadwal->pengajaran->absensis->where('status', 'hadir')->count() / $jadwal->pengajaran->absensis->count()) *
                                            100,
                                    )
                                    : 0 }}%
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-door-open text-gray-400 text-xs"></i>
                        <span>Ruang R - 101</span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Jadwal Lengkap Mingguan -->
        <div
            class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <h3 class="text-base font-bold text-gray-900 mb-5">Jadwal Lengkap Mingguan</h3>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Hari</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Waktu</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Ruang</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Siswa</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($jadwals as $jadwal)
                            

                        <!-- Senin 1 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-4">
                                <span class="bg-sky-50 text-sky-700 text-xs font-bold px-2.5 py-1 rounded-md">{{ $jadwal->hari }}</span>
                            </td>
                            <td class="py-4 px-4 text-sm text-gray-600 font-mono">{{ $jadwal->jam_mulai }}- {{ $jadwal->jam_selesai }}</td>
                            <td class="py-4 px-4">
                                <span class="text-sm font-semibold text-gray-900">{{ $jadwal->pengajaran->kelas->nama_kelas }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="bg-violet-50 text-violet-700 text-xs font-semibold px-2.5 py-1 rounded-md">{{ $jadwal->ruang }}</span>
                            </td>
                            <td class="py-4 px-4 text-sm text-gray-600">{{ $jadwal->pengajaran->siswa->user_id }}</td>
                        </tr>

                        @endforeach


                       

                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
