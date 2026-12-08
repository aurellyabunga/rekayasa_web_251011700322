<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="nim" class="block text-sm font-medium mb-1">
                                NIM
                            </label>

                            <input type="text" id="nim" name="nim"
                                value="{{ old('nim', $mahasiswa->nim) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required>

                            @error('nim')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="nama" class="block text-sm font-medium mb-1">
                                Nama Mahasiswa
                            </label>

                            <input type="text" id="nama" name="nama"
                                value="{{ old('nama', $mahasiswa->nama) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required>

                            @error('nama')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="jurusan" class="block text-sm font-medium mb-1">
                                Jurusan
                            </label>

                            <input type="text" id="jurusan" name="jurusan"
                                value="{{ old('jurusan', $mahasiswa->jurusan) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required>

                            @error('jurusan')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <button type="submit"
                                class="bg-amber-600 hover:bg-amber-700 text-white px-5 py-2 rounded-md font-semibold">
                                Perbarui Mahasiswa
                            </button>

                            <a href="{{ route('mahasiswa.index') }}"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-md">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>