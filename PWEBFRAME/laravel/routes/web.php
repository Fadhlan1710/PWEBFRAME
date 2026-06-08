<?php

use App\Http\Controllers\IotController;
use Illuminate\Support\Facades\Route;

// 1. Alamat untuk kamu buka di browser (Dashboard Utama)
Route::get('/', [IotController::class, 'index'])->name('dashboard');

// 2. Alamat API untuk ditembak oleh ESP32 via POST (Tanpa blokir CSRF)
Route::post('/api/kirim-data', [IotController::class, 'simpanData'])
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);