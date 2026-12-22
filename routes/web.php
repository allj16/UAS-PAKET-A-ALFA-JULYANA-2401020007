<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermintaanController;

Route::get('/', fn () => redirect('/login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/permintaan', [PermintaanController::class, 'index']);
    Route::post('/permintaan', [PermintaanController::class, 'store']);
    Route::get('/permintaan/{permintaan}', [PermintaanController::class, 'show']);
    Route::delete('/permintaan/{permintaan}/batal', [PermintaanController::class, 'batal']);
    Route::post('/permintaan/{permintaan}/putusan', [PermintaanController::class, 'putusan']);
});