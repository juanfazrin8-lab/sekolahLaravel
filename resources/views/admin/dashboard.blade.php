@extends('layouts.admin')

@section('admin-content')

@include('admin.header', [
    'title' => 'Dashboard',
    'name' => 'Admin',
])

<div class="m-4 bg-gray-100 text-gray-800 min-h-screen p-5 md:p-7">
    
    <!-- Header -->
    <header class="flex justify-between items-center mb-6">
        <div>
            <p class="text-gray-500 text-sm mt-0.5">Ringkasan data hari ini</p>
        </div>
    </header>

    <!-- 8 Kartu Statistik -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <!-- Siswa Aktif -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-emerald-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Siswa Aktif</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900" id="v1"></div>
            <div class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                <span class="text-emerald-600"><i class="fas fa-arrow-up text-xs"></i> 2</span> bulan lalu
            </div>
            <svg class="absolute top-4 right-4 w-12 h-12" viewBox="0 0 46 46">
                <circle fill="none" stroke-width="4" stroke="#e5e7eb" cx="23" cy="23" r="19"/>
                <circle fill="none" stroke-width="4" stroke-linecap="round" transform="rotate(-90 23 23)" style="transition: stroke-dashoffset 1.5s ease;" class="ring-fg" cx="23" cy="23" r="19" stroke="#10B981" stroke-dasharray="119.38" stroke-dashoffset="119.38" data-pct="80"/>
                <text x="23" y="27" text-anchor="middle" fill="#10B981" font-size="11" font-weight="700">1</text>
            </svg>
        </div>

        <!-- Guru Aktif -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-sky-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Guru Aktif</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900" id="v2">0</div>
            <div class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                <span class="text-emerald-600"><i class="fas fa-arrow-up text-xs"></i> 1</span> bulan lalu
            </div>
            <svg class="absolute top-4 right-4 w-12 h-12" viewBox="0 0 46 46">
                <circle fill="none" stroke-width="4" stroke="#e5e7eb" cx="23" cy="23" r="19"/>
                <circle fill="none" stroke-width="4" stroke-linecap="round" transform="rotate(-90 23 23)" style="transition: stroke-dashoffset 1.5s ease;" class="ring-fg" cx="23" cy="23" r="19" stroke="#0EA5E9" stroke-dasharray="119.38" stroke-dashoffset="119.38" data-pct="71"/>
                <text x="23" y="27" text-anchor="middle" fill="#0EA5E9" font-size="11" font-weight="700">71%</text>
            </svg>
        </div>

        <!-- Total Kelas -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-amber-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-door-open"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Kelas</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900" id="v3">0</div>
            <div class="text-xs text-gray-500 mt-2">Semua tingkat</div>
            <svg class="absolute top-4 right-4 w-12 h-12" viewBox="0 0 46 46">
                <circle fill="none" stroke-width="4" stroke="#e5e7eb" cx="23" cy="23" r="19"/>
                <circle fill="none" stroke-width="4" stroke-linecap="round" transform="rotate(-90 23 23)" style="transition: stroke-dashoffset 1.5s ease;" class="ring-fg" cx="23" cy="23" r="19" stroke="#F59E0B" stroke-dasharray="119.38" stroke-dashoffset="119.38" data-pct="60"/>
                <text x="23" y="27" text-anchor="middle" fill="#F59E0B" font-size="11" font-weight="700">6</text>
            </svg>
        </div>

        <!-- Absensi Hadir -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-teal-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Absensi Hadir</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900" id="v4">0%</div>
            <div class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                <span class="text-rose-600"><i class="fas fa-arrow-down text-xs"></i> 3%</span> minggu lalu
            </div>
            <svg class="absolute top-4 right-4 w-12 h-12" viewBox="0 0 46 46">
                <circle fill="none" stroke-width="4" stroke="#e5e7eb" cx="23" cy="23" r="19"/>
                <circle fill="none" stroke-width="4" stroke-linecap="round" transform="rotate(-90 23 23)" style="transition: stroke-dashoffset 1.5s ease;" class="ring-fg" cx="23" cy="23" r="19" stroke="#14B8A6" stroke-dasharray="119.38" stroke-dashoffset="119.38" data-pct="67"/>
                <text x="23" y="27" text-anchor="middle" fill="#14B8A6" font-size="11" font-weight="700">67%</text>
            </svg>
        </div>

        <!-- Siswa Tidak Aktif -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-rose-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-user-slash"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Siswa Tidak Aktif</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900" id="v5">0</div>
            <div class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                <span class="text-rose-600"><i class="fas fa-arrow-up text-xs"></i> 1</span> bulan lalu
            </div>
            <svg class="absolute top-4 right-4 w-12 h-12" viewBox="0 0 46 46">
                <circle fill="none" stroke-width="4" stroke="#e5e7eb" cx="23" cy="23" r="19"/>
                <circle fill="none" stroke-width="4" stroke-linecap="round" transform="rotate(-90 23 23)" style="transition: stroke-dashoffset 1.5s ease;" class="ring-fg" cx="23" cy="23" r="19" stroke="#F43F5E" stroke-dasharray="119.38" stroke-dashoffset="119.38" data-pct="20"/>
                <text x="23" y="27" text-anchor="middle" fill="#F43F5E" font-size="11" font-weight="700">20%</text>
            </svg>
        </div>

        <!-- Pembayaran Selesai -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-violet-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Pembayaran Selesai</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900" id="v6">0%</div>
            <div class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                <span class="text-emerald-600"><i class="fas fa-arrow-up text-xs"></i> 5%</span> bulan lalu
            </div>
            <svg class="absolute top-4 right-4 w-12 h-12" viewBox="0 0 46 46">
                <circle fill="none" stroke-width="4" stroke="#e5e7eb" cx="23" cy="23" r="19"/>
                <circle fill="none" stroke-width="4" stroke-linecap="round" transform="rotate(-90 23 23)" style="transition: stroke-dashoffset 1.5s ease;" class="ring-fg" cx="23" cy="23" r="19" stroke="#8B5CF6" stroke-dasharray="119.38" stroke-dashoffset="119.38" data-pct="65"/>
                <text x="23" y="27" text-anchor="middle" fill="#8B5CF6" font-size="11" font-weight="700">65%</text>
            </svg>
        </div>

        <!-- PPDB Pendaftar -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-orange-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-file-signature"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">PPDB Pendaftar</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900" id="v7">0</div>
            <div class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                <span class="text-emerald-600"><i class="fas fa-arrow-up text-xs"></i> 3</span> minggu ini
            </div>
            <svg class="absolute top-4 right-4 w-12 h-12" viewBox="0 0 46 46">
                <circle fill="none" stroke-width="4" stroke="#e5e7eb" cx="23" cy="23" r="19"/>
                <circle fill="none" stroke-width="4" stroke-linecap="round" transform="rotate(-90 23 23)" style="transition: stroke-dashoffset 1.5s ease;" class="ring-fg" cx="23" cy="23" r="19" stroke="#F97316" stroke-dasharray="119.38" stroke-dashoffset="119.38" data-pct="55"/>
                <text x="23" y="27" text-anchor="middle" fill="#F97316" font-size="11" font-weight="700">6</text>
            </svg>
        </div>

        <!-- Notifikasi -->
        <div class="relative overflow-hidden bg-white border border-gray-200 border-t-4 border-t-cyan-500 rounded-2xl p-5 cursor-default transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-300">
            <div class="w-11 h-11 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-lg mb-3">
                <i class="fas fa-bell"></i>
            </div>
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Notifikasi</div>
            <div class="text-3xl font-black tracking-tight leading-none text-gray-900" id="v8">0</div>
            <div class="text-xs text-gray-500 mt-2">Belum dibaca</div>
            <svg class="absolute top-4 right-4 w-12 h-12" viewBox="0 0 46 46">
                <circle fill="none" stroke-width="4" stroke="#e5e7eb" cx="23" cy="23" r="19"/>
                <circle fill="none" stroke-width="4" stroke-linecap="round" transform="rotate(-90 23 23)" style="transition: stroke-dashoffset 1.5s ease;" class="ring-fg" cx="23" cy="23" r="19" stroke="#06B6D4" stroke-dasharray="119.38" stroke-dashoffset="119.38" data-pct="30"/>
                <text x="23" y="27" text-anchor="middle" fill="#06B6D4" font-size="11" font-weight="700">3</text>
            </svg>
        </div>

    </section>

    <!-- 2 Grafik -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <!-- Grafik Absensi Mingguan -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-base font-bold text-gray-900">Grafik Absensi Mingguan</h3>
                <span class="text-xs px-3 py-1 rounded-md font-semibold bg-emerald-50 text-emerald-600">Minggu Ini</span>
            </div>
            <div class="relative h-64"><canvas id="chartAbsensi"></canvas></div>
        </div>

        <!-- Pemasukan 6 Bulan -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-base font-bold text-gray-900">Pemasukan Sekolah (6 Bulan)</h3>
                <span class="text-xs px-3 py-1 rounded-md font-semibold bg-sky-50 text-sky-600">6 Bulan</span>
            </div>
            <div class="relative h-64"><canvas id="chartPemasukan"></canvas></div>
        </div>

        <!-- Pengumuman Terbaru -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-base font-bold text-gray-900">Pengumuman Terbaru</h3>
                <a href="#" class="text-sm font-semibold text-sky-600 hover:text-sky-700 transition-colors">Lihat Semua</a>
            </div>
            <div class="space-y-4">
                
                <!-- Pengumuman 1 -->
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Libur Nasional 25 Januari 2025</p>
                        <p class="text-xs text-gray-500 mt-1">Untuk: Semua Siswa & Guru</p>
                    </div>
                    <span class="text-xs text-gray-400 whitespace-nowrap pt-0.5">20 Jan 2025</span>
                </div>

                <!-- Pengumuman 2 -->
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Rapat Guru Jumat Pukul 13:00</p>
                        <p class="text-xs text-gray-500 mt-1">Untuk: Semua Guru & Staff</p>
                    </div>
                    <span class="text-xs text-gray-400 whitespace-nowrap pt-0.5">23 Jan 2025</span>
                </div>

                <!-- Pengumuman 3 -->
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Jadwal UTS Semester Genap</p>
                        <p class="text-xs text-gray-500 mt-1">Untuk: Kelas VII - IX</p>
                    </div>
                    <span class="text-xs text-gray-400 whitespace-nowrap pt-0.5">28 Jan 2025</span>
                </div>

            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg hover:border-gray-300">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-base font-bold text-gray-900">Aktivitas Terbaru</h3>
                <a href="#" class="text-sm font-semibold text-sky-600 hover:text-sky-700 transition-colors">Lihat Semua</a>
            </div>
            <div class="space-y-4">

                <!-- Aktivitas 1 -->
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Siswa baru terdaftar</p>
                        <p class="text-xs text-gray-500 mt-0.5">Ahmad Fauzi mendaftar sebagai siswa baru</p>
                    </div>
                    <span class="text-xs text-gray-400 whitespace-nowrap">2 jam lalu</span>
                </div>

                <!-- Aktivitas 2 -->
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-violet-50 text-violet-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Pembayaran SPP diterima</p>
                        <p class="text-xs text-gray-500 mt-0.5">Pembayaran SPP dari Siti Aminah telah diterima</p>
                    </div>
                    <span class="text-xs text-gray-400 whitespace-nowrap">5 jam lalu</span>
                </div>

                <!-- Aktivitas 3 -->
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Pendaftaran PPDB baru</p>
                        <p class="text-xs text-gray-500 mt-0.5">3 calon siswa mendaftar melalui jalur PPDB</p>
                    </div>
                    <span class="text-xs text-gray-400 whitespace-nowrap">1 hari lalu</span>
                </div>

                <!-- Aktivitas 4 -->
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-teal-50 text-teal-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Absensi kelas IX - A selesai</p>
                        <p class="text-xs text-gray-500 mt-0.5">Guru matematika telah menginput absensi hari ini</p>
                    </div>
                    <span class="text-xs text-gray-400 whitespace-nowrap">1 hari lalu</span>
                </div>

            </div>
        </div>
        

    </section>
