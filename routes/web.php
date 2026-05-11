<?php

use App\Http\Controllers\HelloController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::get('/hello', [HelloController::class, 'index'])->name('hello');
