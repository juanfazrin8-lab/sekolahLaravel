<?php

use App\Http\Controllers\Admin\AbsenAdminController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\GuruAdminController;
use App\Http\Controllers\Admin\JadwalPelajaranAdminController;
use App\Http\Controllers\Admin\KelasAdminController;
use App\Http\Controllers\Admin\LaporanAdminController;
use App\Http\Controllers\Admin\ManajemenAdminController;
use App\Http\Controllers\Admin\MataPelajaranAdminController;
use App\Http\Controllers\Admin\NilaiAdminController;
use App\Http\Controllers\Admin\PembayaranAdminController;
use App\Http\Controllers\Admin\PengaturanAdminController;
use App\Http\Controllers\Admin\PengumumanAdminController;
use App\Http\Controllers\Admin\PPDBAdminController;
use App\Http\Controllers\Admin\SiswaAdminController;
use App\Http\Controllers\Admin\TahunAjaranAdminController;
use App\Http\Controllers\Admin\TugasMateriAdminController;
use App\Http\Controllers\Guru\AbsenGuruController;
use App\Http\Controllers\Guru\ChatGuruController;
use App\Http\Controllers\Guru\DashboardGuruController;
use App\Http\Controllers\Guru\JadwalMengajarGuruController;
use App\Http\Controllers\Guru\MateriGuruController;
use App\Http\Controllers\Guru\NilaiGuruController;
use App\Http\Controllers\Guru\PengumumanGuruController;
use App\Http\Controllers\Guru\TugasGuruController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Murid\AbsenSiswaController;
use App\Http\Controllers\Murid\DashboardSiswaController;
use App\Http\Controllers\Murid\JadwalPelajaranSiswaController;
use App\Http\Controllers\Murid\MateriSiswaController;
use App\Http\Controllers\Murid\NilaiSiswaController;
use App\Http\Controllers\Murid\PembayaranSiswaController;
use App\Http\Controllers\Murid\PengumumanSiswaController;
use App\Http\Controllers\Murid\ProfilSiswaController;
use App\Http\Controllers\Murid\TugasSiswaController;
use App\Http\Controllers\UtamaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/utama', [UtamaController::class, 'home'])->name('utama');
Route::get('/home', [UtamaController::class, 'home'])->name('home');
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'prosesLogin'])->name('proses_login');

// admin 
Route::get('admin/dashboard', [DashboardAdminController::class, 'index'])->name('dashboard');
// manajemen 
Route::get('admin/manajemen', [ManajemenAdminController::class, 'index'])->name('manajemen_admin');
Route::get('admin/manajemen/create', [ManajemenAdminController::class, 'create'])->name('admin.manajemen.create');
Route::post('admin/manajemen', [ManajemenAdminController::class, 'store'])->name('admin.manajemen.store');
Route::get('admin/manajemen/{id}/edit', [ManajemenAdminController::class, 'edit'])->name('admin.manajemen.edit');
Route::put('admin/manajemen/{id}', [ManajemenAdminController::class, 'update'])->name('admin.manajemen.update');
Route::delete('admin/manajemen/{id}', [ManajemenAdminController::class, 'destroy'])->name('admin.manajemen.destroy');
Route::get('admin/manajemen/{id}', [ManajemenAdminController::class, 'show'])->name('admin.manajemen.show');


Route::get('admin/guru', [GuruAdminController::class, 'index'])->name('guru_admin');
Route::get('admin/guru/create', [GuruAdminController::class, 'create'])->name('guru_admin.create');
Route::post('admin/guru', [GuruAdminController::class, 'store'])->name('guru_admin.store');
Route::get('admin/guru/{id}/edit', [GuruAdminController::class, 'edit'])->name('guru_admin.edit');
Route::put('admin/guru/{id}', [GuruAdminController::class, 'update'])->name('guru_admin.update');
Route::delete('admin/guru/{id}', [GuruAdminController::class, 'destroy'])->name('guru_admin.destroy');
Route::get('admin/guru/{id}', [GuruAdminController::class, 'show'])->name('guru_admin.show');

