<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/buku', [BukuController::class, 'index']);

Route::middleware(['auth'])->group(function () {

    Route::get('/buku/create', [BukuController::class, 'create']);

    Route::post('/buku', [BukuController::class, 'store']);

    Route::get('/buku/{buku}/edit', [BukuController::class, 'edit']);

    Route::put('/buku/{buku}', [BukuController::class, 'update']);

    Route::delete('/buku/{buku}', [BukuController::class, 'destroy']);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';