<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category; // 1. Tambahkan import Model Category
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Gate;
use Illuminate\Database\QueryException; 
use Illuminate\Support\Facades\Log;     

class ProductController extends Controller
{
    public function index()
    {
        // 2. Gunakan with(['category', 'user']) agar data relasi muncul di tabel
        $products = Product::with(['category', 'user'])->get();
        return view('product.index', compact('products'));
    }

    public function create()
    {
        // 3. Proteksi: Hanya Admin yang bisa masuk ke halaman Tambah
        Gate::authorize('manage-category');

        $categories = Category::all(); // Ambil data untuk dropdown
        return view('product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // 4. Proteksi: Hanya Admin yang bisa simpan data
        Gate::authorize('manage-category');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0', // Sesuaikan dengan migration (quantity)
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:category,id', // Validasi relasi
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'quantity.required' => 'Jumlah produk wajib diisi.',
            'price.required' => 'Harga produk wajib diisi.',
            'category_id.required' => 'Silahkan pilih kategori produk.',
        ]);

        $validated['user_id'] = Auth::id(); 

        try {
            Product::create($validated);

            return redirect()
                ->route('product.index')
                ->with('success', 'Product created successfully.');

        } catch (QueryException $e) {
            Log::error('Product store database error', ['message' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Database error.');
        } catch (\Throwable $e) {
            Log::error('Product store unexpected error', ['message' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Unexpected error.');
        }
    }

    public function show(Product $product)
    {
        // 5. Bisa dilihat oleh semua (Admin & User)
        return view('product.view', compact('product'));
    }

    public function edit(Product $product)
    {
        // 6. Proteksi: Hanya Admin yang bisa mengedit
        Gate::authorize('manage-category');

        $categories = Category::all();
        return view('product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        // 7. Proteksi: Hanya Admin yang bisa update
        Gate::authorize('manage-category');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:category,id',
        ]);

        $product->update($validated);

        return redirect()->route('product.index')->with('success', 'Product updated successfully.');
    }

    public function delete(Product $product)
    {
        // 8. Proteksi: Hanya Admin yang bisa hapus
        Gate::authorize('manage-category');

        $product->delete();
        
        return redirect()->route('product.index')->with('success', 'Product berhasil dihapus');
    }
}