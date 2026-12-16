<?php

use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::resource('programs', ProgramController::class);
