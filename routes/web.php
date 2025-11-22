<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\MainUserController;

// Ruta raíz - muestra la página de Login
Route::get('/', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

// Ruta de registro
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Ruta de cierre de sesión
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Ruta principal del usuario (requiere autenticación)
Route::middleware('auth')->group(function () {
	Route::get('/main-user', [MainUserController::class, 'show'])->name('main-user');
});

