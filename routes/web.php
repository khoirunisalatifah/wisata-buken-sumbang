<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Awal Reservasi
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\Pengunjung\ReservasiController as PengunjungReservasiController;

Route::get('/', function () {
    return redirect()->route('pengunjung.reservasi.tiket');
})->name('beranda');
// Akhir Reservasi

Route::get('/', function () {
    $user = auth()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    return redirect()->route(
        $user->isPekerja() ? 'pekerja.dashboard' : 'admin.pekerjaan.karyawan.index'
    );
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
});

Route::get('/daftar', fn () => redirect()->route('login'))->name('register');

Route::post('/keluar', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

require __DIR__.'/modules/pekerja.php';

// Untuk Awal Reservasi Pengunjung - Bagian Reservasi & Kode Reservasi Otomatis
Route::prefix('reservasi-cepat')->name('pengunjung.reservasi.')->group(function () {
    Route::get('/', [PengunjungReservasiController::class, 'tiket'])->name('index');
    Route::get('/tiket', [PengunjungReservasiController::class, 'tiket'])->name('tiket');
    Route::post('/tiket', [PengunjungReservasiController::class, 'storeTiket'])->name('tiket.store');
    Route::get('/homestay', [PengunjungReservasiController::class, 'homestay'])->name('homestay');
    Route::post('/homestay', [PengunjungReservasiController::class, 'storeHomestay'])->name('homestay.store');
    Route::get('/cek', [PengunjungReservasiController::class, 'cekKode'])->name('cek');
    Route::get('/kode/{kode}', [PengunjungReservasiController::class, 'bukti'])->name('bukti');
});
// Untuk Akhir Reservasi Pengunjung - Bagian Reservasi & Kode Reservasi Otomatis

// Untuk Awal Admin - Daftar Reservasi & Konfirmasi Pembayaran QRIS / Tunai
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/reservasi-tiket', [AdminReservasiController::class, 'index'])->name('reservasi-tiket.index');
    Route::patch('/reservasi-tiket/{reservasi}/bayar', [AdminReservasiController::class, 'konfirmasiPembayaran'])->name('reservasi-tiket.bayar');
});