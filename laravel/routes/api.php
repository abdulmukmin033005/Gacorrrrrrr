<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\ProgramController;
use Illuminate\Support\Facades\Route;

// Autentikasi JWT (publik)
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

// Endpoint barang barter yang dilindungi JWT
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::apiResource('items', ItemController::class)->names('api.items');
});

// CRUD Program (tidak memakai autentikasi)
Route::name('api.')->group(function () {
    Route::apiResource('programs', ProgramController::class);
});
