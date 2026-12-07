<?php

use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PuskesmasController;
use App\Http\Controllers\RiwayatController;
use App\Http\Middleware\PortalPengunjung;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Kader: jadwal, pengunjung, pemeriksaan dasar (tahap 1), laporan bulanan
Route::middleware(['auth', 'role:kader'])->group(function () {
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal/{jadwal}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

    Route::get('/pengunjung', [PengunjungController::class, 'index'])->name('pengunjung.index');
    Route::get('/pengunjung/create', [PengunjungController::class, 'create'])->name('pengunjung.create');
    Route::post('/pengunjung', [PengunjungController::class, 'store'])->name('pengunjung.store');
    Route::get('/pengunjung/{pengunjung}/edit', [PengunjungController::class, 'edit'])->name('pengunjung.edit');
    Route::put('/pengunjung/{pengunjung}', [PengunjungController::class, 'update'])->name('pengunjung.update');

    Route::get('/kunjungan/create/{pengunjung}', [KunjunganController::class, 'create'])->name('kunjungan.create');
    Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
    Route::get('/kunjungan/{kunjungan}/edit', [KunjunganController::class, 'edit'])->name('kunjungan.edit');
    Route::put('/kunjungan/{kunjungan}', [KunjunganController::class, 'update'])->name('kunjungan.update');
    Route::delete('/kunjungan/{kunjungan}', [KunjunganController::class, 'destroy'])->name('kunjungan.destroy');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/{laporan}', [LaporanController::class, 'show'])->name('laporan.show');
    Route::post('/laporan/{laporan}/kirim', [LaporanController::class, 'kirim'])->name('laporan.kirim');
});

// Unduh CSV laporan: kader, dan Puskesmas (hanya laporan yang sudah dikirim)
Route::middleware(['auth', 'role:kader|puskesmas'])->group(function () {
    Route::get('/laporan/{laporan}/csv', [LaporanController::class, 'csv'])->name('laporan.csv');
});

// Petugas kesehatan: pemeriksaan lanjutan (tahap 2)
Route::middleware(['auth', 'role:petugas_kesehatan'])->group(function () {
    Route::get('/pemeriksaan', [PemeriksaanController::class, 'index'])->name('pemeriksaan.index');
    Route::get('/pemeriksaan/{kunjungan}/edit', [PemeriksaanController::class, 'edit'])->name('pemeriksaan.edit');
    Route::put('/pemeriksaan/{kunjungan}', [PemeriksaanController::class, 'update'])->name('pemeriksaan.update');
});

// Kader dan petugas kesehatan: riwayat
Route::middleware(['auth', 'role:kader|petugas_kesehatan'])->group(function () {
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/kunjungan/{kunjungan}', [RiwayatController::class, 'show'])->name('riwayat.show');
});

// Puskesmas: laporan masuk dan jadwal posyandu berikutnya
Route::middleware(['auth', 'role:puskesmas'])->prefix('puskesmas')->name('puskesmas.')->group(function () {
    Route::get('/laporan', [PuskesmasController::class, 'laporanIndex'])->name('laporan.index');
    Route::get('/laporan/{laporan}', [PuskesmasController::class, 'laporanShow'])->name('laporan.show');
    Route::post('/laporan/{laporan}/terima', [PuskesmasController::class, 'terima'])->name('laporan.terima');

    Route::get('/jadwal', [PuskesmasController::class, 'jadwalIndex'])->name('jadwal.index');
    Route::post('/jadwal', [PuskesmasController::class, 'jadwalStore'])->name('jadwal.store');
});

// Portal pengunjung: login dengan NIK dan tanggal lahir, hanya melihat riwayat sendiri
Route::prefix('portal')->name('portal.')->group(function () {
    Route::get('/masuk', [PortalController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [PortalController::class, 'login'])->middleware('throttle:30,1')->name('masuk');

    Route::middleware(PortalPengunjung::class)->group(function () {
        Route::get('/', [PortalController::class, 'beranda'])->name('beranda');
        Route::get('/kunjungan/{kunjungan}', [PortalController::class, 'show'])->name('kunjungan');
        Route::post('/keluar', [PortalController::class, 'logout'])->name('keluar');
    });
});

require __DIR__ . '/auth.php';
