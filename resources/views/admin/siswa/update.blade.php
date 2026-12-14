@extends('layouts.admin')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Update Siswa',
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
                                Update Siswa
                            </h3>

                            <p class="text-xs text-gray-400 mt-0.5">
                                Isi data untuk mengupdate Siswa
                            </p>
                        </div>

                    </div>

                    <!-- Tombol kembali -->
                    <a href="{{ route('siswa_admin') }}"
                        class="w-8 h-8 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-600 flex items-center justify-center transition-colors">

                        <i class="fas fa-times text-sm"></i>

                    </a>

                </div>


                <!-- Form -->
                <form action="{{ route('siswa_admin.update', $siswa->id) }}" method="POST" class="px-6 py-5 space-y-5 "
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <!-- Nama -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Nama
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400 text-xs"></i>
                            </div>

                            <input type="text" name="name" value="{{ old('name', $siswa->user->name) }}"
                                placeholder="Masukkan nama siswa" required
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('name')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <!-- Email -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Email
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400 text-xs"></i>
                            </div>

                            <input type="email" name="email" value="{{ old('email', $siswa->user->email) }}"
                                placeholder="contoh@email.com" required
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('email')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- nis --}}

                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            NISN
                        </label>

                        <div
                            class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl
        bg-gray-100 text-gray-500 cursor-default select-none">

                            <div class="flex items-center gap-2">
                                <i class="fas fa-id-card text-gray-400 text-xs"></i>

                                <span>
                                    {{ $siswa->nisn ?? 'Belum ada NISN' }}
                                </span>
                            </div>

                        </div>

                    </div>

                    {{-- NIS --}}
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            NIS
                        </label>

                        <div
                            class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl
        bg-gray-100 text-gray-500 cursor-default select-none">

                            <div class="flex items-center gap-2">
                                <i class="fas fa-id-card text-gray-400 text-xs"></i>

                                <span>
                                    {{ $siswa->nis ?? 'Belum ada NIS' }}
                                </span>
                            </div>

                        </div>

                    </div>

                    {{-- jenis kelamin --}}
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Jenis Kelamin
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-venus-mars text-gray-400 text-xs"></i>
                            </div>

                            <select name="jenis_kelamin" required
                                class="w-full pl-9 pr-10 py-2.5 text-sm border border-gray-200 rounded-xl
            focus:outline-none focus:ring-2 focus:ring-emerald-500
            focus:border-transparent bg-gray-50 appearance-none
            cursor-pointer text-gray-700">

                                <option value="laki-laki"
                                    {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="perempuan"
                                    {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>

                            </select>

                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </div>

                        </div>

                        @error('jenis_kelamin')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- tempat lahir --}}
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            tempat lahir
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400 text-xs"></i>
                            </div>

                            <input type="text" name="tempat_lahir"
                                value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}" placeholder="Masukkan tempat lahir"
                                required
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('tempat_lahir')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- tanggal lahir --}}
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Tanggal Lahir
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400 text-xs"></i>
                            </div>

                            <input type="date" name="tanggal_lahir"
                                value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}"
                                placeholder="Masukkan tanggal lahir" required
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('tanggal_lahir')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- agama --}}
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Agama
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400 text-xs"></i>
                            </div>

                            <input type="text" name="agama" value="{{ old('agama', $siswa->agama) }}"
                                placeholder="Masukkan agama" required
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('agama')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- alamat --}}
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Alamat
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400 text-xs"></i>
                            </div>

                            <input type="text" name="alamat" value="{{ old('alamat', $siswa->alamat) }}"
                                placeholder="Masukkan alamat" required
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('alamat')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- kelas --}}
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Kelas
                        </label>

                        <div
                            class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl
        bg-gray-100 text-gray-500 cursor-default select-none">

                            <div class="flex items-center gap-2">
                                <i class="fas fa-school text-gray-400 text-xs"></i>

                                <span>
                                    {{ $siswa->kelas->first()?->nama_kelas ?? 'Belum ada kelas' }}
                                </span>
                            </div>

                        </div>

                    </div>




                    <!-- Password -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Password
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400 text-xs"></i>
                            </div>

                            <input type="password" name="password"
                                placeholder="Kosongkan jika tidak ingin mengubah password"
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('password')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <!-- Konfirmasi Password -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Konfirmasi Password
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400 text-xs"></i>
                            </div>

                            <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            No HP
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-gray-400 text-xs"></i>
                            </div>

                            <input type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}"
                                placeholder="Masukkan nomor HP"
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('no_hp')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>




                    <!-- Role -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Role
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-shield-halved text-gray-400 text-xs"></i>
                            </div>

                            <select name="role" required
                                class=" w-full pl-9 pr-10 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 appearance-none cursor-pointer text-gray-700">

                                <option value="" disabled selected>
                                    Pilih role
                                </option>

                                <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>
                                    Siswa
                                </option>



                            </select>

                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </div>

                        </div>

                    </div>


                    <!-- Status -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Status
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-circle-check text-gray-400 text-xs"></i>
                            </div>

                            <select name="status" required
                                class="w-full pl-9 pr-10 py-2.5 text-sm border border-gray-200 rounded-xl
    focus:outline-none focus:ring-2 focus:ring-emerald-500
    focus:border-transparent bg-gray-50 appearance-none cursor-pointer text-gray-700">

                                <option value="aktif" {{ old('status', $siswa->status) == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="nonaktif"
                                    {{ old('status', $siswa->status) == 'nonaktif' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>

                            </select>

                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </div>

                        </div>

                    </div>


                    <!-- Footer -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">

                        <a href="{{ route('siswa_admin') }}"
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
