<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AdminArtikelController;
use App\Http\Controllers\LaporanArtikelController;
use App\Http\Controllers\AdminUserController;
use App\Models\Artikel;
use App\Models\Menu;


// ========================================
// WEBSITE PUBLIK
// ========================================

// Halaman Beranda
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Halaman Menu
Route::get('/menu', [HomeController::class, 'menu'])
    ->name('menu.index');

// Detail Menu
Route::get('/menu/{id}', [HomeController::class, 'show'])
    ->name('menu.show');

// Halaman Artikel
Route::get('/artikel', [ArtikelController::class, 'index'])
    ->name('artikel.index');

// Detail Artikel
Route::get('/artikel/{id}', [ArtikelController::class, 'show'])
    ->name('artikel.show');

// ========================================
// LOGIN ADMIN
// ========================================

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// ========================================
// ADMIN DASHBOARD
// ========================================

Route::get('/admin', function () {

    $totalArtikel = Artikel::count();
    $totalMenu = Menu::count();

    return view('Admin.home', compact(
        'totalArtikel',
        'totalMenu'
    ));

})->middleware('admin')->name('admin.home');

// ========================================
// CRUD ARTIKEL ADMIN
// ========================================

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    // Menampilkan artikel
    Route::get('/artikel', [AdminArtikelController::class, 'index'])
        ->name('artikel.index');

    // Form tambah artikel
    Route::get('/artikel/create', [AdminArtikelController::class, 'create'])
        ->name('artikel.create');

    // Menyimpan artikel
    Route::post('/artikel', [AdminArtikelController::class, 'store'])
        ->name('artikel.store');

    // Form edit artikel
    Route::get('/artikel/{id}/edit', [AdminArtikelController::class, 'edit'])
        ->name('artikel.edit');

    // Memperbarui artikel
    Route::put('/artikel/{id}', [AdminArtikelController::class, 'update'])
        ->name('artikel.update');

    // Menghapus artikel
    Route::delete('/artikel/{id}', [AdminArtikelController::class, 'destroy'])
        ->name('artikel.destroy');

    Route::get('/artikel/laporan/pdf', [LaporanArtikelController::class, 'cetak'])
    ->name('artikel.laporan');

});

// Kelola Pengguna (Khusus Super Admin)
Route::prefix('admin')->name('admin.')
    ->middleware(['admin', 'super_admin'])
    ->group(function () {

        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}/approve', [AdminUserController::class, 'approve'])
            ->name('users.approve');

        Route::patch('/users/{user}/revoke', [AdminUserController::class, 'revoke'])
            ->name('users.revoke');

    });