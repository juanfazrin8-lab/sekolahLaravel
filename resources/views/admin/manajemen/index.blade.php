@extends('layouts.admin')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Manajemen Admin',
        'name' => 'Admin',
    ])

    <div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <p class="text-gray-500 text-sm mt-1">Kelola akun admin & hak akses</p>
            </div>
            <a href="{{ route('admin.manajemen.create') }}"
                class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm shadow-emerald-100">
                <i class="fas fa-plus text-xs"></i>
                Tambah
            </a>
        </div>

        <!-- Table Card -->
        <div
            class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">

            <!-- Search Bar -->
            <form action="{{ route('manajemen_admin') }}" method="GET" class="mb-5">
                <div class="relative w-full md:w-1/3">

                    <!-- Search Icon -->
                    <button type="submit"
                        class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 hover:text-sky-600 transition-colors"
                        title="Cari">
                        <i class="fas fa-search text-sm"></i>
                    </button>

                    <!-- Input -->
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari admin..."
                        class="w-full pl-9 pr-10 py-2.5 text-sm border border-gray-200 rounded-xl
            focus:outline-none focus:ring-2 focus:ring-sky-500
            focus:border-transparent bg-gray-50 transition-colors">
           

                    <!-- Refresh Icon -->
                    <a href="{{ route('manajemen_admin') }}"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center
            text-gray-400 hover:text-sky-600 transition-colors"
                        title="Reset pencarian">
                        <i class="fas fa-sync-alt text-sm"></i>
                    </a>

                </div>
            </form>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($admin as $item)
                            <!-- Admin 1 -->
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-4 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-9 h-9 rounded-full bg-sky-50 text-sky-600 flex items-center justify-center font-bold text-xs">
                                            {{ substr($item->user->name, 0, 2) }}</div>
                                        <span class="text-sm font-semibold text-gray-900">{{ $item->user->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-sm text-gray-600">{{ $item->user->email }}</td>
                                <td class="py-4 px-4">
                                    <span
                                        class="bg-violet-50 text-violet-700 text-xs font-semibold px-2.5 py-1 rounded-md">{{ $item->user->role }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        {{ $item->user->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('admin.manajemen.show', $item->id) }}"
                                            class="w-8 h-8 rounded-lg hover:bg-sky-50 text-gray-400 hover:text-sky-600 flex items-center justify-center transition-colors"
                                            title="Detail">
                                            <i class="fas fa-eye text-xs"></i>
                                        </a>
                                        <a href="{{ route('admin.manajemen.edit', $item->id) }}"
                                            class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors"
                                            title="Edit">
                                            <i class="fas fa-pen text-xs"></i>
                                        </a>

                                        <form action="{{ route('admin.manajemen.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus admin {{ $item->name }}?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors"
                                                title="Hapus">

                                                <i class="fas fa-trash text-xs"></i>

                                            </button>

                                        </form>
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
