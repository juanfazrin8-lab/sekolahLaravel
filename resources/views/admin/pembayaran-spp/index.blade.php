@extends('layouts.admin')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Pembayaran SPP',
        'name' => 'Admin',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Daftar Pembayaran SPP</h1>
                <p class="text-gray-500 text-sm mt-1">Kelola pembayaran SPP bulanan siswa</p>
            </div>
            <button
                class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
                <i class="fas fa-plus text-xs"></i>
                Tambah
            </button>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <!-- Total Tagihan -->
            <div
                class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-xl">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Tagihan</p>
                    <p class="text-xl font-bold text-gray-900">Rp4.250.000</p>
                </div>
            </div>

            <!-- Sudah Dibayar -->
            <div
                class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Sudah Dibayar</p>
                    <p class="text-xl font-bold text-emerald-700">Rp2.750.000</p>
                </div>
            </div>

            <!-- Belum Dibayar -->
            <div
                class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Belum Dibayar</p>
                    <p class="text-xl font-bold text-rose-700">Rp1.500.000</p>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div
            class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">

            <!-- Filter Section -->
            <div class="flex flex-col md:flex-row gap-3 mb-5">
                <select
                    class="w-full md:w-44 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 text-gray-600 transition-colors">
                    <option>Semua Status</option>
                    @foreach ($spps->unique('status') as $spp)
                        <option value=" $spp->status }}">
                            {{ str_replace('_', ' ', ucfirst($spp->status)) }}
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
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">NIS</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Jenis</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Jumlah</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tgl</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Bukti
                            </th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($spps as $spp)
                            
                        <!-- Pembayaran 1 (Lunas) -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-4 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                            <td class="py-4 px-4 text-sm text-gray-600 font-mono">{{ $spp->siswa->nis }}</td>
                            <td class="py-4 px-4 text-sm font-semibold text-gray-900">{{ $spp->siswa->name }}</td>
                            <td class="py-4 px-4 text-sm text-gray-600">{{ $spp->bulan }}</td>
                            <td class="py-4 px-4 text-sm font-semibold text-gray-900 font-mono">{{ $spp->jumlah }}</td>
                            <td class="py-4 px-4">
                                <span
                                    class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ $spp->status }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-sm text-gray-600">{{ $spp->tanggal_bayar }}</td>
                            <td class="py-4 px-4 text-center">
                                <button
                                    class="w-8 h-8 rounded-lg hover:bg-sky-50 text-sky-600 flex items-center justify-center transition-colors mx-auto"
                                    title="Lihat Bukti"><i class="fas fa-image text-xs"></i>{{ $spp->bukti }}</button>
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
