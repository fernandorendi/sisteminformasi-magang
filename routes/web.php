<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\PengajuanPublikController;
use App\Http\Controllers\Admin\PengajuanPublikController as AdminPengajuanPublikController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\KampusController;
use App\Http\Controllers\SuperAdmin\BidangController;
use App\Http\Controllers\Admin\BidangController as AdminBidangController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PembimbingController;
use App\Http\Controllers\Pembimbing\DashboardController as PembimbingDashboardController;
use App\Http\Controllers\Pembimbing\LogbookController as PembimbingLogbookController;
use App\Http\Controllers\Pembimbing\LaporanMagangController as PembimbingLaporanMagangController;
use App\Http\Controllers\Pembimbing\MahasiswaBimbinganController;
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

// Pengajuan magang langsung dari landing page (tanpa login) + cek status
Route::post('/pengajuan-magang', [PengajuanPublikController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('pengajuan-publik.store');
Route::post('/pengajuan-magang/cek-status', [PengajuanPublikController::class, 'cekStatus'])
    ->middleware('throttle:15,1')
    ->name('pengajuan-publik.cek-status');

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
| Dashboard, bidang magang, verifikasi pengajuan, laporan (rekap)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Bidang Magang (CRUD) — Admin juga dapat mengatur bidang
    Route::resource('bidang', AdminBidangController::class);

    // Verifikasi & Approval Pengajuan Magang
    Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{pengajuan}', [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
    Route::put('/pengajuan/{pengajuan}/status', [AdminPengajuanController::class, 'updateStatus'])->name('pengajuan.update-status');

    // Pengajuan dari landing page (tanpa login)
    Route::get('/pengajuan-publik', [AdminPengajuanPublikController::class, 'index'])->name('pengajuan-publik.index');
    Route::get('/pengajuan-publik/{pengajuanPublik}', [AdminPengajuanPublikController::class, 'show'])->name('pengajuan-publik.show');
    Route::put('/pengajuan-publik/{pengajuanPublik}/status', [AdminPengajuanPublikController::class, 'updateStatus'])->name('pengajuan-publik.update-status');
    Route::get('/pengajuan-publik/{pengajuanPublik}/berkas/{jenis}', [AdminPengajuanPublikController::class, 'berkas'])
        ->whereIn('jenis', ['khs', 'surat'])->name('pengajuan-publik.berkas');
    Route::get('/pengajuan-publik/{pengajuanPublik}/anggota/{index}/khs', [AdminPengajuanPublikController::class, 'berkasAnggota'])
        ->whereNumber('index')->name('pengajuan-publik.berkas-anggota');

    // Pemberian nama kelompok (diisi admin)
    Route::put('/pengajuan/{pengajuan}/nama-kelompok', [AdminPengajuanController::class, 'updateNamaKelompok'])->name('pengajuan.update-nama-kelompok');

    // Penentuan Pembimbing Mahasiswa (sesuai bidang, menunggu persetujuan pembimbing)
    Route::get('/pembimbing', [PembimbingController::class, 'index'])->name('pembimbing.index');
    Route::put('/pembimbing/{pengajuan}', [PembimbingController::class, 'update'])->name('pembimbing.update');

    // Laporan & Rekapitulasi (Export PDF/Excel)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
});

/*
|--------------------------------------------------------------------------
| PEMBIMBING (per bidang/divisi)
| Dashboard, persetujuan mahasiswa bimbingan, logbook, verifikasi laporan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:pembimbing'])->prefix('pembimbing')->name('pembimbing.')->group(function () {
    Route::get('/dashboard', [PembimbingDashboardController::class, 'index'])->name('dashboard');

    // Persetujuan mahasiswa yang akan dibimbing
    Route::get('/mahasiswa-bimbingan', [MahasiswaBimbinganController::class, 'index'])->name('mahasiswa-bimbingan.index');
    Route::put('/mahasiswa-bimbingan/{pengajuan}', [MahasiswaBimbinganController::class, 'update'])->name('mahasiswa-bimbingan.update');

    // Verifikasi Logbook Mahasiswa bimbingan
    Route::get('/logbook', [PembimbingLogbookController::class, 'index'])->name('logbook.index');
    Route::get('/logbook/mahasiswa/{pengajuan}', [PembimbingLogbookController::class, 'mahasiswa'])->name('logbook.mahasiswa');
    Route::get('/logbook/{logbook}', [PembimbingLogbookController::class, 'show'])->name('logbook.show');
    Route::put('/logbook/{logbook}/status', [PembimbingLogbookController::class, 'updateStatus'])->name('logbook.update-status');

    // Verifikasi Laporan Magang
    Route::get('/laporan-magang', [PembimbingLaporanMagangController::class, 'index'])->name('laporan-magang.index');
    Route::get('/laporan-magang/{laporan}', [PembimbingLaporanMagangController::class, 'show'])->name('laporan-magang.show');
    Route::put('/laporan-magang/{laporan}/status', [PembimbingLaporanMagangController::class, 'updateStatus'])->name('laporan-magang.update-status');
});

/*
|--------------------------------------------------------------------------
| MAHASISWA
| Dashboard, pengajuan magang, logbook harian, laporan magang, sertifikat
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');

    // Profil Saya & Data Kampus
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Form Pengajuan Magang & Upload Dokumen
    // (cek-anggota harus di atas resource agar tidak dianggap {pengajuan})
    Route::get('/pengajuan/cek-anggota', [MhsPengajuanController::class, 'cekAnggota'])->name('pengajuan.cek-anggota');
    Route::resource('pengajuan', MhsPengajuanController::class)->except(['destroy']);

    // Rekap Logbook (PDF + gambar bukti)
    Route::get('/logbook-rekap', [LogbookController::class, 'rekapPdf'])->name('logbook.rekap');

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