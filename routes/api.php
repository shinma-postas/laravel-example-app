<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/articles', fn (Request $request) => response()->json([
    'title' => $request->input('title'),
    'author' => $request->input('author'),
    'content' => $request->input('content'),
]));
