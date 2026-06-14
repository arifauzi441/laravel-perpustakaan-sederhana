<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class AdminBookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->get();
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'stock' => 'required',
            'description' => 'required',
            'category_id' => 'required',
            'cover' => 'nullable|image'
        ]);
            
        $coverPath = null;
        
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'stock' => $request->stock,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'cover' => $coverPath
        ]);

        return redirect('/admin/books');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();

        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $data = $request->only(['title','author', 'description', 'stock','category_id']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers','public');
        }

        $book->update($data);

        return redirect('/admin/books');
    }

    public function destroy($id)
    {
        Book::destroy($id);
        return redirect()->back();
    }
}
