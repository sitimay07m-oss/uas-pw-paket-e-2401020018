<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\PutusanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/permintaan');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'proses'])->name('login.proses');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');
    Route::get('/permintaan/create', [PermintaanController::class, 'create'])->name('permintaan.create');
    Route::post('/permintaan', [PermintaanController::class, 'store'])->name('permintaan.store');
    Route::get('/permintaan/{permintaan}', [PermintaanController::class, 'show'])->name('permintaan.show');
    Route::post('/permintaan/{permintaan}/batal', [PermintaanController::class, 'batal'])->name('permintaan.batal');

    // Aksi putusan khusus admin (Gate putus-permintaan -> 403 untuk pemohon).
    Route::post('/permintaan/{permintaan}/putusan', [PutusanController::class, 'store'])
        ->middleware('can:putus-permintaan')
        ->name('permintaan.putusan');
});
