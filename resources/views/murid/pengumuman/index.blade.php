@extends('layouts.murid')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Pengumuman',
        'name' => 'Murid',
    ])

    <!-- ========== MAIN ========== -->
    <div class="bg-gray-50 p-5 m-6 rounded-2xl h-auto">

        <!-- ===== STAT CARDS ===== -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-8">

            <!-- Pengumuman -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 card-hover shadow-sm border border-gray-100 fade-up fade-up-d1">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fa-solid fa-bullhorn text-blue-600 text-lg"></i>
                    </div>
                    <span
                        class="flex items-center gap-1 text-[10px] font-semibold uppercase tracking-wider text-blue-600 bg-blue-100 px-2 py-1 rounded-full">
                        <i class="fa-solid fa-arrow-trend-up text-[8px]"></i> +2
                    </span>
                </div>
                <p class="text-3xl font-bold text-gray-800 tracking-tight">{{ $totalPengumuman }}</p>
                <p class="text-xs text-gray-500 font-medium mt-0.5">Total Pengumuman</p>
                <div class="mt-3 h-1 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-blue-600 to-blue-400 rounded-full" style="width:100%"></div>
                </div>
            </div>

            <!-- Sedang Aktif -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 card-hover shadow-sm border border-gray-100 fade-up fade-up-d2">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-xl bg-green-100 flex items-center justify-center">
                        <i class="fa-solid fa-circle-check text-green-600 text-lg"></i>
                    </div>
                    <span
                        class="flex items-center gap-1 text-[10px] font-semibold uppercase tracking-wider text-green-700 bg-green-100 px-2 py-1 rounded-full">
                        <i class="fa-solid fa-signal text-[8px]"></i> Live
                    </span>
                </div>
                <p class="text-3xl font-bold text-gray-800 tracking-tight">{{ $sedangAktif }}</p>
                <p class="text-xs text-gray-500 font-medium mt-0.5">Sedang Aktif</p>
                <div class="mt-3 h-1 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-green-600 to-green-400 rounded-full" style="width:83%"></div>
                </div>
            </div>

            <!-- Draft -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 card-hover shadow-sm border border-gray-100 fade-up fade-up-d3">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-xl bg-yellow-100 flex items-center justify-center">
                        <i class="fa-solid fa-file-pen text-yellow-600 text-lg"></i>
                    </div>
                    <span
                        class="flex items-center gap-1 text-[10px] font-semibold uppercase tracking-wider text-yellow-700 bg-yellow-100 px-2 py-1 rounded-full">
                        <i class="fa-solid fa-clock text-[8px]"></i> Pending
                    </span>
                </div>
                <p class="text-3xl font-bold text-gray-800 tracking-tight">{{ $draft }}</p>
                <p class="text-xs text-gray-500 font-medium mt-0.5">Draft</p>
                <div class="mt-3 h-1 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-yellow-500 to-yellow-400 rounded-full" style="width:17%"></div>
                </div>
            </div>

            <!-- Prioritas Tinggi -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 card-hover shadow-sm border border-gray-100 fade-up fade-up-d4">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center">
                        <i class="fa-solid fa-triangle-exclamation text-red-600 text-lg"></i>
                    </div>
                    <span
                        class="flex items-center gap-1 text-[10px] font-semibold uppercase tracking-wider text-red-600 bg-red-100 px-2 py-1 rounded-full">
                        <i class="fa-solid fa-fire text-[8px]"></i> Urgent
                    </span>
                </div>
                <p class="text-3xl font-bold text-gray-800 tracking-tight">{{ $prioritasTinggi }}</p>
                <p class="text-xs text-gray-500 font-medium mt-0.5">Prioritas Tinggi</p>
                <div class="mt-3 h-1 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-red-600 to-red-400 rounded-full" style="width:33%"></div>
                </div>
            </div>

        </div>

        <!-- ===== TOOLBAR ===== -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 mb-6 shadow-sm border border-gray-100 fade-up fade-up-d5">
            <div class="flex flex-col lg:flex-row gap-3 items-stretch lg:items-center">

                <!-- Search -->
                <form action="{{ route('pengumuman_murid') }}" method="GET">

                    <div class="flex flex-col sm:flex-row gap-3">

                        <!-- Search -->
                        <div class="relative flex-1 w-[800px]">
                            <i
                                class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                            </i>

                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari pengumuman..."
                                class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm">
                        </div>

                        <!-- Status -->
                        <select name="status" class="px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-sm">

                            <option value="">Semua Status</option>

                            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                        </select>

                        <button type="submit" class="px-5 py-3 bg-blue-600 text-white rounded-xl">
                            Cari
                        </button>

                    </div>

                </form>

            </div>
        </div>

        <!-- ===== LIST HEADER ===== -->
        <div class="bg-white rounded-t-2xl px-5 sm:px-6 py-3 border-b border-gray-200 shadow-sm fade-up fade-up-d6">
            <div class="hidden md:grid grid-cols-12 gap-4 text-[11px] font-bold uppercase tracking-widest text-gray-500">
                <div class="col-span-5">Pengumuman</div>
                <div class="col-span-3">Label</div>
                <div class="col-span-2">Tanggal</div>
            </div>
            <!-- Mobile label -->
            <p class="md:hidden text-[11px] font-bold uppercase tracking-widest text-gray-500">Daftar Pengumuman</p>
        </div>

        <!-- ===== LIST ITEMS ===== -->
        <div
            class="bg-white rounded-b-2xl overflow-hidden divide-y divide-gray-100 shadow-sm border border-t-0 border-gray-100">

            @foreach ($pengumumans as $pengumuman)
                <!-- ── Item 1 ── -->
                <div class="px-5 sm:px-6 py-5 hover:bg-gray-50 transition-colors fade-up fade-up-d6">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">

                        <!-- Title -->
                        <div class="col-span-5">
                            <div class="flex items-center gap-3.5">
                                <div
                                    class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-chalkboard-user text-blue-600"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-gray-800 text-sm truncate">{{ $pengumuman->judul }}</p>
                                    <p class="text-[11px] text-gray-400 mt-0.5 font-mono">{{ $pengumuman->isi }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Labels -->
                        <div class="col-span-3 flex flex-wrap gap-1.5">
                            <span
                                class="inline-flex items-center gap-1.5 text-[11px] font-semibold px-2.5 py-1 rounded-full
                               {{ $pengumuman->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">

                                <i
                                    class="fa-solid {{ $pengumuman->status === 'aktif' ? 'fa-circle-check' : 'fa-pen' }} text-[8px]"></i>

                                {{ ucfirst($pengumuman->status) }}
                            </span>
                        </div>

                        <!-- Date -->
                        <div class="col-span-2">
                            <p class="text-sm text-gray-600 flex items-center gap-2">
                                <i class="fa-regular fa-calendar text-gray-400 text-xs"></i>
                                <span>25 Nov 2024</span>
                            </p>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
