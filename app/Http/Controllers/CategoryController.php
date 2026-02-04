<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories (untuk authenticated users)
     */
    public function index()
    {
        $categories = Category::withCount('products')->latest()->paginate(12);
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created category
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'description']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * ✅ Display category products - UNTUK AUTHENTICATED USERS (admin/staff/operator)
     * Route: /categories/{id}
     * View: resources/views/categories/show.blade.php
     */
    public function show(string $id)
    {
        $category = Category::findOrFail($id);
        $products = Product::where('category_id', $id)
            ->where('stock', '>', 0)
            ->latest()
            ->paginate(12);
        
        // Return view untuk authenticated users
        return view('categories.show', compact('category', 'products'));
    }

    /**
     * ✅ NEW: Display category products - UNTUK PUBLIC/GUEST
     * Route: /public/categories/{id}
     * View: resources/views/categories/show-public.blade.php (jika ada) atau show.blade.php
     */
    public function showPublic(string $id)
    {
        $category = Category::findOrFail($id);
        $products = Product::where('category_id', $id)
            ->where('stock', '>', 0)
            ->latest()
            ->paginate(12);
        
        // Return view untuk public/guest
        // Jika tidak ada show-public.blade.php, bisa pakai show.blade.php
        return view('categories.show-public', compact('category', 'products'));
    }

    /**
     * Show the form for editing the specified category
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified category
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $validated['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diupdate!');
    }

    /**
     * Remove the specified category
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        
        $category->delete();
        
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}