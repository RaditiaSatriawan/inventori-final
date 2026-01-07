<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\ActivityLogController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

// auth scaffold dari Breeze
require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    // barang (items)
    Route::resource('items', ItemController::class);
    Route::resource('users', UserController::class)->middleware('can:manage-users');
    // profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// user management oleh admin
Route::middleware(['auth','is_admin'])->group(function(){
    Route::resource('users', UserController::class)->except(['show']);
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


Route::get('/items/export/pdf', [ItemController::class, 'exportPdf'])->name('items.export.pdf');

Route::post('/transactions', [StockTransactionController::class, 'store'])
    ->middleware('auth')
    ->name('transactions.store');

Route::get('/activity-logs', [ActivityLogController::class, 'index'])
    ->middleware(['auth','is_admin'])
    ->name('activity-logs.index');
