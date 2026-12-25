<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CustomHamperController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\OccasionController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuotationController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------- publik
Route::get('/', HomeController::class)->name('home');
Route::get('/bahasa/{locale}', LocaleController::class)->name('locale');
Route::get('/koleksi', [CatalogController::class, 'index'])->name('koleksi.index');
Route::get('/koleksi/{produk}', [CatalogController::class, 'show'])->name('koleksi.show');
Route::get('/perayaan', [OccasionController::class, 'index'])->name('perayaan.index');
Route::get('/custom', [CustomHamperController::class, 'create'])->name('custom.create');

// ---------------------------------------------------------------- autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/lupa-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'email'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ---------------------------------------------------------------- customer
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/koleksi/{produk}/pesan', [OrderController::class, 'createReady'])->name('pesan.create');
    Route::post('/koleksi/{produk}/pesan', [OrderController::class, 'storeReady'])->name('pesan.store');
    Route::post('/custom', [CustomHamperController::class, 'store'])->name('custom.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [OrderController::class, 'show'])->name('pesanan.show');
    Route::get('/pesanan/{pesanan}/ubah', [OrderController::class, 'edit'])->name('pesanan.edit');
    Route::put('/pesanan/{pesanan}', [OrderController::class, 'update'])->name('pesanan.update');
    Route::post('/pesanan/{pesanan}/batal', [OrderController::class, 'batal'])->name('pesanan.batal');
    Route::post('/pesanan/{pesanan}/terima', [OrderController::class, 'terima'])->name('pesanan.terima');
    Route::post('/pesanan/{pesanan}/penawaran', [QuotationController::class, 'respond'])->name('penawaran.respon');
    Route::post('/pesanan/{pesanan}/bayar', [PaymentController::class, 'store'])->name('pembayaran.store');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'password'])->name('profil.password');
});

// Bukti pembayaran privat: pemilik pesanan dan Admin (diatur oleh PesananPolicy)
Route::get('/pesanan/{pesanan}/bukti', [OrderController::class, 'bukti'])->middleware('auth')->name('pembayaran.bukti');

// ---------------------------------------------------------------- admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AdminLoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [Admin\AdminLoginController::class, 'login'])->middleware('throttle:10,1');
    });
    Route::post('/logout', [Admin\AdminLoginController::class, 'logout'])->name('logout')->middleware('auth');

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');

        Route::resource('produk', Admin\ProdukController::class)->except('show');
        Route::resource('kategori', Admin\KategoriController::class)->except('show');
        Route::resource('hadiah', Admin\HadiahController::class)->except('show');
        Route::resource('kemasan', Admin\KemasanController::class)->except('show');

        Route::get('/permintaan', [Admin\PermintaanController::class, 'index'])->name('permintaan.index');
        Route::get('/permintaan/{pesanan}', [Admin\PermintaanController::class, 'show'])->name('permintaan.show');
        Route::post('/permintaan/{pesanan}/tinjau', [Admin\PermintaanController::class, 'tinjau'])->name('permintaan.tinjau');

        Route::get('/penawaran', [Admin\PenawaranController::class, 'index'])->name('penawaran.index');
        Route::get('/penawaran/{pesanan}', [Admin\PenawaranController::class, 'create'])->name('penawaran.create');
        Route::post('/penawaran/{pesanan}', [Admin\PenawaranController::class, 'store'])->name('penawaran.store');

        Route::get('/pembayaran', [Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::get('/pembayaran/{pesanan}', [Admin\PembayaranController::class, 'show'])->name('pembayaran.show');
        Route::post('/pembayaran/{pesanan}/verifikasi', [Admin\PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');

        Route::get('/produksi', [Admin\ProduksiController::class, 'index'])->name('produksi.index');
        Route::post('/produksi/{pesanan}/mulai', [Admin\ProduksiController::class, 'mulai'])->name('produksi.mulai');
        Route::post('/produksi/{pesanan}/siap', [Admin\ProduksiController::class, 'siap'])->name('produksi.siap');

        Route::get('/pengiriman', [Admin\PengirimanController::class, 'index'])->name('pengiriman.index');
        Route::post('/pengiriman/{pesanan}/kirim', [Admin\PengirimanController::class, 'kirim'])->name('pengiriman.kirim');

        Route::get('/pesanan', [Admin\PesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [Admin\PesananController::class, 'show'])->name('pesanan.show');
        Route::post('/pesanan/{pesanan}/batal', [Admin\PesananController::class, 'batal'])->name('pesanan.batal');
        Route::post('/pesanan/{pesanan}/selesai', [Admin\PesananController::class, 'selesai'])->name('pesanan.selesai');
    });
});
