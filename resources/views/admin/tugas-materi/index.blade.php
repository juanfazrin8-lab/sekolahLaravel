@extends('layouts.admin')

@section('admin-content')

@include('admin.header', [
    'title' => 'Tugas & Materi',
    'name' => 'Admin',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Tugas & Materi</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola penugasan & materi pelajaran siswa</p>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-1 gap-6">

        <!-- Kolom Kiri: Daftar Tugas -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-base font-bold text-gray-900">Daftar Tugas</h3>
                <button class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-xs px-4 py-2 rounded-xl transition-colors flex items-center gap-1.5">
                    <i class="fas fa-plus text-xs"></i> Tambah
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>

                       
                            
                        
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Judul</th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Mapel</th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Deadline</th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="py-3 px-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach ($tugass as $tugas)
                        <!-- Tugas 1 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-3 text-sm text-gray-500 font-medium">{{ $loop->iteration }}</td>
                            <td class="py-4 px-3 text-sm font-semibold text-gray-900">{{ $tugas->judul }}</td>
                            <td class="py-4 px-3 text-sm text-gray-600">{{ $tugas->pengajaran->mapel->nama_mapel }}</td>
                            <td class="py-4 px-3"><span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2 py-0.5 rounded">{{ $tugas->pengajaran->kelas->first()?->nama_kelas }}</span></td>
                            <td class="py-4 px-3 text-sm text-gray-600">{{ $tugas->deadline }}</td>
                            <td class="py-4 px-3"><span class="inline-flex items-center gap-1.5 bg-sky-50 text-sky-700 text-xs font-semibold px-2.5 py-1 rounded-md"><span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>{{ $tugas->status }}</span></td>
                            <td class="py-4 px-3">
                                <div class="flex items-center justify-center gap-1">
                                    <button class="w-8 h-8 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-600 flex items-center justify-center transition-colors" title="Edit"><i class="fas fa-pen text-xs"></i></button>
                                    <button class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                       
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kolom Kanan: Materi Pembelajaran -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-base font-bold text-gray-900">Materi Pembelajaran</h3>
                <button class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-xs px-4 py-2 rounded-xl transition-colors flex items-center gap-1.5">
                    <i class="fas fa-plus text-xs"></i> Tambah
                </button>
            </div>

            <div class="space-y-3">
                <!-- Materi 1 (PDF) -->
                <div class="flex items-center gap-4 p-3 border border-gray-100 rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $tugas->file }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">PDF &bull; 2.4 MB &bull; 45 DL</p>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button class="w-8 h-8 rounded-lg hover:bg-sky-50 text-gray-400 hover:text-sky-600 flex items-center justify-center transition-colors" title="Unduh"><i class="fas fa-download text-xs"></i></button>
                        <button class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                    </div>
                </div>

                <!-- Materi 2 (PPTX) -->
                <div class="flex items-center gap-4 p-3 border border-gray-100 rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fas fa-file-powerpoint"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">Struktur Teks Deskripsi</p>
                        <p class="text-xs text-gray-500 mt-0.5">PPTX &bull; 5.1 MB &bull; 32 DL</p>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button class="w-8 h-8 rounded-lg hover:bg-sky-50 text-gray-400 hover:text-sky-600 flex items-center justify-center transition-colors" title="Unduh"><i class="fas fa-download text-xs"></i></button>
                        <button class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                    </div>
                </div>

                <!-- Materi 3 (DOCX) -->
                <div class="flex items-center gap-4 p-3 border border-gray-100 rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fas fa-file-word"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">Soal Latihan Semester 2</p>
                        <p class="text-xs text-gray-500 mt-0.5">DOCX &bull; 1.2 MB &bull; 89 DL</p>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button class="w-8 h-8 rounded-lg hover:bg-sky-50 text-gray-400 hover:text-sky-600 flex items-center justify-center transition-colors" title="Unduh"><i class="fas fa-download text-xs"></i></button>
                        <button class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                    </div>
                </div>

                <!-- Materi 4 (PDF) -->
                <div class="flex items-center gap-4 p-3 border border-gray-100 rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">Bab 3 - Sistem Peredaran Darah</p>
                        <p class="text-xs text-gray-500 mt-0.5">PDF &bull; 3.8 MB &bull; 56 DL</p>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button class="w-8 h-8 rounded-lg hover:bg-sky-50 text-gray-400 hover:text-sky-600 flex items-center justify-center transition-colors" title="Unduh"><i class="fas fa-download text-xs"></i></button>
                        <button class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                    </div>
                </div>

                <!-- Materi 5 (Video/MP4) -->
                <div class="flex items-center gap-4 p-3 border border-gray-100 rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fas fa-file-video"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">Tutorial Excel Dasar</p>
                        <p class="text-xs text-gray-500 mt-0.5">MP4 &bull; 45.2 MB &bull; 12 DL</p>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button class="w-8 h-8 rounded-lg hover:bg-sky-50 text-gray-400 hover:text-sky-600 flex items-center justify-center transition-colors" title="Unduh"><i class="fas fa-download text-xs"></i></button>
                        <button class="w-8 h-8 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 flex items-center justify-center transition-colors" title="Hapus"><i class="fas fa-trash text-xs"></i></button>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection