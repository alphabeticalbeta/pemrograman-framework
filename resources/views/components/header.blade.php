<header class="bg-white border-bottom shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            {{-- Logo --}}
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                {{ config('app.name', 'Laravel') }}
            </a>

            {{-- Mobile Menu Button --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Menu --}}
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">

                    {{-- MENU UMUM (UNTUK HALAMAN UTAMA: BELUM LOGIN ATAU USER BIASA) --}}
                    @if(!auth()->check() || auth()->user()->email != 'admin@toko.com')
                        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/tentang') }}">Tentang</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/layanan') }}">Layanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/produk') }}">Produk</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/kontak') }}">Kontak</a></li>

                        {{-- Dropdown Informasi --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownInformasi" role="button" data-bs-toggle="dropdown">
                                Informasi
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ url('/informasi/berita') }}">Berita</a></li>
                                <li><a class="dropdown-item" href="{{ url('/informasi/artikel') }}">Artikel</a></li>
                                <li><a class="dropdown-item" href="{{ url('/informasi/faq') }}">FAQ</a></li>
                            </ul>
                        </li>
                    @endif

                    {{-- LOGIKA AUTH (DINAMIS) --}}
                    @auth
                        {{-- JIKA SUDAH LOGIN --}}
                        @if(auth()->user()->email == 'admin@toko.com')
                            {{-- MENU ADMIN --}}
                            {{-- 1. Menu Kelola Produk --}}
                            <li class="nav-item ms-2">
                                <a class="btn btn-primary btn-sm px-3 fw-bold" href="{{ route('products.create') }}">
                                    <i class="bi bi-box-seam me-1"></i> Produk
                                </a>
                            </li>

                            {{-- 2. Menu Kelola Users --}}
                            <li class="nav-item ms-2">
                                <a class="btn btn-secondary btn-sm px-3 fw-bold" href="{{ route('users.index') }}">
                                    <i class="bi bi-people me-1"></i> Users
                                </a>
                            </li>

                            {{-- 3. Tombol Logout --}}
                            <li class="nav-item ms-2">
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm border-0 fw-bold">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        @else
                            {{-- MENU UNTUK USER BIASA: TIDAK ADA MENU KHUSUS, HANYA LOGOUT --}}
                            <li class="nav-item ms-2">
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm border-0 fw-bold">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        @endif
                    @else
                        {{-- JIKA BELUM LOGIN: Tampilkan Tombol Login --}}
                        <li class="nav-item ms-2">
                            <a class="btn btn-primary btn-sm px-4 fw-bold" href="{{ route('login') }}">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
</header>
