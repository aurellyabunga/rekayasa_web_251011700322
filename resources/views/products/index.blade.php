<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Produk
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                {{-- Pesan sukses --}}
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Judul dan tombol tambah --}}
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">
                        Data Produk
                    </h3>

                    @auth
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('products.create') }}"
                               style="background-color: #2563eb; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 600;">
                                + Tambah Produk
                            </a>
                        @endif
                    @endauth
                </div>

                {{-- Tabel produk --}}
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-3 text-center">No</th>
                                <th class="border px-4 py-3 text-left">Nama Produk</th>

                                {{-- Tambahan kolom gambar --}}
                                <th class="border px-4 py-3 text-center">Gambar Produk</th>

                                <th class="border px-4 py-3 text-center">Harga (Rp)</th>
                                <th class="border px-4 py-3 text-center">Stok</th>
                                <th class="border px-4 py-3 text-left">Deskripsi</th>

                                {{-- Tambahan kolom Detail --}}
                                <th class="border px-4 py-3 text-center">Detail</th>

                                @auth
                                    @if (auth()->user()->role === 'admin')
                                        <th class="border px-4 py-3 text-center">Aksi</th>
                                    @endif
                                @endauth
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($products as $product)
                                <tr class="hover:bg-gray-50">

                                    <td class="border px-4 py-3 text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="border px-4 py-3">
                                        {{ $product->name }}
                                    </td>

                                    {{-- Tambahan menampilkan gambar produk --}}
                                    <td class="border px-4 py-3 text-center">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 style="width: 80px;
                                                        height: 80px;
                                                        object-fit: cover;
                                                        border-radius: 6px;
                                                        margin: auto;
                                                        border: 1px solid #ddd;">
                                        @else
                                            <span class="text-gray-500 text-sm">
                                                Belum ada gambar
                                            </span>
                                        @endif
                                    </td>

                                    <td class="border px-4 py-3 text-center">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td class="border px-4 py-3 text-center">
                                        {{ $product->stock }}
                                    </td>

                                    <td class="border px-4 py-3">
                                        {{ $product->description ?: '-' }}
                                    </td>

                                    {{-- Tambahan tombol Detail Product --}}
                                    <td class="border px-4 py-3 text-center">
                                        <a href="{{ route('products.show', $product->id) }}"
                                           style="display: inline-block;
                                                  background-color: #0284c7;
                                                  color: #ffffff;
                                                  padding: 7px 14px;
                                                  border-radius: 5px;
                                                  font-size: 13px;
                                                  font-weight: bold;
                                                  text-decoration: none;">
                                            Detail
                                        </a>
                                    </td>

                                    {{-- Tombol aksi khusus admin --}}
                                    @auth
                                        @if (auth()->user()->role === 'admin')
                                            <td class="border px-4 py-3 text-center">
                                                <div class="flex justify-center items-center gap-2">

                                                    {{-- Tombol Edit --}}
                                                    <a href="{{ route('products.edit', $product->id) }}"
                                                       style="display: inline-block; background-color: #facc15; color: #000000; padding: 7px 14px; border-radius: 5px; font-size: 13px; font-weight: bold; text-decoration: none;">
                                                        Edit
                                                    </a>

                                                    {{-- Tombol Hapus --}}
                                                    <form action="{{ route('products.destroy', $product->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                style="background-color: #dc2626; color: white; padding: 7px 14px; border-radius: 5px; font-size: 13px; font-weight: bold; border: none; cursor: pointer;">
                                                            Hapus
                                                        </button>
                                                    </form>

                                                </div>
                                            </td>
                                        @endif
                                    @endauth

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->check() && auth()->user()->role === 'admin' ? 8 : 7 }}"
                                        class="border px-4 py-6 text-center text-gray-500">
                                        Belum ada data produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
