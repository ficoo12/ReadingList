<?php

use Illuminate\Support\Facades\Route;

//books index is optional and not needed but it makes refering in blade component possible without writing route name e.g. route('books.index') 
Route::view('/', 'books')->name('books.index');

