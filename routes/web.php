<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\KampusController;
use App\Http\Controllers\Admin\BidangController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LaporanMagangController as AdminLaporanMagangController;
use App\Http\Controllers\Admin\PesanController as AdminPesanController;
use App\Http\Controllers\Mahasiswa\MahasiswaController;
use App\Http\Controllers\Mahasiswa\ProfilController;
use App\Http\Controllers\Mahasiswa\PengajuanController as MhsPengajuanController;
use App\Http\Controllers\Mahasiswa\LogbookController;
use App\Http\Controllers\Mahasiswa\SertifikatController;
use App\Http\Controllers\Mahasiswa\LaporanMagangController as MhsLaporanMagangController;
use App\Http\Controllers\Mahasiswa\PesanController as MhsPesanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BidangMagangController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/bidang-magang', [BidangMagangController::class, 'index'])->name('bidang-magang.index');
Route::get('/bidang-magang/{bidang:slug}', [BidangMagangController::class, 'show'])->name('bidang-magang.show');
Route::get('/bidang-magang/{bidang:slug}/ajukan', [BidangMagangController::class, 'apply'])->name('bidang-magang.apply');

/*
|--------------------------------------------------------------------------
| Redirect setelah login
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [LandingController::class, 'redirectDashboard'])
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Master Data Kampus (CRUD)
    Route::resource('kampus', KampusController::class)->parameters(['kampus' => 'kampus']);

    // Bidang Magang (CRUD)
    Route::resource('bidang', BidangController::class);

    // Manajemen User & Mahasiswa (CRUD)
    Route::resource('users', UserController::class);

    // Verifikasi & Approval Pengajuan Magang
    Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{pengajuan}', [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
    Route::put('/pengajuan/{pengajuan}/status', [AdminPengajuanController::class, 'updateStatus'])->name('pengajuan.update-status');

    // Laporan & Rekapitulasi (Export PDF/Excel)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

    // Verifikasi Laporan Magang (dari mahasiswa)
    Route::get('/laporan-magang', [AdminLaporanMagangController::class, 'index'])->name('laporan-magang.index');
    Route::get('/laporan-magang/{laporan}', [AdminLaporanMagangController::class, 'show'])->name('laporan-magang.show');
    Route::put('/laporan-magang/{laporan}/status', [AdminLaporanMagangController::class, 'updateStatus'])->name('laporan-magang.update-status');

    // Pesan Masuk dari Mahasiswa (via Telegram)
    Route::get('/pesan', [AdminPesanController::class, 'index'])->name('pesan.index');
});

/*
|--------------------------------------------------------------------------
| MAHASISWA ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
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

    // Hubungi Admin (Pesan via Telegram)
    Route::get('/pesan', [MhsPesanController::class, 'create'])->name('pesan.create');
    Route::post('/pesan', [MhsPesanController::class, 'store'])->name('pesan.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';