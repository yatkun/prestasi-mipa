 <header class="sticky top-0 z-50 bg-white/80 backdrop-blur border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between py-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-700 grid place-items-center text-white font-bold">FM</div>
                    <div class="truncate">
                        <h1 class="text-lg font-semibold">
                            Sistem Data Prestasi 
                            <span class="text-indigo-700">FMIPA</span>
                        </h1>
                        <p class="text-sm text-gray-600">Universitas Sulawesi Barat</p>
                    </div>
                </div>

                <!-- Nav desktop -->
                <nav class="hidden md:flex items-center gap-2">
                    <a wire:navigate href="/" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Beranda</a>
                    <a wire:navigate href="/lihat-prestasi" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Data Prestasi</a>
                    <div class="relative group">
                        <button class="px-3 py-2 rounded hover:bg-indigo-50 transition">Data ▾</button>
                        <div class="absolute hidden group-hover:block bg-white border border-gray-200 rounded-lg shadow-lg p-2 right-0 mt-1 z-40">
                            <a href="#/dosen" class="block px-3 py-2 rounded hover:bg-indigo-50 transition">Data Dosen</a>
                            <a href="#/mahasiswa" class="block px-3 py-2 rounded hover:bg-indigo-50 transition">Data Mahasiswa</a>
                            <a href="#/tendik" class="block px-3 py-2 rounded hover:bg-indigo-50 transition">Data Tenaga Kependidikan</a>
                        </div>
                    </div>
                    <a href="/laporan" wire:navigate class="px-3 py-2 rounded hover:bg-indigo-50 transition">Laporan</a>
                    <a href="/informasi" wire:navigate class="px-3 py-2 rounded hover:bg-indigo-50 transition">Informasi</a>
                    <a href="/galeri" wire:navigate class="px-3 py-2 rounded hover:bg-indigo-50 transition">Galeri</a>
                    <a href="/tentang" wire:navigate class="px-3 py-2 rounded hover:bg-indigo-50 transition">Tentang</a>

                    <!-- Menus session -->
                    <div id="menuSivitasWrap" class="relative hidden">
                        <button id="btnSivitasMenu" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Sivitas ▾</button>
                        <div id="sivitasMenu" class="hidden absolute right-0 top-full bg-white border border-gray-200 rounded-lg shadow-lg p-2 z-40 mt-1">
                            <div class="px-3 py-2 text-sm text-gray-600" id="sivitasInfo">-</div>
                            <div class="px-3 py-1 text-xs" id="sivitasStatus"></div>
                            <button id="miLogoutSivitas" class="block w-full text-left px-3 py-2 rounded hover:bg-red-50 text-red-600 transition">Logout</button>
                        </div>
                    </div>

                    <div id="menuAdminWrap" class="relative hidden">
                        <button id="btnAdminMenu" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Admin ▾</button>
                        <div id="adminMenu" class="hidden absolute right-0 top-full bg-white border border-gray-200 rounded-lg shadow-lg p-2 z-40 mt-1">
                            <button id="miManageUsers" class="block w-full text-left px-3 py-2 rounded hover:bg-indigo-50 transition">
                                Kelola Pendaftar 
                                <span id="badgePending" class="ml-1 text-xs text-amber-700"></span>
                            </button>
                            <button id="miChangePass" class="block w-full text-left px-3 py-2 rounded hover:bg-indigo-50 transition">Ganti Password</button>
                            <button id="miLogout" class="block w-full text-left px-3 py-2 rounded hover:bg-red-50 text-red-600 transition">Logout</button>
                        </div>
                    </div>

                    @auth
                        <div class="relative group">
                            <button class="px-4 py-2 rounded bg-indigo-100  hover:bg-indigo-200 transition font-medium">
                                👤 {{ Auth::user()->name }}
                            </button>
                            <div class="absolute hidden group-hover:block bg-white border border-gray-200 rounded-lg shadow-lg p-2 right-0 mt-1 z-40">
                              
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-3 py-2 rounded hover:bg-red-50 text-red-600 transition font-medium">
                                        🚪 Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                       
                        <a href="/login" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700 transition">Login</a>
                    @endauth

                </nav>

                <!-- Mobile -->
                <button id="btnHamburger" class="md:hidden px-3 py-2 rounded hover:bg-indigo-50 transition text-xl" aria-label="Buka menu" aria-expanded="false">☰</button>
            </div>

            <!-- Nav mobile -->
            <div id="mobileMenu" class="md:hidden hidden pb-3 border-t border-gray-200">
                <div class="flex flex-col gap-1 pt-2">
                    <a href="#/beranda" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Beranda</a>
                    <details class="px-3 py-2">
                        <summary class="cursor-pointer hover:text-indigo-600 transition">Data</summary>
                        <div class="pl-3 py-2 flex flex-col">
                            <a href="#/dosen" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Data Dosen</a>
                            <a href="#/mahasiswa" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Data Mahasiswa</a>
                            <a href="#/tendik" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Data Tenaga Kependidikan</a>
                        </div>
                    </details>
                    <a href="#/laporan" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Laporan</a>
                    <a href="#/info" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Informasi</a>
                    <a href="#/galeri" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Galeri</a>
                    <a href="#/tentang" class="px-3 py-2 rounded hover:bg-indigo-50 transition">Tentang</a>
                    <div class="flex gap-2 px-3 mt-3 border-t border-gray-200 pt-3">
                        @auth
                            <div class="w-full">
                                <div class="mb-2 px-3 py-2 bg-indigo-50 rounded text-sm">
                                    <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-600">{{ Auth::user()->email }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full px-3 py-2 rounded bg-red-600 text-white hover:bg-red-700 transition font-medium">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        @else
                           
                            <a href="/login" class="flex-1 px-3 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700 transition text-center">Login</a>
                        @endauth
                    </div>
                </div>
            </div>

        </div>
    </header>