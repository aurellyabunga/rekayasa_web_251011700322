<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    // MENAMPILKAN DATA PRODUK DAN FITUR SEARCH
    public function index(Request $request)
    {
        // LOGGING
        Log::info('Mengambil daftar produk dari API', [
            'search' => $request->search
        ]);

        $products = Product::query();

        // TAMBAHAN: Pencarian berdasarkan nama produk
        if ($request->filled('search')) {
            $products->where('name', 'like', '%' . $request->search . '%');
        }

        return response()->json([
            'success' => true,
            'message' => 'List of products',
            'data' => $products->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product = Product::create($validated);

        // LOGGING
        Log::info('Produk berhasil ditambahkan', [
            'product_id' => $product->id,
            'product_name' => $product->name
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }

    public function show(string $id)
    {
        $product = Product::find($id);

        if (!$product) {

            // LOGGING
            Log::warning('Produk tidak ditemukan', [
                'product_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        // LOGGING
        Log::info('Menampilkan detail produk', [
            'product_id' => $id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product details',
            'data' => $product
        ]);
    }

    public function update(Request $request, string $id)
    {
        $product = Product::find($id);

        if (!$product) {

            // LOGGING
            Log::warning('Gagal mengubah produk karena data tidak ditemukan', [
                'product_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
        ]);

        $product->update($validated);

        // LOGGING
        Log::info('Produk berhasil diperbarui', [
            'product_id' => $product->id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $product
        ]);
    }

    public function destroy(string $id)
    {
        $product = Product::find($id);

        if (!$product) {

            // LOGGING
            Log::warning('Gagal menghapus produk karena data tidak ditemukan', [
                'product_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $product->delete();

        // LOGGING
        Log::info('Produk berhasil dihapus', [
            'product_id' => $id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
        ]);
    }
}
