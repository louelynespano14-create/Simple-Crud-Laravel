<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Redirect the home page (/) to the books list
Route::get('/', function() {
    return redirect()->route('books.index');
});

// CRUD routes for books
Route::resource('books', BookController::class);

// Isa ka route
