<?php

use App\Http\Controllers\Api\BookController;
use App\Models\Book;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/books', fn () => Book::with('categories')->get());

