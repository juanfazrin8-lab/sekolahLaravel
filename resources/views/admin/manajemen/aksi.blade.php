@extends('layouts.admin')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Aksi Admin',
        'name' => 'Admin',
    ])


    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <div class="flex flex-col gap-4">
            <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Detail Admin</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">Nama:</p>
                        <p class="text-gray-800 font-medium">{{ $admin->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Email:</p>
                        <p class="text-gray-800 font-medium">{{ $admin->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Role:</p>
                        <p class="text-gray-800 font-medium">{{ $admin->user->role }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Status:</p>
                        <p class="text-gray-800 font-medium">{{ $admin->user->status }}</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('manajemen_admin') }}"
                class="bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-sky-100">
                Kembali
            </a>
        </div>
  


@endsection