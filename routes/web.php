<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArtikelController;

// Halaman Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman daftar menu
Route::get('/menu', [HomeController::class, 'menu'])->name('menu.index');

// Halaman detail menu
Route::get('/menu/{id}', [HomeController::class, 'show'])->name('menu.show');

// Halaman Artikel
Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{id}', [ArtikelController::class, 'show'])->name('artikel.show');

