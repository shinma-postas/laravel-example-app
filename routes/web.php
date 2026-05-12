<?php

use App\Http\Controllers\{HelloController, ProductsController, HealthCheckController, ArticleController, WeatherController};
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/hello', [HelloController::class, 'index'])->name('hello');
Route::get('/products', [ProductsController::class, 'index'])->name('products');
Route::prefix('/admin')->name('admin.')->group(function (): void {
    Route::get('/users', fn () => route('admin.users'))->name('users');
    Route::get('/posts', fn () => 'Admin Posts Page')->name('posts');
});
Route::get('/health', HealthCheckController::class)->name('health');
Route::get('/article', [ArticleController::class, 'index'])->name('index');
Route::prefix('/articles')->name('articles.')->group(function (): void {
    Route::get("/{id}", [ArticleController::class, 'show'])->name('show');
    Route::get("/{category}/{id}", [ArticleController::class, 'showByCategory'])
        ->whereAlpha('category')->name('category.show');
})->whereNumber('id');
Route::get('/weather', WeatherController::class)->name('weather');