Route::get('admin/siswa', [SiswaAdminController::class, 'index'])->name('siswa_admin');
Route::get('admin/siswa/{id}/edit', [SiswaAdminController::class, 'edit'])->name('siswa_admin.edit');
Route::put('admin/siswa/{id}', [SiswaAdminController::class, 'update'])->name('siswa_admin.update');
Route::delete('admin/siswa/{id}', [SiswaAdminController::class, 'destroy'])->name('siswa_admin.destroy');
Route::get('admin/siswa/{id}', [SiswaAdminController::class, 'show'])->name('siswa_admin.show');

Route::get('admin/ppdb', [PPDBAdminController::class, 'index'])->name('ppdb_admin');

Route::get('admin/kelas', [KelasAdminController::class, 'index'])->name('kelas_admin');
Route::get('admin/kelas/create', [KelasAdminController::class, 'create'])->name('kelas_admin.create');
Route::post('admin/kelas', [KelasAdminController::class, 'store'])->name('kelas_admin.store');


Route::get('admin/mata-pelajaran', [MataPelajaranAdminController::class, 'index'])->name('mata_pelajaran_admin');
Route::get('admin/jadwal-pelajaran', [JadwalPelajaranAdminController::class, 'index'])->name('jadwal_pelajaran_admin');
Route::get('admin/absensi', [AbsenAdminController::class, 'index'])->name('absensi_admin');
Route::get('admin/nilai', [NilaiAdminController::class, 'index'])->name('nilai_admin');
Route::get('admin/tugas-materi', [TugasMateriAdminController::class, 'index'])->name('tugas_materi_admin');
Route::get('admin/pengumuman', [PengumumanAdminController::class, 'index'])->name('pengumuman_admin');
Route::get('admin/spp', [PembayaranAdminController::class, 'index'])->name('spp_admin');
Route::get('admin/tahun-ajaran', [TahunAjaranAdminController::class, 'index'])->name('tahun_ajaran_admin');
Route::get('admin/laporan', [LaporanAdminController::class, 'index'])->name('laporan_admin');
Route::get('admin/pengaturan', [PengaturanAdminController::class, 'index'])->name('pengaturan_admin');


// guru 
Route::get('guru/dashboard', [DashboardGuruController::class, 'index'])->name('dashboard_guru');
Route::get('guru/jadwal-mengajar', [JadwalMengajarGuruController::class, 'index'])->name('jadwal_mengajar_guru');
Route::get('guru/absen', [AbsenGuruController::class, 'index'])->name('absen_guru');
Route::get('guru/nilai', [NilaiGuruController::class, 'index'])->name('nilai_guru');
Route::get('guru/tugas', [TugasGuruController::class, 'index'])->name('tugas_guru');
Route::get('guru/materi', [MateriGuruController::class, 'index'])->name('materi_guru');
Route::get('guru/pengumuman', [PengumumanGuruController::class, 'index'])->name('pengumuman_guru');
Route::get('guru/chat', [ChatGuruController::class, 'index'])->name('chat_guru');

// siswa
Route::get('murid/dashboard', [DashboardSiswaController::class, 'index'])->name('dashboard_murid');
Route::get('murid/profil', [ProfilSiswaController::class, 'index'])->name('profil_murid');
Route::get('murid/jadwal-pelajaran', [JadwalPelajaranSiswaController::class, 'index'])->name('jadwal_pelajaran_murid');
Route::get('murid/absen', [AbsenSiswaController::class, 'index'])->name('absen_murid');
Route::get('murid/nilai', [NilaiSiswaController::class, 'index'])->name('nilai_murid');
Route::get('murid/tugas', [TugasSiswaController::class, 'index'])->name('tugas_murid');
Route::get('murid/materi', [MateriSiswaController::class, 'index'])->name('materi_murid');
Route::get('murid/pembayaran', [PembayaranSiswaController::class, 'index'])->name('pembayaran_murid');
Route::get('murid/pengumuman', [PengumumanSiswaController::class, 'index'])->name('pengumuman_murid');
