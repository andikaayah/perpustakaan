<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PinjamController;

Route::resource('anggota', AnggotaController::class);
Route::resource('buku', BukuController::class);
Route::resource('pinjam', PinjamController::class);