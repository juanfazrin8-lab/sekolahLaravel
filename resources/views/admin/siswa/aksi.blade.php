@extends('layouts.admin')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Aksi Siswa',
        'name' => 'Admin',
    ])


    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <div class="flex flex-col gap-4">
            <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Detail Siswa</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">Nama:</p>
                        <p class="text-gray-800 font-medium">{{ $siswa->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Email:</p>
                        <p class="text-gray-800 font-medium">{{ $siswa->user->email }}</p>
                    </div>
                    
                    <div>
                        <p class="text-gray-500 text-sm">Role:</p>
                        <p class="text-gray-800 font-medium">{{ $siswa->user->role }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Status:</p>
                        <p class="text-gray-800 font-medium">{{ $siswa->user->status }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Jenis Kelamin:</p>
                        <p class="text-gray-800 font-medium">{{ $siswa->jenis_kelamin }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Tempat Lahir:</p>
                        <p class="text-gray-800 font-medium">{{ $siswa->tempat_lahir }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Tanggal Lahir:</p>
                        <p class="text-gray-800 font-medium">{{ $siswa->tanggal_lahir }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Agama:</p>
                        <p class="text-gray-800 font-medium">{{ $siswa->agama }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">No HP:</p>
                        <p class="text-gray-800 font-medium">{{ $siswa->no_hp }}</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('siswa_admin') }}"
                class="bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-sky-100">
                Kembali
            </a>
        </div>
  


@endsection