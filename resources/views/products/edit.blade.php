<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <p class="mb-6">
                    Ubah informasi produk sesuai kebutuhan.
                </p>

                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('products.update', $product->id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name"
                               class="block font-medium text-gray-700">
                            Nama Produk
                        </label>
                        <input type="text" id="name" name="name"
                               value="{{ old('name', $product->name) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm"
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="price"
                               class="block font-medium text-gray-700">
                            Harga (Rp)
                        </label>
                        <input type="number" id="price" name="price"
                               value="{{ old('price', $product->price) }}"
                               min="0"
                               class="w-full border-gray-300 rounded-md shadow-sm"
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="stock"
                               class="block font-medium text-gray-700">
                            Stok
                        </label>
                        <input type="number" id="stock" name="stock"
                               value="{{ old('stock', $product->stock) }}"
                               min="0"
                               class="w-full border-gray-300 rounded-md shadow-sm"
                               required>
                    </div>

                    {{-- Tambahan Upload Gambar Produk --}}
                    <div class="mb-4">
                        <label for="image"
                               class="block font-medium text-gray-700">
                            Gambar Produk
                        </label>

                        <input type="file"
                               id="image"
                               name="image"
                               accept="image/*"
                               class="w-full border-gray-300 rounded-md shadow-sm">

                        @error('image')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                        {{-- Menampilkan Gambar Lama --}}
                        @if ($product->image)
                            <div class="mt-3">
                                <p class="text-sm text-gray-600 mb-2">
                                    Gambar Produk Saat Ini:
                                </p>

                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="Gambar Produk"
                                     style="width: 150px;
                                            height: 150px;
                                            object-fit: cover;
                                            border-radius: 8px;
                                            border: 1px solid #ddd;">
                            </div>
                        @else
                            <p class="text-sm text-gray-500 mt-2">
                                Belum ada gambar produk.
                            </p>
                        @endif
                    </div>

                    <div class="mb-6">
                        <label for="description"
                               class="block font-medium text-gray-700">
                            Deskripsi Produk
                        </label>
                        <textarea id="description" name="description"
                                  rows="4"
                                  class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                        Update Produk
                    </button>

                    <a href="{{ route('products.index') }}"
                       class="ml-2 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">
                        Kembali
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
