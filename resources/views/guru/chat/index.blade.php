@extends('layouts.guru')

@section('admin-content')

@include('admin.header', [
    'title' => 'Kelas Diskusi',
    'name' => 'Guru',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Kelas Diskusi</h1>
        <p class="text-gray-500 text-sm mt-1">Forum tanya jawab & diskusi kelas</p>
    </div>

    <!-- Layout Utama (Sidebar + Chat) -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 h-160">
        
        <!-- Sidebar Kiri: Daftar Kelas -->
        <div class="lg:col-span-1 bg-white border border-gray-200 rounded-2xl p-4 overflow-y-auto">
            <!-- Search -->
            <div class="relative mb-4">
                <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400 text-sm"></i>
                </div>
                <input type="text" placeholder="Cari kelas..." class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 transition-colors">
            </div>

            <!-- Daftar Item Kelas -->
            <div class="space-y-2">
                <!-- Kelas VII - A (Aktif) -->
                <div class="flex items-center gap-3 p-3 bg-sky-50 border border-sky-200 rounded-xl cursor-pointer transition-colors">
                    <div class="w-10 h-10 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center font-bold text-sm flex-shrink-0">VII-A</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">Kelas VII - A</p>
                        <p class="text-xs text-gray-500">5 siswa</p>
                    </div>
                </div>

                <!-- Kelas VIII - A -->
                <div class="flex items-center gap-3 p-3 hover:bg-gray-50 rounded-xl cursor-pointer transition-colors">
                    <div class="w-10 h-10 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center font-bold text-sm flex-shrink-0">VIII-A</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">Kelas VIII - A</p>
                        <p class="text-xs text-gray-500">5 siswa</p>
                    </div>
                </div>

                <!-- Kelas IX - B -->
                <div class="flex items-center gap-3 p-3 hover:bg-gray-50 rounded-xl cursor-pointer transition-colors">
                    <div class="w-10 h-10 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center font-bold text-sm flex-shrink-0">IX-B</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">Kelas IX - B</p>
                        <p class="text-xs text-gray-500">5 siswa</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Area Chat Kanan -->
        <div class="lg:col-span-3 bg-white border border-gray-200 rounded-2xl flex flex-col min-h-0 overflow-hidden">
            
            <!-- Header Chat -->
            <div class="p-4 border-b border-gray-200 flex items-center gap-3 flex-shrink-0">
                <div class="w-10 h-10 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center font-bold text-sm flex-shrink-0">VII-A</div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Forum Kelas VII - A</h3>
                    <p class="text-xs text-gray-500">Matematika - 5 siswa aktif</p>
                </div>
            </div>

            <!-- Body Chat (Pesan) -->
            <div class="flex-1 p-6 overflow-y-auto space-y-6 bg-gray-50 min-h-0">
                
                <!-- Pesan 1 (Dari Siswa) -->
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-violet-100 text-violet-600 flex items-center justify-center text-xs font-bold flex-shrink-0">AF</div>
                    <div>
                        <p class="text-xs font-semibold text-gray-700 mb-1">Ahmad Fauzi <span class="font-normal text-gray-400 ml-1">10:15</span></p>
                        <div class="bg-white p-3 rounded-xl border border-gray-100 text-sm text-gray-800 shadow-sm max-w-xl">
                            Pak, untuk soal nomor 5 halaman 45, apakah kita pakai rumus eliminasi atau substitusi?
                        </div>
                    </div>
                </div>

                <!-- Pesan 2 (Dari Guru / Anda) -->
                <div class="flex items-start gap-3 justify-end">
                    <div class="text-right">
                        <p class="text-xs font-semibold text-sky-700 mb-1">Anda <span class="font-normal text-gray-400 ml-1">10:20</span></p>
                        <div class="bg-sky-500 p-3 rounded-xl text-sm text-white shadow-sm max-w-xl inline-block text-left">
                            Lebih mudah pakai eliminasi, Ahmad. Karena koefisien y-nya sudah sama.
                        </div>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center text-xs font-bold flex-shrink-0">BS</div>
                </div>

                <!-- Pesan 3 (Dari Siswa Lain) -->
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs font-bold flex-shrink-0">SN</div>
                    <div>
                        <p class="text-xs font-semibold text-gray-700 mb-1">Siti Nurhaliza <span class="font-normal text-gray-400 ml-1">10:22</span></p>
                        <div class="bg-white p-3 rounded-xl border border-gray-100 text-sm text-gray-800 shadow-sm max-w-xl">
                            Baik Pak, terima kasih penjelasannya! Saya mau tanya lagi soal nomor 8, boleh?
                        </div>
                    </div>
                </div>

                <!-- Pesan 4 (Dari Guru) -->
                <div class="flex items-start gap-3 justify-end">
                    <div class="text-right">
                        <p class="text-xs font-semibold text-sky-700 mb-1">Anda <span class="font-normal text-gray-400 ml-1">10:25</span></p>
                        <div class="bg-sky-500 p-3 rounded-xl text-sm text-white shadow-sm max-w-xl inline-block text-left">
                            Silakan, Siti. Coba dipikirkan dulu, nanti saya bantu kalo masih bingung.
                        </div>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center text-xs font-bold flex-shrink-0">BS</div>
                </div>

            </div>

            <!-- Footer Input Chat -->
            <div class="p-4 border-t border-gray-200 bg-white flex-shrink-0">
                <div class="flex items-center gap-3">
                    <input type="text" placeholder="Tulis pesan..." class="flex-1 py-2.5 px-4 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent bg-gray-50 transition-colors">
                    <button class="bg-sky-500 hover:bg-sky-600 text-white w-10 h-10 rounded-xl flex items-center justify-center transition-colors flex-shrink-0 shadow-sm shadow-sky-100">
                        <i class="fas fa-paper-plane text-sm"></i>
                    </button>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection