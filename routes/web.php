<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;

Route::get('/', function () {
    return redirect('/umum');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// halaman umum
Route::get('/umum', [LayananController::class, 'halamanUmum'])->name('umum');

// halaman admin
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('/layanan', LayananController::class);
    Route::resource('/pelanggan', PelangganController::class);

    Route::get('/pelanggan-cetak-pdf', [PelangganController::class, 'cetakPdf'])
        ->name('pelanggan.pdf');
});
