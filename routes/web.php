<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return "Ini halaman Dashboard Archivio!";
});

// Barang (pakai controller)
Route::get('/barang', [BarangController::class, 'index']);
Route::get('/barang/tambah', [BarangController::class, 'create']);
Route::get('/barang/edit/{id}', [BarangController::class, 'edit']);
Route::get('/barang/hapus/{id}', [BarangController::class, 'delete']);