@extends('layouts.murid')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Laporan Absensi',
        'name' => 'Ahmad Fauzi',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <!-- Header Section -->
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Laporan Absensi</h1>
            <p class="text-gray-500 text-sm mt-1">Catatan kehadiran Anda</p>
        </div>

        <!-- 4 Kartu Statistik -->
        <section class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

            <!-- Hadir -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-emerald-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div
                    class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Hadir</div>
                <div class="text-3xl font-black tracking-tight leading-none text-gray-900">
                    {{ $absensis->where('status', 'hadir')->count() }}<span class="text-sm font-bold text-emerald-600">/
                        80%</span></div>
            </div>

            <!-- Sakit -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-amber-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg mb-3">
                    <i class="fas fa-medkit"></i>
                </div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Sakit</div>
                <div class="text-3xl font-black tracking-tight leading-none text-gray-900">
                    {{ $absensis->where('status', 'sakit')->count() }} <span class="text-sm font-bold text-amber-600">/
                        10%</span></div>
            </div>

            <!-- Izin -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-violet-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div
                    class="w-11 h-11 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center text-lg mb-3">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Izin</div>
                <div class="text-3xl font-black tracking-tight leading-none text-gray-900">
                    {{ $absensis->where('status', 'izin')->count() }} <span class="text-sm font-bold text-violet-600">/
                        10%</span></div>
            </div>

            <!-- Alfa -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-rose-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg mb-3">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Alfa</div>
                <div class="text-3xl font-black tracking-tight leading-none text-gray-900">
                    {{ $absensis->where('status', 'alpha')->count() }} <span class="text-sm font-bold text-rose-600">/
                        0%</span></div>
            </div>

        </section>

        <!-- Tabel Riwayat -->
        <div
            class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <h3 class="text-base font-bold text-gray-900 mb-5">Riwayat Kehadiran</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider w-16">No</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">
                                Status</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($absensis as $absensi)
                            <!-- 1 -->
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-4 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                                <td class="py-4 px-4 text-sm text-gray-600 font-mono">{{ $absensi->tanggal }}</td>
                                <td class="py-4 px-4 text-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 {{ $absensi->status_class }} text-xs font-semibold px-2.5 py-1 rounded-md">
                                        <i class="fas fa-check"></i>
                                        {{ ucfirst($absensi->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm text-gray-400">{{ $absensi->keterangan }}</td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
