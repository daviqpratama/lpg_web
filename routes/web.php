<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pangkalan\PangkalanController;
use App\Http\Controllers\Agen\AgenController;
use App\Http\Controllers\Agen\PangkalanController as AgenPangkalanController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');       

    Route::get('/transaksi', [PangkalanController::class, 'index'])->name('transaksi');
    Route::post('/transaksi', [PangkalanController::class, 'store'])->name('transaksi.store');
    Route::post('/transaksi/cek-nik', [PangkalanController::class, 'cekNik'])->name('transaksi.cek-nik');
    Route::get('/transaksi/cari-nama', [PangkalanController::class, 'cariNama'])->name('transaksi.cari-nama');
    Route::get('/datalpg', [PangkalanController::class, 'monitoringStock'])->name('datalpg');
    Route::get('/riwayat', [PangkalanController::class, 'riwayat'])->name('riwayat');


    Route::get('/agen/master-lpg', [AgenController::class, 'index'])->name('agen.mst_data_lpg');
    Route::post('/agen/master-lpg', [AgenController::class, 'store'])->name('agen.lpg.store');
    Route::put('/agen/master-lpg/{id}', [AgenController::class, 'update'])->name('agen.lpg.update');
    Route::delete('/agen/master-lpg/{id}', [AgenController::class, 'destroy'])->name('agen.lpg.destroy');
    Route::post('/agen/master-lpg/suplai', [AgenController::class, 'suplaiBarang'])->name('agen.lpg.suplai');

    Route::get('/agen/pangkalan', [AgenPangkalanController::class, 'index'])->name('agen.pangkalan.index');
    Route::post('/agen/pangkalan', [AgenPangkalanController::class, 'store'])->name('agen.pangkalan.store');
    Route::put('/agen/pangkalan/{id}', [AgenPangkalanController::class, 'update'])->name('agen.pangkalan.update');
    Route::delete('/agen/pangkalan/{id}', [AgenPangkalanController::class, 'destroy'])->name('agen.pangkalan.destroy');

    Route::get('/agen/users', [AgenController::class, 'manageUsers'])->name('agen.users.index');
    Route::post('/agen/users', [AgenController::class, 'storeUser'])->name('agen.users.store');
    Route::patch('/agen/users/{id}', [AgenController::class, 'updateUser'])->name('agen.users.update');
    Route::delete('/agen/users/{id}', [AgenController::class, 'destroyUser'])->name('agen.users.destroy');

    Route::get('/agen/master-nik', [AgenController::class, 'manageNiks'])->name('agen.nik.index');
    Route::post('/agen/master-nik', [AgenController::class, 'storeNik'])->name('agen.nik.store');
    Route::patch('/agen/master-nik/{id}', [AgenController::class, 'updateNik'])->name('agen.nik.update');
    Route::delete('/agen/master-nik/{id}', [AgenController::class, 'destroyNik'])->name('agen.nik.destroy');

    Route::get('/agen/riwayat', [AgenPangkalanController::class, 'riwayat'])->name('agen.riwayat');
    Route::get('/agen/riwayat-pasokan', [AgenPangkalanController::class, 'riwayatPasokan'])->name('agen.riwayat_pasokan');
    Route::get('/pangkalan/dashboard', [PangkalanController::class, 'dashboard']) ->name('pangkalan.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';