<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// --- Login Routes ---
// لاگ ان پیج دکھانے کے لیے
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
// لاگ ان لاجک کے لیے
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// --- Logout Route ---
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// لاگ ان کا راستہ
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// رجسٹریشن کا راستہ
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');

Route::get('/game/aviator', [GameController::class, 'aviator'])->name('game.aviator');
