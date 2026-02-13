<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua route aplikasi dikelompokkan berdasarkan fungsinya
|
*/

// ====================== AUTH ======================
Route::view('login', 'auth.login')->name('login')->middleware('guest');
Route::post('login', [AuthController::class, 'login'])->middleware('guest');
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ====================== DASHBOARD & PROFILE ======================
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::singleton('profile', ProfileController::class);

    // ====================== USER MANAGEMENT (khusus admin) ======================
    Route::resource('user', UserController::class)->middleware('can:admin');

    // ====================== MASTER DATA ======================
    Route::resource('pelanggan', PelangganController::class);
    Route::get('/search/pelanggan', [PelangganController::class, 'search'])->name('search.pelanggan');
    Route::resource('kategori', KategoriController::class)->middleware('can:admin');
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index')->middleware('can:admin');
    Route::get('/kategori/search', [KategoriController::class, 'index'])->name('kategori.search');
    Route::resource('produk', ProdukController::class);
    Route::get('/Produk/search', [ProdukController::class, 'index'])->name('produk.search');

    // ---- Stok ----
    Route::get('stok/produk', [StokController::class, 'produk'])->name('stok.produk');
    Route::resource('stok', StokController::class)->only('index', 'create', 'store', 'edit', 'update', 'destroy');

    // ====================== TRANSAKSI ======================
    // ---- Transaksi produk & pelanggan ----
    Route::get('transaksi/produk', [TransaksiController::class, 'produk'])->name('transaksi.produk');
    Route::get('transaksi/pelanggan', [TransaksiController::class, 'pelanggan'])->name('transaksi.pelanggan');
    Route::post('transaksi/pelanggan', [TransaksiController::class, 'addPelanggan'])->name('transaksi.pelanggan.add');

    // ---- Transaksi utama ----
    Route::get('transaksi/{transaksi}/cetak', [TransaksiController::class, 'cetak'])->name('transaksi.cetak');
    Route::resource('transaksi', TransaksiController::class)->except('edit', 'update');

    // ---- Cart ----
    Route::get('cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::resource('cart', CartController::class)
        ->except('create', 'show', 'edit')
        ->parameters(['cart' => 'hash']);

    // ====================== LAPORAN ======================
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/harian', [LaporanController::class, 'harian'])->name('laporan.harian');
    Route::get('laporan/bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');

    // ====================== UTILITY ======================
    Route::get('/produk/{kode_produk}/qr', function($kode_produk) {
        $path = storage_path('app/public/qr/' . $kode_produk . '.svg');
        if (!file_exists($path)) abort(404);
        return response()->file($path);
    });
});
