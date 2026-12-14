@extends('layouts.admin')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Tambah kelas',
        'name' => 'Admin',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <div class="flex items-center justify-center min-h-[calc(100vh-180px)]">

            <!-- Form Card seperti Modal -->
            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg">

                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                            <i class="fas fa-user-plus text-emerald-600 text-sm"></i>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-gray-900">
                                Tambah Kelas
                            </h3>

                            <p class="text-xs text-gray-400 mt-0.5">
                                Isi data untuk menambahkan kelas baru
                            </p>
                        </div>

                    </div>

                    <!-- Tombol kembali -->
                    <a href="{{ route('kelas_admin') }}"
                        class="w-8 h-8 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-600 flex items-center justify-center transition-colors">

                        <i class="fas fa-times text-sm"></i>

                    </a>

                </div>


                <!-- Form -->
                <form action="{{ route('kelas_admin.store') }}" method="POST" enctype="multipart/form-data"
                    class="px-6 py-5 space-y-5">

                    @csrf

                    <!-- Nama -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Nama kelas
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400 text-xs"></i>
                            </div>

                            <input type="text" name="nama_kelas" value="{{ old('nama_kelas') }}"
                                placeholder="Masukkan nama kelas" required
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('nama_kelas')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- wali kelas --}}
                    <select name="wali_kelas_id" required
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50">

                        <option value="" disabled {{ old('wali_kelas_id') ? '' : 'selected' }}>
                            Pilih Wali Kelas
                        </option>

                        @foreach ($guru as $item)
                            <option value="{{ $item->id }}" {{ old('wali_kelas_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->user->name }}
                            </option>
                        @endforeach

                    </select>

                    {{-- Tahun Ajaran --}}
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Tahun Ajaran
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar text-gray-400 text-xs"></i>
                            </div>

                            <select name="tahun_ajaran_id" required
                                class="w-full pl-9 pr-10 py-2.5 text-sm border border-gray-200 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-emerald-500
                                bg-gray-50 cursor-pointer text-gray-700">

                                <option value="" disabled {{ old('tahun_ajaran_id') ? '' : 'selected' }}>
                                    Pilih Tahun Ajaran
                                </option>

                                @foreach ($tahunAjaran as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('tahun_ajaran_id') == $item->id ? 'selected' : '' }}>

                                        {{ $item->nama_tahun }}

                                    </option>
                                @endforeach

                            </select>

                        </div>

                        {{-- kapasitas --}}
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Kapasitas
                            </label>

                            <div class="relative">

                                <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400 text-xs"></i>
                                </div>

                                <input type="text" name="kapasitas" value="{{ old('kapasitas') }}"
                                    placeholder="Masukkan kapasitas kelas" required
                                    class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                            </div>

                            @error('nama_kelas')
                                <p class="text-xs text-red-500 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- terisi --}}
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Terisi
                            </label>

                            <div
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl
                            bg-gray-100 text-gray-500 cursor-default select-none">

                                <div class="flex items-center gap-2">

                                    <i class="fas fa-users text-gray-400 text-xs"></i>

                                    <span>
                                        0 siswa
                                    </span>

                                </div>

                            </div>

                            <p class="text-xs text-gray-400 mt-1">
                                Jumlah siswa akan dihitung otomatis setelah siswa dimasukkan ke kelas.
                            </p>

                        </div>

                        {{-- Tingkat --}}
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Tingkat
                            </label>

                            <div class="relative">

                                <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                    <i class="fas fa-layer-group text-gray-400 text-xs"></i>
                                </div>

                                <select name="tingkat" required
                                    class="w-full pl-9 pr-10 py-2.5 text-sm border border-gray-200 rounded-xl
            focus:outline-none focus:ring-2 focus:ring-emerald-500
            focus:border-transparent bg-gray-50 appearance-none
            cursor-pointer text-gray-700">

                                    <option value="" disabled {{ old('tingkat') ? '' : 'selected' }}>
                                        Pilih Tingkat
                                    </option>

                                    <option value="X" {{ old('tingkat') == 'X' ? 'selected' : '' }}>
                                        X
                                    </option>

                                    <option value="XI" {{ old('tingkat') == 'XI' ? 'selected' : '' }}>
                                        XI
                                    </option>

                                    <option value="XII" {{ old('tingkat') == 'XII' ? 'selected' : '' }}>
                                        XII
                                    </option>

                                </select>

                                <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                </div>

                            </div>

                            @error('tingkat')
                                <p class="text-xs text-red-500 mt-1">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>




                        <!-- Footer -->
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">

                            <a href="{{ route('kelas_admin') }}"
                                class="px-5 py-2.5 text-sm font-semibold text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-colors">

                                Batal

                            </a>

                            <button type="submit"
                                class="px-5 py-2.5 text-sm font-semibold text-white bg-emerald-500 rounded-xl hover:bg-emerald-600 transition-colors shadow-sm flex items-center gap-2">

                                <i class="fas fa-check text-xs"></i>

                                Simpan

                            </button>

                        </div>

                </form>

            </div>

        </div>

    </div>
@endsection