</div>

<script>
    // Counter animation
    function countUp(el, target, suffix) {
        suffix = suffix || '';
        var dur = 1100, t0 = performance.now();
        function step(now) {
            var p = Math.min((now - t0) / dur, 1);
            var e = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * e) + suffix;
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    // Progress ring animation
    function animateRings() {
        document.querySelectorAll('.ring-fg').forEach(function(c) {
            var pct = parseInt(c.getAttribute('data-pct'));
            var circ = 119.38;
            c.style.strokeDashoffset = circ - (circ * pct / 100);
        });
    }

    window.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            countUp(document.getElementById('v1'), 8);
            countUp(document.getElementById('v2'), 5);
            countUp(document.getElementById('v3'), 6);
            countUp(document.getElementById('v4'), 67, '%');
            countUp(document.getElementById('v5'), 2);
            countUp(document.getElementById('v6'), 65, '%');
            countUp(document.getElementById('v7'), 6);
            countUp(document.getElementById('v8'), 3);
        }, 400);
        setTimeout(animateRings, 500);
    });

    // Chart: Absensi Mingguan (Bar)
    var ctxA = document.getElementById('chartAbsensi').getContext('2d');
    var gH = ctxA.createLinearGradient(0,0,0,250);
    gH.addColorStop(0,'#10B981'); gH.addColorStop(1,'#059669');
    var gI = ctxA.createLinearGradient(0,0,0,250);
    gI.addColorStop(0,'#F59E0B'); gI.addColorStop(1,'#D97706');
    var gA = ctxA.createLinearGradient(0,0,0,250);
    gA.addColorStop(0,'#F43F5E'); gA.addColorStop(1,'#E11D48');

    new Chart(ctxA, {
        type: 'bar',
        data: {
            labels: ['Senin','Selasa','Rabu','Kamis','Jumat'],
            datasets: [
                { label:'Hadir', data:[7,8,6,8,7], backgroundColor:gH, borderRadius:6, borderSkipped:false, barPercentage:0.55, categoryPercentage:0.7 },
                { label:'Izin', data:[1,0,1,0,1], backgroundColor:gI, borderRadius:6, borderSkipped:false, barPercentage:0.55, categoryPercentage:0.7 },
                { label:'Alpha', data:[0,0,1,0,0], backgroundColor:gA, borderRadius:6, borderSkipped:false, barPercentage:0.55, categoryPercentage:0.7 }
            ]
        },
        options: {
            responsive:true, maintainAspectRatio:false,
            plugins: {
                legend: { position:'top', align:'end', labels:{ color:'#6b7280', font:{ family:'Plus Jakarta Sans', size:11, weight:'600' }, boxWidth:10, boxHeight:10, borderRadius:3, useBorderRadius:true, padding:14 } },
                tooltip: { backgroundColor:'#ffffff', titleColor:'#111827', bodyColor:'#4b5563', borderColor:'#e5e7eb', borderWidth:1, cornerRadius:8, padding:10, titleFont:{ family:'Plus Jakarta Sans', weight:'700' }, bodyFont:{ family:'Plus Jakarta Sans' } }
            },
            scales: {
                x: { grid:{display:false}, ticks:{color:'#6b7280', font:{family:'Plus Jakarta Sans',size:12,weight:'600'}}, border:{display:false} },
                y: { grid:{color:'rgba(0,0,0,0.05)'}, ticks:{color:'#6b7280', font:{family:'Plus Jakarta Sans',size:11}, stepSize:2}, border:{display:false}, beginAtZero:true }
            },
            animation: { duration:1200, easing:'easeOutQuart' }
        }
    });

    // Chart: Pemasukan 6 Bulan (Line)
    var ctxP = document.getElementById('chartPemasukan').getContext('2d');
    var gArea = ctxP.createLinearGradient(0,0,0,250);
    gArea.addColorStop(0,'rgba(14,165,233,0.15)');
    gArea.addColorStop(1,'rgba(14,165,233,0)');

    new Chart(ctxP, {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],
            datasets: [{
                label:'Pemasukan (Juta Rp)',
                data:[12.5,15.2,13.8,18.4,16.1,19.7],
                borderColor:'#0EA5E9', backgroundColor:gArea, fill:true,
                tension:0.4, borderWidth:3,
                pointBackgroundColor:'#0EA5E9', pointBorderColor:'#ffffff',
                pointBorderWidth:3, pointRadius:5, pointHoverRadius:8,
                pointHoverBorderWidth:3, pointHoverBackgroundColor:'#0EA5E9', pointHoverBorderColor:'#ffffff'
            }]
        },
        options: {
            responsive:true, maintainAspectRatio:false,
            plugins: {
                legend: { position:'top', align:'end', labels:{ color:'#6b7280', font:{ family:'Plus Jakarta Sans', size:11, weight:'600' }, boxWidth:10, boxHeight:10, borderRadius:3, useBorderRadius:true, padding:14 } },
                tooltip: { backgroundColor:'#ffffff', titleColor:'#111827', bodyColor:'#4b5563', borderColor:'#e5e7eb', borderWidth:1, cornerRadius:8, padding:10, titleFont:{family:'Plus Jakarta Sans',weight:'700'}, bodyFont:{family:'Plus Jakarta Sans'}, callbacks:{ label:function(c){ return 'Rp '+c.parsed.y.toFixed(1)+' Juta'; } } }
            },
            scales: {
                x: { grid:{display:false}, ticks:{color:'#6b7280', font:{family:'Plus Jakarta Sans',size:12,weight:'600'}}, border:{display:false} },
                y: { grid:{color:'rgba(0,0,0,0.05)'}, ticks:{color:'#6b7280', font:{family:'Plus Jakarta Sans',size:11}, callback:function(v){return 'Rp '+v+'Jt';}}, border:{display:false}, beginAtZero:true }
            },
            animation: { duration:1500, easing:'easeOutQuart' }
        }
    });
</script>

@endsection