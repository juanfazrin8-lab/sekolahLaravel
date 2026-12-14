@extends('layouts.murid')

@section('admin-content')

@include('admin.header', [
    'title' => 'Nilai Murid',
    'name' => 'Ahmad Fauzi',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Nilai Murid</h1>
        <p class="text-gray-500 text-sm mt-1">Hasil evaluasi akademik semester ini</p>
    </div>

    <!-- 3 Kartu Statistik -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        <!-- Rata-rata -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-sky-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Rata-rata</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900"> {{ $rataRata ?? 0 }}</div>
        </div>

        <!-- Tertinggi -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-emerald-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-arrow-up"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Tertinggi</div>
            <div class="text-3xl font-black tracking-tight leading-none text-emerald-700"> {{ $tertinggi ?? 0 }}</div>
        </div>

        <!-- Terendah -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-amber-500 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-arrow-down"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Terendah</div>
            <div class="text-3xl font-black tracking-tight leading-none text-amber-700"> {{ $terendah ?? 0 }}</div>
        </div>

    </section>

    <!-- Tabel Nilai -->
    <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
        <h3 class="text-base font-bold text-gray-900 mb-5">Nilai Semester Genap 2024/2025</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Tugas</th>
                        <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">UTS</th>
                        <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">UAS</th>
                        <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Nilai Akhir</th>
                        <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Grade</th>
                        <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    
                    @foreach($nilais as $nilai)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-3 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                        <td class="py-4 px-3 text-sm font-semibold text-gray-900">{{ $nilai->pengajaran->mapel->nama_mapel }}</td>
                        <td class="py-4 px-3 text-sm text-gray-600 text-center">{{ $nilai->tugas }}</td>
                        <td class="py-4 px-3 text-sm text-gray-600 text-center">{{ $nilai->uts }}</td>
                        <td class="py-4 px-3 text-sm text-gray-600 text-center">{{ $nilai->uas }}</td>
                        <td class="py-4 px-3 text-sm font-bold text-gray-900 text-center">{{ $nilai->nilai_akhir }}
                        <td class="py-4 px-3 text-center"><span class="bg-sky-50 text-sky-700 text-xs font-bold px-2.5 py-1 rounded-md">B</span></td>
                        <td class="py-4 px-3 text-center">
                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tuntas
                            </span>
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        <!-- Tombol Download -->
        <div class="mt-6 flex justify-end">
            <button class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
                <i class="fas fa-download text-xs"></i> Download Rapor
            </button>
        </div>

    </div>

</div>

@endsection