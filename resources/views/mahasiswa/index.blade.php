<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Pesan Flash Sukses --}}
            @if (session('success'))
                <div style="background-color: #d1fae5; border: 1px solid #34d399; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Judul dan Tombol Tambah --}}
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h3 style="font-size: 1.125rem; font-weight: 600; margin: 0;">
                            Data Mahasiswa
                        </h3>

                        @if (auth()->user()?->role === 'admin')
                            <a href="{{ route('mahasiswa.create') }}"
                               style="display: inline-block; background-color: #2563eb; color: #ffffff; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 14px; text-decoration: none;">
                                + Tambah Mahasiswa
                            </a>
                        @endif
                    </div>

                    {{-- Tabel Mahasiswa --}}
                    <div style="overflow-x: auto;">
                        <table class="w-full border-collapse border border-gray-200">
                            <thead style="background-color: #f3f4f6;">
                                <tr>
                                    <th class="p-3 text-left border border-gray-200">No</th>
                                    <th class="p-3 text-left border border-gray-200">NIM</th>
                                    <th class="p-3 text-left border border-gray-200">Nama</th>
                                    <th class="p-3 text-left border border-gray-200">Jurusan</th>

                                    @if (auth()->user()?->role === 'admin')
                                        <th class="p-3 text-center border border-gray-200">Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($Mahasiswa as $mhs)
                                    <tr style="background-color: {{ $loop->even ? '#f9fafb' : '#ffffff' }};">
                                        <td class="p-3 border border-gray-200">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="p-3 border border-gray-200">
                                            {{ $mhs->nim }}
                                        </td>

                                        <td class="p-3 border border-gray-200">
                                            {{ $mhs->nama }}
                                        </td>

                                        <td class="p-3 border border-gray-200">
                                            {{ $mhs->jurusan }}
                                        </td>

                                        @if (auth()->user()?->role === 'admin')
                                            <td class="p-3 border border-gray-200 text-center">
                                                <div style="display: flex; justify-content: center; align-items: center; gap: 8px;">

                                                    {{-- Tombol Edit --}}
                                                    <a href="{{ route('mahasiswa.edit', $mhs->id) }}"
                                                       style="display: inline-block; background-color: #eab308; color: #ffffff; padding: 6px 14px; border-radius: 5px; font-size: 13px; font-weight: 600; text-decoration: none;"
                                                       onmouseover="this.style.backgroundColor='#ca8a04'"
                                                       onmouseout="this.style.backgroundColor='#eab308'">
                                                        Edit
                                                    </a>

                                                    {{-- Tombol Hapus --}}
                                                    <form action="{{ route('mahasiswa.destroy', $mhs->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');"
                                                          style="margin: 0;">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                style="background-color: #dc2626; color: #ffffff; padding: 6px 14px; border-radius: 5px; font-size: 13px; font-weight: 600; border: none; cursor: pointer;"
                                                                onmouseover="this.style.backgroundColor='#b91c1c'"
                                                                onmouseout="this.style.backgroundColor='#dc2626'">
                                                            Hapus
                                                        </button>
                                                    </form>

                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()?->role === 'admin' ? 5 : 4 }}"
                                            class="p-4 text-center text-gray-500 border border-gray-200">
                                            Belum ada data mahasiswa.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
