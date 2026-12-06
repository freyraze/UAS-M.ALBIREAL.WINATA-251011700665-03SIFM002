<?php

use App\Http\Controllers\Admin\ArtikelAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriAdminController;
use App\Http\Controllers\Admin\LayananAdminController;
use App\Http\Controllers\Admin\ProfilAdminController;
use App\Http\Controllers\Admin\UlasanAdminController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\UlasanController;
use App\Models\Profil;
use Illuminate\Support\Facades\Route;

/* ---------- Halaman publik ---------- */
Route::get('/', [HomeController::class, 'index'])->name('beranda');
Route::get('/tentang', function () {
    return view('page.about', ['profil' => Profil::utama()]);
})->name('tentang');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
Route::get('/layanan/{layanan}', [LayananController::class, 'show'])->name('layanan.show');
Route::post('/layanan/{layanan}/ulasan', [UlasanController::class, 'store'])->middleware('throttle:6,1')->name('ulasan.simpan');

/* ---------- Keranjang sewa (session) ---------- */
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang');
Route::post('/keranjang/tambah/{layanan}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::patch('/keranjang/{kunci}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
Route::delete('/keranjang/{kunci}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
Route::delete('/keranjang', [KeranjangController::class, 'kosongkan'])->name('keranjang.kosongkan');

Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel');
Route::get('/artikel/{artikel}', [ArtikelController::class, 'show'])->name('artikel.show');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');
Route::get('/kontak', function () {
    return view('page.kontak', ['profil' => Profil::utama()]);
})->name('kontak');

/* ---------- Autentikasi manual ---------- */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* ---------- Halaman admin (dilindungi middleware) ---------- */
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfilAdminController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilAdminController::class, 'update'])->name('profil.update');

    // Report PDF harus didaftarkan sebelum resource agar tidak dianggap {layanan}
    Route::get('/layanan/laporan', [LayananAdminController::class, 'laporan'])->name('layanan.laporan');

    Route::resource('layanan', LayananAdminController::class)->except('show')->parameters(['layanan' => 'layanan']);
    Route::resource('artikel', ArtikelAdminController::class)->except('show')->parameters(['artikel' => 'artikel']);
    Route::resource('galeri', GaleriAdminController::class)->except('show')->parameters(['galeri' => 'galeri']);
    Route::resource('ulasan', UlasanAdminController::class)->only(['index', 'destroy'])->parameters(['ulasan' => 'ulasan']);
});

Route::get('/cek-env', function () {
    $semua = array_merge(getenv(), $_ENV, $_SERVER);
    $nama = array_filter(array_keys($semua), fn($k) => str_contains($k, 'DB_') || str_contains($k, 'DATABASE') || str_contains($k, 'MYSQL'));
    return array_values($nama);
});