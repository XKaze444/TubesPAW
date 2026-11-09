<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\PenggunaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {

    // Semua user yang sudah login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/article', 'article')->name('article');
    Route::view('/about', 'about')->name('about');
    Route::view('/wash-now', 'wash-now')->name('wash-now');
    Route::view('/profile', 'profile.index')->name('profile');

    // Hanya admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('roles', RoleController::class);

        Route::resource('pengguna', PenggunaController::class)
            ->parameters(['pengguna' => 'user']);

        Route::view('/show', 'show')->name('show');
    });

    // Admin dan pekerja
    Route::middleware('role:admin|pekerja')->group(function () {
        Route::get('/todo', [TodoController::class, 'index'])->name('todo');
        Route::post('/todo/{wash}/take', [TodoController::class, 'take'])->name('todo.take');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});