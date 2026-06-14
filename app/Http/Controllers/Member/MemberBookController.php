<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;    
use App\Models\Book;
use App\Models\Category;

class MemberBookController extends Controller
{

    public function search(Request $request)
    {
        
        $query = Book::with('category');

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $books = $query->get();

        return view('member.books.partials.book_list', compact('books'));
    }

    public function index(Request $request)
    {
        $query = Book::with('category');

        // SEARCH
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('author', 'like', '%' . $request->search . '%');
        }

        // FILTER KATEGORI
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->get();
        $categories = Category::all();

        return view('member.books.index', compact('books', 'categories'));
    }

    public function show($id)
    {
        $book = Book::with('category')->findOrFail($id);

        return view('member.books.show', compact('book'));
    }
}
