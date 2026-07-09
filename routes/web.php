<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;

/*
|--------------------------------------------------------------------------
| Halaman Awal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    // ==========================
    // Master Kategori (FULL AJAX)
    // ==========================

    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    Route::get('/kategori/data', [KategoriController::class, 'getData'])
        ->name('kategori.data');

    Route::get('/kategori/search', [KategoriController::class, 'search'])
        ->name('kategori.search');

    Route::post('/kategori', [KategoriController::class, 'store'])
        ->name('kategori.store');

    Route::get('/kategori/{kategori}/edit', [KategoriController::class, 'edit'])
        ->name('kategori.edit');

    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])
        ->name('kategori.update');

    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])
        ->name('kategori.destroy');


    // ==========================
    // Master Barang (FULL AJAX)
    // ==========================

    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');

    Route::get('/barang/data', [BarangController::class, 'getData'])
        ->name('barang.data');

    Route::get('/barang/search', [BarangController::class, 'search'])
        ->name('barang.search');

    Route::post('/barang', [BarangController::class, 'store'])
        ->name('barang.store');

    Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])
        ->name('barang.edit');

    Route::put('/barang/{barang}', [BarangController::class, 'update'])
        ->name('barang.update');

    Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])
        ->name('barang.destroy');

    Route::get('/cek-kode-barang', [BarangController::class, 'cekKode'])
        ->name('barang.cekKode');


    // ==========================
    // Transaksi Barang Masuk (FULL AJAX)
    // ==========================

    Route::get('/barang-masuk', [BarangMasukController::class, 'index'])
        ->name('barang-masuk.index');

    Route::get('/barang-masuk/data', [BarangMasukController::class, 'getData'])
        ->name('barang-masuk.data');

    Route::get('/barang-masuk/search', [BarangMasukController::class, 'search'])
        ->name('barang-masuk.search');

    Route::post('/barang-masuk', [BarangMasukController::class, 'store'])
        ->name('barang-masuk.store');

    Route::get('/barang-masuk/{barangMasuk}/edit', [BarangMasukController::class, 'edit'])
        ->name('barang-masuk.edit');

    Route::put('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'update'])
        ->name('barang-masuk.update');

    Route::delete('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'destroy'])
        ->name('barang-masuk.destroy');


    // ==========================
    // Transaksi Barang Keluar (FULL AJAX)
    // ==========================

    // Halaman utama
    Route::get('/barang-keluar', [BarangKeluarController::class, 'index'])
        ->name('barang-keluar.index');

    // Ambil semua data
    Route::get('/barang-keluar/data', [BarangKeluarController::class, 'getData'])
        ->name('barang-keluar.data');

    // Live Search
    Route::get('/barang-keluar/search', [BarangKeluarController::class, 'search'])
        ->name('barang-keluar.search');

    // Simpan
    Route::post('/barang-keluar', [BarangKeluarController::class, 'store'])
        ->name('barang-keluar.store');

    // Ambil 1 data untuk edit
    Route::get('/barang-keluar/{barangKeluar}/edit', [BarangKeluarController::class, 'edit'])
        ->name('barang-keluar.edit');

    // Update
    Route::put('/barang-keluar/{barangKeluar}', [BarangKeluarController::class, 'update'])
        ->name('barang-keluar.update');

    // Hapus
    Route::delete('/barang-keluar/{barangKeluar}', [BarangKeluarController::class, 'destroy'])
        ->name('barang-keluar.destroy');

    // Ambil data barang untuk dropdown
    Route::get('/barang-keluar/barang', [BarangKeluarController::class, 'getBarang'])
        ->name('barang-keluar.barang');

}); // <-- ADMIN GROUP SELESAI

/*
|--------------------------------------------------------------------------
| User
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';