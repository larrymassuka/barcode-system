<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:categories,name']);
        
        Category::create(['name' => $request->name]);

        return back()->with('success', 'Category added successfully.');
    }

        public function destroy(Category $category)
    {
        // Check if category has products
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Cannot delete this category because it has products. Please reassign or delete those products first.');
        }

        $category->delete();

        return back()->with('success', 'Category deleted successfully.');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|string|max:255|unique:categories,name,' . $category->id]);
        
        $category->update(['name' => $request->name]);

        return back()->with('success', 'Category updated.');
    }
}