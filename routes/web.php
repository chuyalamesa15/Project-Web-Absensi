<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboard;
use App\Http\Controllers\Dosen\SesiAbsensiController;
use App\Http\Controllers\Dosen\AbsensiController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboard;
use App\Http\Controllers\Mahasiswa\RiwayatController;
use App\Http\Controllers\Mahasiswa\IzinController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// ================= AUTH =================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'register'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ================= ADMIN =================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);
    Route::resource('dosen', DosenController::class)->except(['show']);
    Route::resource('matakuliah', MataKuliahController::class)->except(['show']);

    Route::resource('kelas', KelasController::class)->except(['show'])->parameters(['kelas' => 'kela']);
    Route::get('kelas/{kela}/peserta', [KelasController::class, 'peserta'])->name('kelas.peserta');
    Route::post('kelas/{kela}/peserta', [KelasController::class, 'simpanPeserta'])->name('kelas.peserta.simpan');

    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
});

// ================= DOSEN =================
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', [DosenDashboard::class, 'index'])->name('dashboard');

    Route::get('kelas/{kela}/sesi', [SesiAbsensiController::class, 'index'])->name('sesi.index');
    Route::post('kelas/{kela}/sesi', [SesiAbsensiController::class, 'store'])->name('sesi.store');
    Route::post('kelas/{kela}/sesi/{sesi}/toggle', [SesiAbsensiController::class, 'toggle'])->name('sesi.toggle');
    Route::delete('kelas/{kela}/sesi/{sesi}', [SesiAbsensiController::class, 'destroy'])->name('sesi.destroy');

    Route::get('kelas/{kela}/sesi/{sesi}/absensi', [AbsensiController::class, 'edit'])->name('absensi.edit');
    Route::put('kelas/{kela}/sesi/{sesi}/absensi', [AbsensiController::class, 'update'])->name('absensi.update');
});

// ================= MAHASISWA =================
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaDashboard::class, 'index'])->name('dashboard');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
    Route::put('/absensi/{absensi}', [IzinController::class, 'update'])->name('absensi.update');
});
