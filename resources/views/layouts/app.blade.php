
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

    <style>
        /* PROFILE DROPDOWN */
        .nav-profile {
            position: relative;
            display: flex;
            align-items: center;
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 4px;
            border: 0;
            background: transparent;
            cursor: pointer;
            list-style: none;
        }

        .profile-trigger::-webkit-details-marker {
            display: none;
        }

        .profile-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #edf1f7;
            color: #142849;
            border: 1px solid #e0e6ef;
            transition: all 0.2s ease;
        }

        .profile-trigger:hover .profile-avatar,
        .profile-dropdown[open] .profile-avatar {
            background: #f5f0e6;
            color: #a47c35;
            border-color: #e7d7b7;
        }

        .profile-chevron {
            color: #8792a3;
            transition: transform 0.2s ease;
        }

        .profile-dropdown[open] .profile-chevron {
            transform: rotate(180deg);
        }

        .profile-menu {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            width: 265px;
            padding: 10px;
            border: 1px solid #e8ecf2;
            border-radius: 13px;
            background: #ffffff;
            box-shadow: 0 12px 35px rgba(20, 40, 73, 0.13);
            z-index: 1000;
            animation: profileDropdownIn 0.18s ease;
        }

        @keyframes profileDropdownIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-menu-header {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 8px 13px;
        }

        .profile-avatar-large {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
        }

        .profile-user-info {
            display: flex;
            flex-direction: column;
            min-width: 0;
            gap: 4px;
        }

        .profile-user-info strong {
            color: #142849;
            font-size: 0.88rem;
            overflow-wrap: anywhere;
        }

        .profile-user-info small {
            color: #8993a4;
            font-size: 0.75rem;
            overflow-wrap: anywhere;
        }

        .profile-menu-divider {
            height: 1px;
            background: #edf0f4;
            margin: 3px 0 7px;
        }

        .profile-menu-link {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            padding: 11px 10px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #44516a;
            font-family: inherit;
            font-size: 0.86rem;
            font-weight: 600;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .profile-menu-link:hover,
        .profile-menu-link.active {
            background: #f5f0e6;
            color: #a47c35;
        }

        .profile-logout {
            color: #bd5555;
        }

        .profile-logout:hover {
            background: #fff1f1;
            color: #b53d3d;
        }

        .profile-menu form {
            margin: 0;
        }

        /* DESKTOP PROFILE ICON */
        .profile-icon-link {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #142849;
            background: #edf1f7;
            border: 1px solid #e0e6ef;
            text-decoration: none;
            transition: all .2s ease;
        }

        .profile-icon-link:hover,
        .profile-icon-link.active {
            color: #a47c35;
            background: #f5f0e6;
            border-color: #e7d7b7;
        }

        /* DESKTOP LOGOUT ICON */
        .nav-logout-form {
            margin: 0;
            display: flex;
            align-items: center;
        }

        .nav-logout-icon {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #f0dddd;
            border-radius: 50%;
            background: #fff5f5;
            color: #bd5555;
            cursor: pointer;
            transition: all .2s ease;
        }

        .nav-logout-icon:hover {
            background: #bd5555;
            color: #fff;
            border-color: #bd5555;
        }

        /* WIDER SEARCH BAR */
        @media (min-width: 1101px) {
            .nav-inner {
                gap: 20px;
            }

            .nav-inner > .brand-logo {
                flex-shrink: 0;
            }

            .nav-inner > .nav-search {
                flex: 1 1 420px;
                width: auto;
                max-width: 520px;
                min-width: 250px;
                margin: 0 auto;
            }

            .nav-inner > .nav-links {
                flex-shrink: 0;
                gap: 16px;
            }

            .nav-inner > .nav-actions {
                flex-shrink: 0;
                gap: 12px;
            }
        }

        @media (min-width: 801px) and (max-width: 1100px) {
            .nav-inner {
                gap: 12px;
            }

            .nav-inner > .nav-search {
                flex: 1 1 280px;
                width: auto;
                max-width: 380px;
                min-width: 180px;
            }

            .nav-inner > .nav-links {
                gap: 9px;
            }

            .nav-inner > .nav-actions {
                gap: 8px;
            }
        }

        @media (max-width: 800px) {
            .nav-inner > .nav-search {
                display: none;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="container nav-inner">

            {{-- LOGO --}}
            <a href="{{ route('home') }}" class="brand-logo">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                </span>
                <span>Books<span class="brand-mark-gold">Vy</span></span>
            </a>

            {{-- DESKTOP SEARCH --}}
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
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </button>
            </form>

            {{-- DESKTOP NAVIGATION --}}
            <nav class="nav-links" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    Beranda
                </a>

                <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                    Katalog
                </a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.chats.index') }}" class="nav-link {{ request()->routeIs('admin.chats.*') ? 'active' : '' }}">
                            Live Chat
                        </a>
                    @else
                        <a href="{{ route('chat.index') }}" class="nav-link {{ request()->routeIs('chat.*') ? 'active' : '' }}">
                            Hubungi Admin
                        </a>
                    @endif
                @else
                    <a href="{{ route('contact.create') }}" class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}">
                        Hubungi Admin
                    </a>
                @endauth
            </nav>

            {{-- DESKTOP ACTIONS --}}
            <div class="nav-actions nav-actions-desktop">
                @auth
                    <a href="{{ route('cart.index') }}" class="cart-pill" title="Keranjang Belanja">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                        <span>Keranjang</span>
                        <span class="cart-badge">{{ $navCartCount ?? 0 }}</span>
                    </a>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-accent btn-sm">
                            Admin Panel
                        </a>
                    @else
                        <a href="{{ route('orders.index') }}" class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                            Pesanan
                        </a>
                    @endif

                    {{-- PROFILE ICON --}}
                    <a href="{{ route('profile.edit') }}"
                       class="profile-icon-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                       title="Profil Saya"
                       aria-label="Profil Saya">
                        <svg width="23" height="23" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>
                    </a>

                    {{-- LOGOUT ICON --}}
                    <form action="{{ route('logout') }}" method="POST" class="nav-logout-form">
                        @csrf
                        <button type="submit" class="nav-logout-icon" title="Keluar" aria-label="Keluar">
                            <svg width="21" height="21" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 17l5-5-5-5"/>
                                <path d="M15 12H3"/>
                                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                            </svg>
                        </button>
                    </form>

                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                        Daftar
                    </a>
                @endauth
            </div>

            {{-- MOBILE TOGGLE --}}
            <button type="button" id="mobile-nav-toggle" class="mobile-toggle" aria-label="Buka Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
        </div>

        {{-- MOBILE DRAWER --}}
        <div id="mobile-nav-drawer" class="mobile-drawer">

            <form action="{{ route('books.index') }}" method="GET" class="nav-search" style="max-width:none; margin-bottom:0.85rem;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, penulis, atau kategori...">
                <button type="submit" aria-label="Cari">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </button>
            </form>

            <div style="display:grid; gap:0.35rem;">
                <a href="{{ route('home') }}" class="nav-link">Beranda</a>
                <a href="{{ route('books.index') }}" class="nav-link">Katalog Buku</a>
                <a href="{{ route('contact.create') }}" class="nav-link">Hubungi Admin</a>

                @auth
                    <a href="{{ route('cart.index') }}" class="nav-link">
                        Keranjang ({{ $navCartCount ?? 0 }})
                    </a>

                    @if (!auth()->user()->isAdmin())
                        <a href="{{ route('orders.index') }}" class="nav-link">
                            Riwayat Pesanan
                        </a>
                    @endif

                    {{-- MOBILE PROFILE DROPDOWN --}}
                    <div class="nav-profile">
                        <details class="profile-dropdown">
                            <summary class="profile-trigger" aria-label="Menu akun">
                                <span class="profile-avatar">
                                    <svg width="21" height="21" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="1.8"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                    </svg>
                                </span>

                                <svg class="profile-chevron" width="14" height="14"
                                     viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </summary>

                            <div class="profile-menu">
                                <div class="profile-menu-header">
                                    <span class="profile-avatar profile-avatar-large">
                                        <svg width="23" height="23" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="1.8"
                                             stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                        </svg>
                                    </span>

                                    <div class="profile-user-info">
                                        <strong>{{ auth()->user()->name }}</strong>
                                        <small>{{ auth()->user()->email }}</small>
                                    </div>
                                </div>

                                <div class="profile-menu-divider"></div>

                                <a href="{{ route('profile.edit') }}"
                                   class="profile-menu-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                                    <svg width="17" height="17" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="1.8"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9"/>
                                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z"/>
                                    </svg>
                                    <span>Edit Profil</span>
                                </a>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="profile-menu-link profile-logout">
                                        <svg width="17" height="17" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="1.8"
                                             stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                            <path d="M16 17l5-5-5-5"/>
                                            <path d="M21 12H9"/>
                                        </svg>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </details>
                    </div>

                @else
                    <div style="display:flex; gap:0.5rem; margin-top:0.5rem;">
                        <a href="{{ route('login') }}" class="btn btn-outline btn-sm" style="flex:1;">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm" style="flex:1;">
                            Daftar
                        </a>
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

    {{-- FOOTER --}}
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
                        Toko buku online modern dengan koleksi terkurasi untuk pembaca Indonesia.
                        Nikmati pengalaman belanja buku yang nyaman dan praktis.
                    </p>
                </div>

                <div>
                    <h4 class="footer-heading">Jelajahi</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('books.index') }}">Katalog Buku</a></li>
                        <li><a href="{{ route('contact.create') }}">Hubungi Admin</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-heading">Akun Pembaca</h4>
                    <ul class="footer-links">
                        @auth
                            <li><a href="{{ route('cart.index') }}">Keranjang Belanja</a></li>
                            @if (!auth()->user()->isAdmin())
                                <li><a href="{{ route('orders.index') }}">Riwayat Pesanan</a></li>
                            @endif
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
                        <li>Transfer Bank: BCA, BRI, BNI, Mandiri</li>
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
