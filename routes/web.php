<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Home page is defined in routes/project.php

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:user')->group(function () {
        Route::view('/dashboard', 'dashboard.user')->name('dashboard');
        // project user routes go in routes/project.php
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::view('/', 'dashboard.admin')->name('dashboard');
        Route::resource('users', UserController::class)->except('show');
    });
});

if (file_exists(__DIR__.'/project.php')) {
    require __DIR__.'/project.php';
}
