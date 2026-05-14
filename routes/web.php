<?php

use App\Http\Controllers\{
    HelloController,
    ProductsController,
    HealthCheckController,
    ArticleController,
    WeatherController,
};
use Illuminate\Support\Facades\Route;

Route::get('/', HelloController::class)->name('home');
Route::get('/products', ProductsController::class)->name('products');
Route::get('/health', HealthCheckController::class)->name('health');
Route::get('/weather', WeatherController::class)->name('weather');

Route::prefix('/admin')->name('admin.')->group(function (): void {
    Route::get('/users', fn () => route('admin.users'))->name('users');

    Route::get('/posts', fn () => 'Admin Posts Page')->name('posts');
});

Route::prefix('/articles')->name('articles.')->group(function (): void {
    Route::get('/', [ArticleController::class, 'index'])->name('index');

    Route::get("/{id}", [ArticleController::class, 'show'])
        ->whereNumber('id')
        ->name('show');

        Route::get("/{category}/{id}", [ArticleController::class, 'showByCategory'])
        ->whereNumber('id')
        ->whereAlpha('category')
        ->name('category.show');

    Route::get('/create', [ArticleController::class, 'create'])->name('create');

    Route::post('/store', [ArticleController::class, 'store'])->name('store');
});
