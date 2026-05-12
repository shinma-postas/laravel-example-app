<?php

use App\Http\Controllers\{HelloController, ProductsController, HealthCheckController};
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::inertia('/', 'Welcome')->name('home');
Route::get('/hello', [HelloController::class, 'index'])->name('hello');
Route::get('/products', [ProductsController::class, 'index'])->name('products');
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/users', fn () => route('admin.users'))->name('users');
    Route::get('/posts', fn () => 'Admin Posts Page')->name('posts');
});
Route::get('/health', HealthCheckController::class)->name('health');
Route::prefix('articles')->name('articles.')->group(function (): void {
    Route::get('/', fn (Request $request) => response()->json([
        'handle' => $request->query('handle', 'guest'),
        'page' => $request->query('page', 1),
        'q' => $request->query('q', ''),
    ]));
    Route::get("/{id}", fn ($id) => response()->json(['articleId' => $id,]))->name('show');
    Route::get("/{category}/{id}", fn ($category, $id) => response()->json([
        'category' => $category,
        'id' => $id,
    ]))->name('category.show');
});
