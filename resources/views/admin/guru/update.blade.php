@extends('layouts.admin')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Update guru',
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
                                Update Admin
                            </h3>

                            <p class="text-xs text-gray-400 mt-0.5">
                                Isi data untuk mengupdate admin
                            </p>
                        </div>

                    </div>

                    <!-- Tombol kembali -->
                    <a href="{{ route('guru_admin') }}"
                        class="w-8 h-8 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-600 flex items-center justify-center transition-colors">

                        <i class="fas fa-times text-sm"></i>

                    </a>

                </div>


                <!-- Form -->
                <form action="{{ route('guru_admin.update', $guru->id) }}" method="POST" class="px-6 py-5 space-y-5 "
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

                            <input type="text" name="name" value="{{ old('name', $guru->user->name) }}"
                                placeholder="Masukkan nama guru" required
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('name')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            NIP
                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400 text-xs"></i>
                            </div>

                            <input type="text" name="nip" value="{{ old('nip', $guru->nip) }}"
                                placeholder="Masukkan NIP guru" required
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>



                        @error('nip')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>
                    <!-- Photo -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Photo
                        </label>

                        <div class="flex items-center gap-4">

                            <!-- Foto lama -->
                            <div>
                                @if ($guru->user->photo)
                                    <img src="{{ asset('storage/' . $guru->user->photo) }}" alt="Foto {{ $guru->photo }}"
                                        class="w-20 h-20 rounded-xl object-cover border border-gray-200">
                                @else
                                    <div
                                        class="w-20 h-20 rounded-xl bg-gray-100 flex items-center justify-center text-gray-400">
                                        <i class="fas fa-user text-2xl"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Upload foto baru -->
                            <div class="flex-1">
                                <input type="file" name="Photo" accept="image/*"
                                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl
                focus:outline-none focus:ring-2 focus:ring-emerald-500
                focus:border-transparent bg-gray-50 transition-colors">

                                <p class="text-xs text-gray-400 mt-1">
                                    Kosongkan jika tidak ingin mengganti foto.
                                </p>
                            </div>

                        </div>

                        @error('Photo')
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

                            <input type="email" name="email" value="{{ old('email', $guru->user->email) }}"
                                placeholder="contoh@email.com" required
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('email')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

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

                            <input type="text" name="no_hp" value="{{ old('no_hp', $guru->no_hp) }}"
                                placeholder="Masukkan nomor HP"
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 transition-colors">

                        </div>

                        @error('no_hp')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Mata Pelajaran
                        </label>

                        <div class="relative">
                            <select name="mapel_id" required
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl
            focus:outline-none focus:ring-2 focus:ring-emerald-500
            bg-gray-50 cursor-pointer text-gray-700">

                                <option value="" disabled
                                    {{ old('mapel_id', $pengajaran->mapel_id ?? '') ? '' : 'selected' }}>
                                    Pilih Mata Pelajaran
                                </option>


                                @foreach ($mapel as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('mapel_id', $pengajaran->mapel_id ?? '') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_mapel }}
                                    </option>
                                @endforeach


                            </select>
                        </div>

                        @error('mapel_id')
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

                                <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>
                                    Guru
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
                                class="w-full pl-9 pr-10 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-gray-50 appearance-none cursor-pointer text-gray-700">

                                <option value="aktif">
                                    Aktif
                                </option>

                                <option value="nonaktif">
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

                        <a href="{{ route('guru_admin') }}"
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
