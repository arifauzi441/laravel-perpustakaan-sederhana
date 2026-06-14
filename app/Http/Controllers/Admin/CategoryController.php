<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    // CREATE FORM
    public function create()
    {
        return view('admin.categories.create');
    }

    // STORE DATA
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return redirect('/admin/categories');
    }

    // EDIT FORM ✔ TAMBAHAN
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $category->update([
            'name' => $request->name
        ]);

        return redirect('/admin/categories');
    }

    // DELETE
    public function destroy($id)
    {
        Category::destroy($id);

        return redirect('/admin/categories');
    }
}