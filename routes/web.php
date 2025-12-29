<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('foods', \App\Http\Controllers\FoodController::class);
    Route::resource('restaurants', \App\Http\Controllers\RestaurantController::class);
    Route::resource('orders', \App\Http\Controllers\OrderController::class);
    Route::resource('tables', \App\Http\Controllers\TableController::class);
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
});
