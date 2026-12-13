<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesanController;

// Halaman Beranda
Route::get('/', function (MenuController $controller) {
    return view('home', [
        'daftarMenu' => $controller->dataMenu()
    ]);
})->name('home');

// Katalog Buku
Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu.index');

// Detail Buku
Route::get('/menu/{id}', [MenuController::class, 'show'])
    ->name('menu.show');

// Halaman Pemesanan
Route::get('/pesan', [PesanController::class, 'create'])
    ->name('pesan.create');

Route::post('/pesan', [PesanController::class, 'store'])
    ->name('pesan.store');

// Halaman Kontak
Route::view('/kontak', 'kontak')
    ->name('kontak');

// Halaman Tentang
Route::view('/tentang', 'tentang')
    ->name('tentang');