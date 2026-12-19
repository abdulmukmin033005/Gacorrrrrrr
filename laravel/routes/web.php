<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarterOfferController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\UserController;
use App\Models\Item;
use App\Models\Program;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    $items = Item::query()
        ->with('user:id,name')
        ->latest()
        ->limit(4)
        ->get();

    $programs = Program::query()
        ->latest()
        ->limit(8)
        ->get();

    $programCount = Program::query()->count();
    $openProgramCount = Program::query()->where('status', 'open')->count();
    $tradedProgramCount = Program::query()->where('status', 'traded')->count();
    $itemCount = Item::query()->count();
    $openItemCount = Item::query()->where('status', 'open')->count();
    $tradedItemCount = Item::query()->where('status', 'traded')->count();

    return view('welcome', [
        'items' => $items,
        'programs' => $programs,
        'itemCount' => $itemCount + $programCount,
        'openItemCount' => $openItemCount + $openProgramCount,
        'tradedItemCount' => $tradedItemCount + $tradedProgramCount,
    ]);
})->name('home');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Fallback penyajian file dari storage/app/public jika symlink public/storage belum dibuat
Route::get('/storage/{path}', function (string $path) {
    $normalized = ltrim(str_replace('\\', '/', $path), '/');

    if ($normalized === '' || str_contains($normalized, '..')) {
        abort(404);
    }

    if (Storage::disk('public')->exists($normalized)) {
        return response()->file(Storage::disk('public')->path($normalized));
    }

    abort(404);
})->where('path', '.*')->name('storage.public.fallback');

// Katalog Barang Barter (publik baca, pemilik/admin untuk ubah & hapus)
Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');

Route::middleware('auth')->group(function () {
    Route::get('/programs/create', [ProgramController::class, 'create'])->name('programs.create');
    Route::post('/programs', [ProgramController::class, 'store'])->name('programs.store');
    Route::get('/programs/{program}/edit', [ProgramController::class, 'edit'])->name('programs.edit');
    Route::put('/programs/{program}', [ProgramController::class, 'update'])->name('programs.update');
    Route::patch('/programs/{program}', [ProgramController::class, 'update']);
    Route::patch('/programs/{program}/status', [ProgramController::class, 'toggleStatus'])->name('programs.status');
    Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])->name('programs.destroy');

    Route::post('/programs/{program}/offers', [BarterOfferController::class, 'store'])->name('programs.offers.store');
    Route::patch('/barter-offers/{barterOffer}/accept', [BarterOfferController::class, 'accept'])->name('barter-offers.accept');
    Route::patch('/barter-offers/{barterOffer}/reject', [BarterOfferController::class, 'reject'])->name('barter-offers.reject');

    Route::patch('/items/{item}/status', [ItemController::class, 'toggleStatus'])->name('items.status');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

    Route::get('/aktivitas', [ActivityController::class, 'index'])->name('activity.index');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/programs/{program}', [ProgramController::class, 'show'])->name('programs.show');

// Autentikasi Web
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Pendaftaran Anggota (Publik)
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');

// Kelola Anggota (Khusus Admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});
