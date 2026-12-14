@extends('layouts.guru')

@section('admin-content')

@include('admin.header', [
    'title' => 'Dashboard Guru',
    'name' => 'Guru',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header Section -->
    <header class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-gray-900">Dashboard Guru</h1>
            <p class="text-gray-500 text-sm mt-0.5">Selamat datang kembali! Berikut ringkasan mengajar Anda hari ini.</p>
        </div>
    </header>

    <!-- 4 Kartu Statistik -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <!-- Kelas Mengajar -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-sky-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-chalkboard"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Kelas Mengajar</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900">3</div>
        </div>

        <!-- Total Siswa -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-emerald-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-users"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Siswa</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900">15</div>
        </div>

        <!-- Kehadiran -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-amber-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Kehadiran</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900">70%</div>
        </div>

        <!-- Tugas Aktif -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-violet-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Tugas Aktif</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900">3</div>
        </div>

    </section>

    <!-- Chart & Jadwal Hari Ini -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">

        <!-- Statistik Absensi Per Kelas -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-base font-bold text-gray-900">Statistik Absensi Per Kelas</h3>
            </div>
            <div class="relative h-64"><canvas id="chartAbsensiGuru"></canvas></div>
        </div>

        <!-- Jadwal Hari Ini -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-base font-bold text-gray-900">Jadwal Hari Ini (Minggu)</h3>
            </div>
            <div class="flex flex-col items-center justify-center py-12 text-gray-400 border-2 border-dashed border-gray-100 rounded-xl bg-gray-50">
                <i class="fas fa-calendar-xmark text-4xl mb-3 text-gray-300"></i>
                <p class="text-sm font-medium text-gray-500">Tidak ada jadwal hari ini</p>
                <p class="text-xs text-gray-400 mt-1">Nikmati hari libur Anda!</p>
            </div>
        </div>

    </section>

    <!-- Progress Tugas Terbaru -->
    <section class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-base font-bold text-gray-900">Progress Tugas Terbaru</h3>
            <a href="#" class="text-sm font-semibold text-sky-600 hover:text-sky-700 transition-colors">Lihat Semua</a>
        </div>
        
        <div class="space-y-5">
            <!-- Tugas 1 -->
            <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900">PR Persamaan Linear Bab 3</p>
                    <p class="text-xs text-gray-500">Kelas VII - A</p>
                </div>
                <div class="flex items-center gap-3 w-full md:w-1/2">
                    <div class="flex-1 bg-gray-100 rounded-full h-2.5">
                        <div class="bg-emerald-500 h-2.5 rounded-full" style="width: 80%"></div>
                    </div>
                    <span class="text-xs font-bold text-gray-600 w-20 text-right whitespace-nowrap">4/5 (80%)</span>
                </div>
            </div>

            <!-- Tugas 2 -->
            <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900">Latihan Soal Pecahan</p>
                    <p class="text-xs text-gray-500">Kelas VII - A</p>
                </div>
                <div class="flex items-center gap-3 w-full md:w-1/2">
                    <div class="flex-1 bg-gray-100 rounded-full h-2.5">
                        <div class="bg-sky-500 h-2.5 rounded-full" style="width: 100%"></div>
                    </div>
                    <span class="text-xs font-bold text-gray-600 w-20 text-right whitespace-nowrap">5/5 (100%)</span>
                </div>
            </div>

            <!-- Tugas 3 -->
            <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900">Essay B. Inggris Part 2</p>
                    <p class="text-xs text-gray-500">Kelas VIII - A</p>
                </div>
                <div class="flex items-center gap-3 w-full md:w-1/2">
                    <div class="flex-1 bg-gray-100 rounded-full h-2.5">
                        <div class="bg-amber-500 h-2.5 rounded-full" style="width: 50%"></div>
                    </div>
                    <span class="text-xs font-bold text-gray-600 w-20 text-right whitespace-nowrap">2/4 (50%)</span>
                </div>
            </div>

            <!-- Tugas 4 -->
            <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900">Laporan Praktikum Fisika</p>
                    <p class="text-xs text-gray-500">Kelas IX - B</p>
                </div>
                <div class="flex items-center gap-3 w-full md:w-1/2">
                    <div class="flex-1 bg-gray-100 rounded-full h-2.5">
                        <div class="bg-sky-500 h-2.5 rounded-full" style="width: 100%"></div>
                    </div>
                    <span class="text-xs font-bold text-gray-600 w-20 text-right whitespace-nowrap">6/6 (100%)</span>
                </div>
            </div>

            <!-- Tugas 5 -->
            <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900">Tugas Mandiri PKN</p>
                    <p class="text-xs text-gray-500">Kelas IX - B</p>
                </div>
                <div class="flex items-center gap-3 w-full md:w-1/2">
                    <div class="flex-1 bg-gray-100 rounded-full h-2.5">
                        <div class="bg-rose-500 h-2.5 rounded-full" style="width: 20%"></div>
                    </div>
                    <span class="text-xs font-bold text-gray-600 w-20 text-right whitespace-nowrap">1/5 (20%)</span>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
    // Chart: Statistik Absensi Per Kelas (Grouped Bar)
    var ctxAG = document.getElementById('chartAbsensiGuru').getContext('2d');
    
    new Chart(ctxAG, {
        type: 'bar',
        data: {
            labels: ['VII - A', 'VIII - A', 'IX - B'],
            datasets: [
                {
                    label: 'Hadir %',
                    data: [85, 90, 75],
                    backgroundColor: '#10B981',
                    borderRadius: 6,
                    borderSkipped: false,
                    barPercentage: 0.6,
                    categoryPercentage: 0.7
                },
                {
                    label: 'Tidak Hadir %',
                    data: [15, 10, 25],
                    backgroundColor: '#F59E0B',
                    borderRadius: 6,
                    borderSkipped: false,
                    barPercentage: 0.6,
                    categoryPercentage: 0.7
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: { color: '#6b7280', font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' }, boxWidth: 10, boxHeight: 10, borderRadius: 3, useBorderRadius: true, padding: 14 }
                },
                tooltip: { 
                    backgroundColor: '#ffffff', 
                    titleColor: '#111827', 
                    bodyColor: '#4b5563', 
                    borderColor: '#e5e7eb', 
                    borderWidth: 1, 
                    cornerRadius: 8, 
                    padding: 10, 
                    titleFont: { family: 'Plus Jakarta Sans', weight: '700' }, 
                    bodyFont: { family: 'Plus Jakarta Sans' },
                    callbacks: { label: function(c) { return c.dataset.label + ': ' + c.parsed.y + '%'; } }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#6b7280', font: { family: 'Plus Jakarta Sans', size: 12, weight: '600' } }, border: { display: false } },
                y: { grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { color: '#6b7280', font: { family: 'Plus Jakarta Sans', size: 11 }, callback: function(v) { return v + '%'; } }, border: { display: false }, beginAtZero: true, max: 100 }
            },
            animation: { duration: 1200, easing: 'easeOutQuart' }
        }
    });
</script>

@endsection