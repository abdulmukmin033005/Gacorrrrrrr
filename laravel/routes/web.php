<?php

use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\UserController;
use App\Models\Item;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $items = Item::query()
        ->with('user:id,name')
        ->latest()
        ->limit(4)
        ->get();

    return view('welcome', [
        'items' => $items,
        'itemCount' => Item::query()->count(),
        'openItemCount' => Item::query()->where('status', 'open')->count(),
        'tradedItemCount' => Item::query()->where('status', 'traded')->count(),
    ]);
})->name('home');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::resource('programs', ProgramController::class);

// Route CRUD User
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
