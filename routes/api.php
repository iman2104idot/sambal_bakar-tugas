<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\LoginController;

// LOGIN
Route::post('/login', [LoginController::class, 'loginApi']);

// REGISTER
Route::post('/register', [LoginController::class, 'register']);

// ROUTE USERS
Route::middleware('auth:sanctum')->group(function () {

    // GET semua user
    Route::get('/users', [UserController::class, 'getData']);

    // POST tambah user
    Route::post('/users', [UserController::class, 'store']);

    // GET detail user
    Route::get('/users/{id}', [UserController::class, 'show']);

    // PUT update user
    Route::put('/users/{id}', [UserController::class, 'update']);

    // DELETE user
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    // LOGOUT
    Route::post('/logout', [App\Http\Controllers\LoginController::class, 'logoutApi']);

});
