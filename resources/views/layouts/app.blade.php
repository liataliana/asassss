<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BooksVy — Toko Buku Online Modern')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/booksvy.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand-logo">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                </span>
                <span>Books<span class="brand-mark-gold">Vy</span></span>
            </a>

            <form action="{{ route('books.index') }}" method="GET" class="nav-search" role="search">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari judul buku, penulis, atau kategori..."
                    aria-label="Cari buku"
                >
                <button type="submit" aria-label="Cari">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </button>
            </form>

            <nav class="nav-links" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">Katalog</a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a>
                <a href="{{ route('contact.create') }}" class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}">Hubungi Admin</a>
            </nav>

            <div class="nav-actions nav-actions-desktop">
                @auth
                    <a href="{{ route('cart.index') }}" class="cart-pill" title="Keranjang Belanja">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                        <span>Keranjang</span>
                        <span class="cart-badge">{{ $navCartCount ?? 0 }}</span>
                    </a>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-accent btn-sm">Admin Panel</a>
                    @else
                        <a href="{{ route('orders.index') }}" class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">Pesanan</a>
                    @endif

                    <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        {{ Str::limit(auth()->user()->name, 14) }}
                    </a>

                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endauth
            </div>

            <button type="button" id="mobile-nav-toggle" class="mobile-toggle" aria-label="Buka Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
        </div>

        <div id="mobile-nav-drawer" class="mobile-drawer">
            <form action="{{ route('books.index') }}" method="GET" class="nav-search" style="max-width:none; margin-bottom:0.85rem;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, penulis, atau kategori...">
                <button type="submit" aria-label="Cari">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </button>
            </form>
            <div style="display:grid; gap:0.35rem;">
                <a href="{{ route('home') }}" class="nav-link">Beranda</a>
                <a href="{{ route('books.index') }}" class="nav-link">Katalog Buku</a>
                <a href="{{ route('about') }}" class="nav-link">Tentang Kami</a>
                <a href="{{ route('contact.create') }}" class="nav-link">Hubungi Admin</a>
                @auth
                    <a href="{{ route('cart.index') }}" class="nav-link">Keranjang ({{ $navCartCount ?? 0 }})</a>
                    <a href="{{ route('orders.index') }}" class="nav-link">Riwayat Pesanan</a>
                    <a href="{{ route('profile.edit') }}" class="nav-link">Profil Saya</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard Admin</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" style="margin-top:0.35rem;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-block btn-sm">Keluar</button>
                    </form>
                @else
                    <div style="display:flex; gap:0.5rem; margin-top:0.5rem;">
                        <a href="{{ route('login') }}" class="btn btn-outline btn-sm" style="flex:1;">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm" style="flex:1;">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @hasSection('fullwidth_top')
            @yield('fullwidth_top')
        @endif

        <div class="container" style="padding-top: 1.5rem;">
            <x-alert />
        </div>

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="brand-logo" style="color:#ffffff; margin-bottom:0.85rem;">
                        <span class="brand-mark" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                            </svg>
                        </span>
                        <span>Books<span class="brand-mark-gold">Vy</span></span>
                    </div>
                    <p style="margin:0; font-size:0.9rem; line-height:1.7; max-width:340px;">
                        Toko buku online modern dengan koleksi terkurasi untuk pembaca Indonesia. Nikmati belanja nyaman dengan layanan bayar di tempat (Payment at Delivery).
                    </p>
                </div>

                <div>
                    <h4 class="footer-heading">Jelajahi</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('books.index') }}">Katalog Buku</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('contact.create') }}">Hubungi Admin</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-heading">Akun Pembaca</h4>
                    <ul class="footer-links">
                        @auth
                            <li><a href="{{ route('cart.index') }}">Keranjang Belanja</a></li>
                            <li><a href="{{ route('orders.index') }}">Riwayat Pesanan</a></li>
                            <li><a href="{{ route('profile.edit') }}">Profil Saya</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Masuk Akun</a></li>
                            <li><a href="{{ route('register') }}">Daftar Baru</a></li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h4 class="footer-heading">Pembayaran & Layanan</h4>
                    <ul class="footer-links">
                        <li>Metode: Payment at Delivery</li>
                        <li>Senin – Sabtu, 08.00 – 17.00 WIB</li>
                        <li>support@booksvy.com</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} BooksVy Online Bookstore. Seluruh hak cipta dilindungi.</span>
                <span>FR.IA.02 Junior Web Developer</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/booksvy.js') }}"></script>
</body>
</html>
