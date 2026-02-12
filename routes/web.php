<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TvController;

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/

Route::get('/', [AntrianController::class, 'index'])->name('home');

Route::post('/ambil-ajax', [AntrianController::class, 'ambilAjax'])
    ->name('ambil.ajax');

Route::get('/cek-antrian', [AntrianController::class, 'cekForm'])
    ->name('cek.form');

Route::get('/cek-status/{id}', [AntrianController::class, 'cekStatusAjax'])
    ->whereNumber('id');

Route::post('/cek-antrian', [AntrianController::class, 'cekProses'])
    ->name('cek.proses');

Route::get('/batal-antrian/{id}', [AntrianController::class, 'batal'])
    ->whereNumber('id')
    ->name('batal.antrian');


/*
|--------------------------------------------------------------------------
| TV DISPLAY
|--------------------------------------------------------------------------
*/

Route::get('/tv', [TvController::class, 'index'])
    ->name('tv.index');

Route::get('/tv-data', [TvController::class, 'data'])
    ->name('tv.data');


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    Route::get('/panggil', [AdminController::class, 'panggilPage'])
        ->name('admin.panggil');

    Route::get('/loket/{loket}', [AdminController::class, 'loketPage'])
        ->whereNumber('loket')
        ->name('admin.loket');

    Route::get('/loket-data/{loket}', [AdminController::class, 'loketData'])
        ->whereNumber('loket')
        ->name('admin.loket.data');

    Route::get('/panggil/{id}', [AdminController::class, 'panggilAksi'])
        ->whereNumber('id')
        ->name('admin.panggil.aksi');

    Route::get('/rekap', [AdminController::class, 'rekapBulanan'])
        ->name('admin.rekap');

    Route::get('/reset', [AdminController::class, 'resetHariIni'])
        ->name('admin.reset');
});
