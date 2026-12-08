<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductClientController extends Controller
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            env('API_BASE_URL', 'http://127.0.0.1:8000/api'),
            '/'
        );
    }

    // LANGKAH 3: Mengambil Data Produk dari API (GET)
    // TAMBAHAN: Fitur Search dan Bearer Token
    public function index(Request $request)
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->withToken(config('services.api.token'))
                ->get("{$this->baseUrl}/products", [
                    'search' => $request->search
                ]);

            if ($response->successful()) {
                $products = $response->json()['data'] ?? [];

                return view('products_client.index', compact('products'));
            }

            return view('products_client.index', ['products' => []])
                ->with('error', 'Gagal memuat API: ' . $response->status());

        } catch (\Exception $e) {
            return view('products_client.index', ['products' => []])
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // METHOD CREATE
    public function create()
    {
        return view('products_client.create');
    }

    // LANGKAH 4: Menambahkan Produk Baru via API (POST)
    public function store(Request $request)
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->withToken(config('services.api.token'))
                ->post("{$this->baseUrl}/products", [
                    'name'        => $request->name,
                    'description' => $request->description,
                    'price'       => $request->price,
                    'stock'       => $request->stock,
                ]);

            // Menampilkan pesan validasi dari API
            if ($response->status() === 422) {
                return back()
                    ->withErrors($response->json('errors') ?? [])
                    ->withInput();
            }

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', $response->json()['message'] ?? 'Produk berhasil ditambahkan!');
            }

            return back()->withInput()
                ->with('error', 'Gagal simpan ke API. Status: ' . $response->status());

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // LANGKAH 5: Mengubah Data Produk via API (GET & PUT)

    // Mengambil detail produk untuk form Edit
    public function edit(string $id)
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->withToken(config('services.api.token'))
                ->get("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                $product = $response->json()['data'];

                return view('products_client.edit', compact('product'));
            }

            return redirect()->route('client.products.index')
                ->with('error', 'Produk tidak ditemukan di API.');

        } catch (\Exception $e) {
            return redirect()->route('client.products.index')
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // Mengirim data yang diubah ke API (PUT)
    public function update(Request $request, string $id)
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->withToken(config('services.api.token'))
                ->put("{$this->baseUrl}/products/{$id}", [
                    'name'        => $request->name,
                    'description' => $request->description,
                    'price'       => $request->price,
                    'stock'       => $request->stock,
                ]);

            // Menampilkan pesan validasi dari API
            if ($response->status() === 422) {
                return back()
                    ->withErrors($response->json('errors') ?? [])
                    ->withInput();
            }

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil diupdate!');
            }

            return back()->withInput()
                ->with('error', 'Gagal mengubah data produk di API. Status: ' . $response->status());

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // LANGKAH 6: Menghapus Data via API (DELETE)
    public function destroy(string $id)
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->withToken(config('services.api.token'))
                ->delete("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil dihapus dari API.');
            }

            return back()
                ->with('error', 'Gagal menghapus data di API. Status: ' . $response->status());

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }
}
