<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductClientController;

// Halaman utama
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
})->name('home');

// Semua orang dapat melihat daftar Products
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

// CRUD Products khusus Admin yang sudah login
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/products/create', [ProductController::class, 'create'])
        ->name('products.create');

    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');

    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
        ->name('products.edit');

    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->name('products.update');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->name('products.destroy');
});

// TAMBAHAN MODUL PERTEMUAN 9
// Semua orang dapat melihat Detail Produk
Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

// CRUD Mahasiswa
Route::resource('mahasiswa', MahasiswaController::class);

// Dashboard hanya untuk pengguna yang sudah login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile hanya untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// TAMBAHAN MODUL PERTEMUAN 11
// Route untuk Web Client yang mengonsumsi RESTful API
Route::prefix('client/products')->name('client.products.')->group(function () {

    Route::get('/', [ProductClientController::class, 'index'])
        ->name('index');

    Route::get('/create', [ProductClientController::class, 'create'])
        ->name('create');

    Route::post('/', [ProductClientController::class, 'store'])
        ->name('store');

    Route::get('/{id}/edit', [ProductClientController::class, 'edit'])
        ->name('edit');

    Route::put('/{id}', [ProductClientController::class, 'update'])
        ->name('update');

    Route::delete('/{id}', [ProductClientController::class, 'destroy'])
        ->name('destroy');
});

// Route autentikasi Laravel Breeze
require __DIR__.'/auth.php';


Route::get('/test-error', function () {
    throw new Exception('Contoh kesalahan untuk pengujian debugging');
});

Route::get('/test-dd', function () {

    $produk = [
        'nama' => 'Laptop',
        'harga' => 5000000,
        'stok' => 10
    ];

    dd($produk);
    
});

Route::get('/test-dump', function () {

    $produk = [
        'nama' => 'Kopi',
        'harga' => 15000,
        'stok' => 20
    ];

    dump($produk);

    return 'Proses tetap berjalan setelah dump()';

});

Route::get('/test-exception', function () {

    try {

        // Simulasi kesalahan
        throw new \Exception('Contoh kesalahan untuk pengujian');

    } catch (\Exception $e) {

        // Mencatat kesalahan ke log
        \Illuminate\Support\Facades\Log::error(
            $e->getMessage()
        );

        // Menampilkan pesan kepada pengguna
        return response()->json([
            'success' => false,
            'message' => 'Kesalahan berhasil ditangani',
        ]);
    }

});