<?php

use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;

// ROOT → BARANG
Route::get('/', function () {
    return redirect()->route('barang.index');
});

// CRUD BARANG (TANPA LOGIN)
Route::resource('barang', BarangController::class);
