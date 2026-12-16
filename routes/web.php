<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

//books index is optional and not needed but it makes refering in blade component possible without writing route name e.g. route('books.index') 
Route::get('/', [BookController::class, 'index']);
Route::post('/books', [BookController::class, 'store']);

