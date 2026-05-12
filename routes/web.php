<?php

use App\Http\Controllers\{HelloController, ProductsController};
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::get('/hello', [HelloController::class, 'index'])->name('hello');
Route::get('/products', [ProductsController::class, 'index'])->name('products');
