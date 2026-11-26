<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Protected POS Routes
Route::middleware('auth')->group(function () {

    // Customer Resource Routes
    Route::resource('customers', CustomerController::class);

    // User Resource Routes
    Route::resource('users', UserController::class);

});

require __DIR__.'/auth.php';