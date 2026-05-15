<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WeatherController;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// --------------------
// Authentication (simple, production-friendly)
// --------------------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --------------------
// Weather Dashboard
// --------------------
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [WeatherController::class, 'dashboard'])->name('dashboard');
    Route::match(['get', 'post'], '/search', [WeatherController::class, 'search'])
        ->name('search')
        ->middleware('throttle:20,1');

    Route::get('/favorites', [WeatherController::class, 'favorites'])->name('favorites');
    Route::post('/favorites', [WeatherController::class, 'favoritesAdd'])
        ->name('favorites.add')
        ->middleware('throttle:10,1');
    Route::delete('/favorites/{favorite}', [WeatherController::class, 'favoritesRemove'])->name('favorites.remove');
});
