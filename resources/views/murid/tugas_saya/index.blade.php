@extends('layouts.murid')

@section('admin-content')
    @include('admin.header', [
        'title' => 'Tugas Saya',
        'name' => 'Murid',
    ])


    <div class="bg-gray-50 h-full m-5 rounded-2xl">
        <div class=" text-right p-6">
            <select name="filter" id="filter"
                class="bg-gray-100 text-gray-800 border border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                <option value="semua">Semua Tugas</option>
                <option value="matematika">Sudah Dikumpulkan</option>
                <option value="matematika">Belum Dikumpulkan</option>
            </select>

            <table class="w-full border-collapse mt-6">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="text-left px-5 py-4">Mata Pelajaran</th>
                        <th class="text-left px-5 py-4">Judul Tugas</th>
                        <th class="text-center px-5 py-4">Deadline</th>
                        <th class="text-center px-5 py-4">Status</th>
                        <th class="text-center px-5 py-4">Nilai</th>
                        <th class="text-center px-5 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($tugass as $tugas)
                    <tr class="border-b border-gray-300 hover:bg-gray-50 transition">
                        <td class="px-5 py-5 text-left">{{ $tugas->pengajaran->mapel->nama_mapel }}</td>

                        <td class="px-5 py-5">
                            <h1 class="font-bold text-lg text-left">
                                {{ $tugas->judul }}
                            </h1>

                            <p class="text-gray-500 text-sm text-left">
                                {{ $tugas->deskripsi }}
                            </p>
                        </td>

                        <td class="text-center px-5 py-5">
                            <span class="bg-rose-100 text-rose-700 px-4 py-1 rounded-full text-sm">
                                {{ $tugas->deadline }}
                            </span>
                        </td>

                        <td class="text-center px-5 py-5">
                            <span class="bg-amber-100 text-amber-700 px-4 py-1 rounded-full text-sm">
                                {{ $tugas->status }}
                            </span>
                        </td>

                        <td class="text-center px-5 py-5">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                                {{ $tugas->nilai?->nilai_akhir ?? 'Belum Dinilai' }}
                            </span>
                        </td>

                        <td class="text-center px-5 py-5">
                            <button class="bg-fuchsia-400 hover:bg-fuchsia-500 px-4 py-2 rounded-lg text-white">
                                Upload Tugas
                            </button>
                        </td>

                    </tr>
                    @endforeach

                </tbody>
               

            </table>
        </div>
    </div>
    </div>
@endsection
