<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookApiController extends Controller
{

    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Book::with('category')->get()
        ]);
    }
}
