@extends('layouts.app')

@section('content')
    <div class="flex ">

        <div id="sidebar" class="bg-blue-950 w-80 min-h-screen fixed top-0 left-0 z-50
            transform -translate-x-full
            transition-transform duration-300
            md:translate-x-0 md:relative max-md:h-screen max-md:overflow-y-auto">
          

            <div class="pt-4 pl-3 text-white ">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-school text-blue-400 text-4xl"></i>
                    <h2 class="text-xl font-bold">SDN CIKINI 04</h2>
                </div>
                <p class="pl-14 pb-2 -mt-2 text-sm">sistem informasi sekolah </p>
            </div>

            <div class="border border-solid opacity-9"></div>

            <div class="flex flex-col p-7 ">
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded
                    {{ request()->routeIs('dashboard') ? 'bg-red-900' : '' }}">
                    <i class="fa-solid fa-gauge-high text-blue-400 "></i>
                    <a href="{{ route('dashboard') }}" class="">Dashboard</a>
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-users text-blue-400 "></i>
                    <a href="{{ route('manajemen_admin') }}">Manajemen Admin</a>
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-chalkboard-user text-blue-400 "></i>
                    <a href="{{ route('guru_admin') }}">Manajemen Guru</a>
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-brands fa-atlassian text-blue-400"></i>
                    <a href="{{ route('siswa_admin') }}">Manajemen Siswa</a>
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-industry text-blue-400 "></i>
                    <a href="{{ route('ppdb_admin') }}">PPDB</a>
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-kaaba text-blue-400 "></i>
                    <a href="{{ route('kelas_admin') }}"> manajemen Kelas</a>
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-bullhorn text-blue-400 "></i>
                    <a href="{{ route('mata_pelajaran_admin') }}">Mata Pelajaran</a>
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-chart-line text-blue-400 "></i>
                    <a href="{{ route('jadwal_pelajaran_admin') }}">Jadwal pelajaran</a>
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-gear text-blue-400 "></i>
                    <a href="{{ route('absensi_admin') }}">Absensi</a> 
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-gear text-blue-400 "></i>
                    <a href="{{ route('nilai_admin') }}">Nilai</a> 
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-gear text-blue-400 "></i>
                    <a href="{{ route('tugas_materi_admin') }}">Tugas&Materi</a> 
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-gear text-blue-400 "></i>
                    <a href="{{ route('pengumuman_admin') }}">Pengumuman</a> 
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-gear text-blue-400 "></i>
                    <a href="{{ route('spp_admin') }}">SPP</a> 
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-gear text-blue-400 "></i>
                    <a href="{{ route('tahun_ajaran_admin') }}">Tahun Ajaran</a> 
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-gear text-blue-400 "></i>
                    <a href="{{ route('laporan_admin') }}">Laporan</a> 
                </div>
                <div
                    class="text-white flex items-center gap-3 py-2 px-3 text-lg pb-4 font-bold hover:bg-blue-900 rounded">
                    <i class="fa-solid fa-gear text-blue-400 "></i>
                    <a href="{{ route('pengaturan_admin') }}">Pengaturan</a> 
                </div>

            </div>
        </div>


        <button id="menuBtn" class="md:hidden  absolute top-6 left-2 text-2xl cursor-pointer">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="flex-1">
            @yield('admin-content')
        </div>
        <div id="overlay" class="fixed inset-0  hidden z-40 md:hidden "> close</div>
    </div>
    <script>
        const sidebar = document.getElementById('sidebar');
        const menuBtn = document.getElementById('menuBtn');
        const overlay = document.getElementById('overlay');

        menuBtn.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    </script>

    <script>
        const userBtn = document.getElementById('user');
        const dropdown = document.getElementById('users');

        userBtn.addEventListener('click', function(e) {
            e.stopPropagation(); // biar gak langsung ketutup
            dropdown.classList.toggle('hidden');
        });

        // klik di luar = nutup
        document.addEventListener('click', function() {
            dropdown.classList.add('hidden');
        });
    </script>
@endsection
