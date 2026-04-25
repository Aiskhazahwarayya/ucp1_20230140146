<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    public function index()
    {
        // Pastikan kolom 'category_id' sudah ada di tabel 'products' database Anda
        $categories = Category::withCount('products')->get();
        return view('category.index', compact('categories'));
    }

    public function create()
    {
        return view('category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:category,name',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah ada.',
        ]);

        try {
            Category::create($request->all());
            return redirect()->route('category.index')->with('success', 'Kategori berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Category store error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal menambah kategori.');
        }
    }

    public function edit(Category $category)
    {
        return view('category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:category,name,' . $category->id,
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);

        try {
            $category->update($request->all());
            return redirect()->route('category.index')->with('success', 'Kategori berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Category update error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui kategori.');
        }
    }

    public function destroy(Category $category)
    {
        try {
            if ($category->products()->count() > 0) {
                return redirect()->back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki produk.');
            }

            $category->delete();
            return redirect()->route('category.index')->with('success', 'Kategori berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Category delete error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus kategori.');
        }
    }
}