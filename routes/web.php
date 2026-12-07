<?php

use App\Http\Controllers\Admin\CatalogController as AdminCatalogController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FinancialReportController as AdminFinancialReportController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\StandardSizeController as AdminStandardSizeController;
use App\Http\Controllers\Admin\WoodTypeController as AdminWoodTypeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Halaman Publik & Pelanggan
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('katalog.index');
Route::get('/panduan', [CatalogController::class, 'guide'])->name('guide.index');

Route::get('/pesan-kusen', [OrderController::class, 'create'])->name('orders.create');
Route::post('/pesan-kusen', [OrderController::class, 'store'])->name('orders.store');
Route::get('/cek-status', [OrderController::class, 'track'])->name('orders.track');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    // Pesanan Pelanggan & Upload DP
    Route::get('/pesanan-saya', [OrderController::class, 'myOrders'])->name('orders.my');
    Route::post('/pesanan-saya/{order}/bukti-dp', [OrderController::class, 'uploadDpProof'])->name('orders.uploadDp');

    // Notifikasi In-App
    Route::post('/notifikasi/{notification}/baca', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
});

// Panel Admin Toko Kusen PD. Nur Jaya
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Kelola Pesanan & Verifikasi DP
    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::post('/pesanan/{order}/terima', [AdminOrderController::class, 'accept'])->name('orders.accept');
    Route::post('/pesanan/{order}/tolak', [AdminOrderController::class, 'reject'])->name('orders.reject');
    Route::post('/pesanan/{order}/verifikasi-dp', [AdminOrderController::class, 'verifyDp'])->name('orders.verifyDp');
    Route::post('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Kelola Katalog, Kategori & Stok (+ Upload Gambar ke storage/app/public)
    Route::get('/katalog-stok', [AdminCatalogController::class, 'index'])->name('catalog.index');
    Route::post('/katalog-stok/produk', [AdminCatalogController::class, 'storeProduct'])->name('catalog.products.store');
    Route::put('/katalog-stok/produk/{product}', [AdminCatalogController::class, 'updateProduct'])->name('catalog.products.update');
    Route::patch('/katalog-stok/produk/{product}/stok', [AdminCatalogController::class, 'adjustStock'])->name('catalog.products.adjustStock');
    Route::delete('/katalog-stok/produk/{product}', [AdminCatalogController::class, 'destroyProduct'])->name('catalog.products.destroy');

    Route::post('/katalog-stok/kategori', [AdminCatalogController::class, 'storeCategory'])->name('catalog.categories.store');
    Route::put('/katalog-stok/kategori/{category}', [AdminCatalogController::class, 'updateCategory'])->name('catalog.categories.update');
    Route::delete('/katalog-stok/kategori/{category}', [AdminCatalogController::class, 'destroyCategory'])->name('catalog.categories.destroy');

    // Kelola Jenis Kayu & Harga
    Route::get('/kayu-harga', [AdminWoodTypeController::class, 'index'])->name('woods.index');
    Route::post('/kayu-harga', [AdminWoodTypeController::class, 'store'])->name('woods.store');
    Route::put('/kayu-harga/{woodType}', [AdminWoodTypeController::class, 'update'])->name('woods.update');
    Route::patch('/kayu-harga/{woodType}/toggle', [AdminWoodTypeController::class, 'toggle'])->name('woods.toggle');
    Route::delete('/kayu-harga/{woodType}', [AdminWoodTypeController::class, 'destroy'])->name('woods.destroy');

    // Laporan Keuangan
    Route::get('/laporan-keuangan', [AdminFinancialReportController::class, 'index'])->name('finance.index');
    Route::post('/laporan-keuangan', [AdminFinancialReportController::class, 'store'])->name('finance.store');
    Route::delete('/laporan-keuangan/{transaction}', [AdminFinancialReportController::class, 'destroy'])->name('finance.destroy');
    Route::get('/laporan-keuangan/export', [AdminFinancialReportController::class, 'export'])->name('finance.export');

    // Ukuran Standar, Pelanggan & Pengaturan
    Route::get('/ukuran-standar', [AdminStandardSizeController::class, 'index'])->name('sizes.index');
    Route::post('/ukuran-standar', [AdminStandardSizeController::class, 'store'])->name('sizes.store');
    Route::put('/ukuran-standar/{standardSize}', [AdminStandardSizeController::class, 'update'])->name('sizes.update');
    Route::delete('/ukuran-standar/{standardSize}', [AdminStandardSizeController::class, 'destroy'])->name('sizes.destroy');

    Route::get('/pelanggan', [AdminCustomerController::class, 'index'])->name('customers.index');

    Route::get('/pengaturan', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');
});
