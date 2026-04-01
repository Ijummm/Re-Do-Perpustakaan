<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoribukuController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth', 'prevent-back'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [BukuController::class, 'dashboard'])->name('dashboard');

    // Buku & Kategori (Resource & Manual)
    Route::resource('buku', BukuController::class);
    Route::get('/kategori', [KategoribukuController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoribukuController::class, 'store'])->name('kategori.store');
    Route::delete('/kategori/{id}', [KategoribukuController::class, 'destroy'])->name('kategori.destroy');

    // Manajemen Petugas (Hanya Admin)
    Route::get('/registrasi-petugas', [AuthController::class, 'showRegisterPetugas'])->name('petugas.create');
    Route::post('/registrasi-petugas', [AuthController::class, 'storePetugas'])->name('petugas.store');

    // Alur Peminjaman & Pengembalian
    Route::get('/pinjam/{id}', [PeminjamanController::class, 'create'])->name('pinjam.create');
    Route::post('/pinjam/store', [PeminjamanController::class, 'store'])->name('pinjam.store');
    Route::get('/peminjaman-saya', [PeminjamanController::class, 'koleksi'])->name('peminjaman.index');
    
    // Aksi Status Peminjaman
    Route::post('/peminjaman/kembali/{id}', [PeminjamanController::class, 'kembali'])->name('pinjam.kembali');
    Route::post('/peminjaman/setujui/{id}', [PeminjamanController::class, 'setujuiPengembalian'])->name('pinjam.setujui');

    // Laporan
    Route::get('/laporan', [PeminjamanController::class, 'laporan'])->name('laporan.index');
});