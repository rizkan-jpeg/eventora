<?php

use App\Http\Controllers\Admin\CheckInController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\EventBrowseController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventBrowseController::class, 'home'])->name('home');
Route::get('/acara', [EventBrowseController::class, 'index'])->name('events.index');
Route::get('/acara/{event}', [EventBrowseController::class, 'show'])->name('events.show');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [OrderController::class, 'dashboard'])->name('dashboard');
    Route::post('/acara/{event}/pesan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order:code}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order:code}/bayar', [OrderController::class, 'pay'])->name('orders.pay');
    Route::post('/pesanan/{order:code}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('events', EventController::class)->except('show');
    Route::get('orders', [OrderAdminController::class, 'index'])->name('orders.index');
    Route::get('check-in', [CheckInController::class, 'index'])->name('checkin');
    Route::post('check-in', [CheckInController::class, 'store'])->name('checkin.store');
});
