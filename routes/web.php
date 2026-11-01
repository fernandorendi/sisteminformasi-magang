<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\KampusController;
use App\Http\Controllers\SuperAdmin\BidangController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Pembimbing\DashboardController as PembimbingDashboardController;
use App\Http\Controllers\Pembimbing\LogbookController as PembimbingLogbookController;
use App\Http\Controllers\Pembimbing\LaporanMagangController as PembimbingLaporanMagangController;
use App\Http\Controllers\Mahasiswa\MahasiswaController;
use App\Http\Controllers\Mahasiswa\ProfilController;
use App\Http\Controllers\Mahasiswa\PengajuanController as MhsPengajuanController;
use App\Http\Controllers\Mahasiswa\LogbookController;
use App\Http\Controllers\Mahasiswa\SertifikatController;
use App\Http\Controllers\Mahasiswa\LaporanMagangController as MhsLaporanMagangController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BidangMagangController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Landing Page & Bidang Magang (publik)
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Daftar bidang sekarang ada di beranda (#bidang)
Route::get('/bidang-magang', fn () => redirect()->to(route('landing') . '#bidang'))
    ->name('bidang-magang.index');
Route::get('/bidang-magang/{bidang:slug}', [BidangMagangController::class, 'show'])->name('bidang-magang.show');
Route::get('/bidang-magang/{bidang:slug}/ajukan', [BidangMagangController::class, 'apply'])->name('bidang-magang.apply');

/*
|--------------------------------------------------------------------------
| Redirect setelah login (sesuai role)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [LandingController::class, 'redirectDashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| SUPER ADMIN (Divisi TIK)
| Dashboard, manajemen akun, data kampus, bidang magang
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');

    // Manajemen User (akun admin, pembimbing & mahasiswa)
    Route::resource('users', UserController::class);

    // Master Data Kampus (CRUD)
    Route::resource('kampus', KampusController::class)->parameters(['kampus' => 'kampus']);

    // Bidang Magang (CRUD)
    Route::resource('bidang', BidangController::class);
});

/*
|--------------------------------------------------------------------------
| ADMIN (Divisi IKP)
| Dashboard, verifikasi pengajuan, laporan (rekap)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Verifikasi & Approval Pengajuan Magang
    Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{pengajuan}', [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
    Route::put('/pengajuan/{pengajuan}/status', [AdminPengajuanController::class, 'updateStatus'])->name('pengajuan.update-status');

    // Laporan & Rekapitulasi (Export PDF/Excel)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
});

/*
|--------------------------------------------------------------------------
| PEMBIMBING (per bidang/divisi)
| Dashboard, logbook mahasiswa, verifikasi laporan magang
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:pembimbing'])->prefix('pembimbing')->name('pembimbing.')->group(function () {
    Route::get('/dashboard', [PembimbingDashboardController::class, 'index'])->name('dashboard');

    // Melihat Logbook Mahasiswa bimbingan (hanya baca)
    Route::get('/logbook', [PembimbingLogbookController::class, 'index'])->name('logbook.index');

    // Verifikasi Laporan Magang
    Route::get('/laporan-magang', [PembimbingLaporanMagangController::class, 'index'])->name('laporan-magang.index');
    Route::get('/laporan-magang/{laporan}', [PembimbingLaporanMagangController::class, 'show'])->name('laporan-magang.show');
    Route::put('/laporan-magang/{laporan}/status', [PembimbingLaporanMagangController::class, 'updateStatus'])->name('laporan-magang.update-status');
});

/*
|--------------------------------------------------------------------------
| MAHASISWA
| Dashboard, pengajuan magang, logbook harian, laporan magang, cetak sertifikat
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');

    // Profil Saya & Data Kampus
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Form Pengajuan Magang & Upload Dokumen
    Route::resource('pengajuan', MhsPengajuanController::class)->except(['destroy']);

    // Logbook Kegiatan Harian (CRUD)
    Route::resource('logbook', LogbookController::class);

    // Cetak Surat / Sertifikat
    Route::get('/sertifikat/{pengajuan}', [SertifikatController::class, 'cetak'])->name('sertifikat.cetak');

    // Laporan Magang
    Route::get('/laporan', [MhsLaporanMagangController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/{pengajuan}/create', [MhsLaporanMagangController::class, 'create'])->name('laporan.create');
    Route::post('/laporan/{pengajuan}', [MhsLaporanMagangController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/{laporan}/detail', [MhsLaporanMagangController::class, 'show'])->name('laporan.show');
    Route::get('/laporan/{laporan}/edit', [MhsLaporanMagangController::class, 'edit'])->name('laporan.edit');
    Route::put('/laporan/{laporan}', [MhsLaporanMagangController::class, 'update'])->name('laporan.update');
});

/*
|--------------------------------------------------------------------------
| Profil akun (semua user yang login, termasuk yang belum verifikasi email)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';