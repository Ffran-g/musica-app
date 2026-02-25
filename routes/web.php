<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlbumController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/albums', [AlbumController::class, 'search'])->name('albums.search');

// Rutas públicas de álbumes
Route::resource('albums', AlbumController::class)->only(['index', 'show']);

// Rutas protegidas: solo usuarios autenticados
Route::middleware('auth')->group(function () {
    Route::resource('albums', AlbumController::class)->except(['index', 'show']);
    Route::resource('albums', AlbumController::class)->only(['create', 'edit']);
});

require __DIR__.'/auth.php';
