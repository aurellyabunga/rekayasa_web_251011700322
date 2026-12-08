<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Bagian kiri: Logo dan menu --}}
            <div class="flex items-center">
                <a href="{{ url('/') }}"
                   class="text-lg font-semibold text-gray-700 mr-10">
                    Laravel
                </a>

                <div class="hidden sm:flex items-center space-x-8 h-full">

                    {{-- Dashboard hanya untuk pengguna yang login --}}
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center h-full text-sm text-gray-600 hover:text-indigo-600">
                            Dashboard
                        </a>
                    @endauth

                    {{-- Menu Mahasiswa --}}
                    <a href="{{ route('mahasiswa.index') }}"
                       class="inline-flex items-center h-full text-sm text-gray-600 hover:text-indigo-600">
                        Mahasiswa
                    </a>

                    {{-- Menu Product --}}
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center h-full text-sm text-gray-600 hover:text-indigo-600">
                        Product
                    </a>

                </div>
            </div>

            {{-- Bagian kanan: Nama, role, dan tombol login/logout --}}
            <div class="flex items-center gap-5">

                <span class="text-sm text-gray-600">
                    {{ Auth::user()?->name ?? 'Guest' }}
                </span>

                <span class="text-xs font-semibold text-gray-700">
                    {{ strtoupper(Auth::user()?->role ?? 'GUEST') }}
                </span>

                {{-- Jika sudah login --}}
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="text-sm font-semibold text-red-600 hover:text-red-800">
                            Logout
                        </button>
                    </form>

                {{-- Jika belum login --}}
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                        Login
                    </a>
                @endauth

            </div>

        </div>
    </div>
</nav>
