<?php

use App\Http\Controllers\Api\ProgramController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('programs', ProgramController::class);
});
