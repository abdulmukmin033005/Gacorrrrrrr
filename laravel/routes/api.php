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

    Route::post('/programs', [ProgramController::class, 'store'])->name('api.programs.store');
    Route::put('/programs/{program}', [ProgramController::class, 'update'])->name('api.programs.update');
    Route::patch('/programs/{program}', [ProgramController::class, 'update']);
    Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])->name('api.programs.destroy');
});

// Baca daftar & detail katalog (publik)
Route::name('api.')->group(function () {
    Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
    Route::get('/programs/{program}', [ProgramController::class, 'show'])->name('programs.show');
});
