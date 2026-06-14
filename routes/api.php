<?php

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\BookApiController;

Route::get('/books', function () {
    return response()->json(
        Book::with('category')->get()
    );
});

Route::get('/books', [BookApiController::class, 'index']);