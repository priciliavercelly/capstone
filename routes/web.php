<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GrafikPembayaranController;
use App\Http\Controllers\StatistikDeliveryController;
use App\Http\Controllers\StatistikPembayaranController;
use App\Http\Controllers\StatistikProdukController;
use App\Http\Controllers\TransactionImportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// ====================
// DASHBOARD
// ====================
Route::get('/dashboard', DashboardController::class)->name('dashboard');


// ====================
// GRAFIK PEMASUKAN
// ====================
Route::get('/grafik-pembayaran', GrafikPembayaranController::class)->name('grafik.pembayaran');


// ====================
// STATISTIK
// ====================
Route::prefix('statistik')->name('statistik.')->group(function () {

    // Layanan Pembayaran - TAMBAHKAN KEDUA NAMA ROUTE
    Route::get('/layanan-pembayaran', StatistikPembayaranController::class)->name('layanan.pembayaran'); // NAMA PERTAMA

    // Alias untuk metode.pembayaran
    Route::get('/metode-pembayaran', StatistikPembayaranController::class)->name('metode.pembayaran'); // NAMA KEDUA (ALIAS)

    // Produk
    Route::get('/produk-terpopuler', StatistikProdukController::class)->name('produk.terpopuler');

    // Delivery
    Route::get('/delivery-terpopuler', StatistikDeliveryController::class)->name('delivery.terpopuler');

});

// ====================
// PENGATURAN
// ====================
Route::get('/pengaturan', function () {
    return view('pages.pengaturan');
})->name('pengaturan');

Route::post('/pengaturan/import-transaksi', TransactionImportController::class)->name('pengaturan.import.transaksi');

// ====================
// LOGOUT
// ====================
Route::get('/logout', function () {
    // Untuk sementara redirect ke dashboard
    return redirect()->route('dashboard');
})->name('logout');

// ====================
// ROOT REDIRECT
// ====================
Route::get('/', function () {
    return redirect()->route('dashboard');
});