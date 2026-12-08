<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg font-semibold mb-6">
                    Informasi Detail Produk
                </h3>

                {{-- Menampilkan Gambar Produk --}}
                <div class="mb-6">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             style="width: 200px;
                                    height: 200px;
                                    object-fit: cover;
                                    border-radius: 8px;
                                    border: 1px solid #ddd;">
                    @else
                        <p class="text-gray-500">
                            Belum ada gambar produk.
                        </p>
                    @endif
                </div>

                {{-- Nama Produk --}}
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">
                        Nama Produk
                    </label>

                    <p class="text-gray-900">
                        {{ $product->name }}
                    </p>
                </div>

                {{-- Harga Produk --}}
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">
                        Harga (Rp)
                    </label>

                    <p class="text-gray-900">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Stok Produk --}}
                <div class="mb-4">
                    <label class="block font-medium text-gray-700">
                        Stok Produk
                    </label>

                    <p class="text-gray-900">
                        {{ $product->stock }}
                    </p>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="mb-6">
                    <label class="block font-medium text-gray-700">
                        Deskripsi Produk
                    </label>

                    <p class="text-gray-900">
                        {{ $product->description ?: '-' }}
                    </p>
                </div>

                {{-- Tombol Kembali --}}
                <a href="{{ route('products.index') }}"
                   style="background-color: #2563eb;
                          color: white;
                          padding: 8px 16px;
                          border-radius: 6px;
                          text-decoration: none;
                          font-weight: 600;
                          display: inline-block;">
                    Kembali
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
