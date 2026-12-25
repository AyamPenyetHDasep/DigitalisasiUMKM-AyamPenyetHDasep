<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return view('welcome');
});

// Halaman transaksi
Route::get('/transaksi', [TransaksiController::class, 'index']);

// Proses menyimpan transaksi
Route::post('/transaksi', [TransaksiController::class, 'simpan']);
