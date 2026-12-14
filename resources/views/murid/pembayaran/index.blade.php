@extends('layouts.murid')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Riwayat Pembayaran',
        'name' => 'Ahmad Fauzi',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <!-- Header Section -->
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Riwayat Pembayaran</h1>
            <p class="text-gray-500 text-sm mt-1">Catatan pembayaran SPP & biaya sekolah</p>
        </div>

        <!-- 2 Kartu Ringkasan -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

            <!-- Sudah Dibayar -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-emerald-500 rounded-2xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Sudah Dibayar</p>
                        <p class="text-2xl font-black tracking-tight text-emerald-700">
                            Rp{{ number_format($sudahDibayar, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Belum Dibayar -->
            <div
                class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-rose-500 rounded-2xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Belum Dibayar</p>
                        <p class="text-2xl font-black tracking-tight text-rose-700">
                            Rp{{ number_format($belumDibayar, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

        </section>

        <!-- Tabel Riwayat Pembayaran -->
        <div
            class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <h3 class="text-base font-bold text-gray-900 mb-5">Detail Pembayaran</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider w-16">No</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Jenis Pembayaran
                            </th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Jumlah
                            </th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">
                                Status</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pembayarans as $pembayaran)
                            
                       
                        <!-- 1 (Lunas) -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-4 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                            <td class="py-4 px-4 text-sm font-semibold text-gray-900">SPP {{ $pembayaran->bulan }} {{ $pembayaran->tahun }}</td>
                            <td class="py-4 px-4 text-sm font-semibold text-gray-900 text-right font-mono">Rp{{ number_format($pembayaran->jumlah, 0, ',', '.') }}</td>
                            <td class="py-4 px-4 text-center">
                                <span
                                    class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                    <i class="fas fa-check text-emerald-500"></i> {{ $pembayaran->status }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-sm text-gray-600">{{ $pembayaran->created_at->format('d/m/Y') }}</td>
                        </tr>
                         @endforeach

                    
                     

                    </tbody>
                </table>
            </div>

            <!-- Total Bawah -->
            <div
                class="mt-6 pt-4 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <button
                    class="bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold text-sm py-2 px-4 rounded-xl transition-colors flex items-center gap-2">
                    <i class="fas fa-print text-xs"></i> Cetak Bukti
                </button>
            </div>

        </div>

    </div>
@endsection
