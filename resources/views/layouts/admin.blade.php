<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — BooksVy')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/booksvy.css') }}">
</head>
<body>
    <div class="admin-shell">
        <aside id="admin-sidebar" class="admin-sidebar">
            <div class="admin-sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="brand-logo" style="color:#ffffff; font-size:1.2rem;">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    </span>
                    <span>Books<span class="brand-mark-gold">Vy</span> <small style="font-weight:500; font-size:0.72rem; opacity:0.7;">Admin</small></span>
                </a>
            </div>

            <nav class="admin-nav" aria-label="Menu Admin">
                <span class="admin-nav-label">Ringkasan</span>
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="admin-nav-left">Dashboard</span>
                </a>

                <span class="admin-nav-label">Katalog Toko</span>
                <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <span class="admin-nav-left">Kategori Buku</span>
                </a>
                <a href="{{ route('admin.books.index') }}" class="admin-nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                    <span class="admin-nav-left">Data Buku</span>
                </a>

                <span class="admin-nav-label">Transaksi & Pengguna</span>
                <a href="{{ route('admin.orders.index') }}" class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <span class="admin-nav-left">Pesanan</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <span class="admin-nav-left">Pengguna</span>
                </a>
                <a href="{{ route('admin.messages.index') }}" class="admin-nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    <span class="admin-nav-left">Pesan Masuk</span>
                    @if (($adminUnreadMessages ?? 0) > 0)
                        <span class="cart-badge">{{ $adminUnreadMessages }}</span>
                    @endif
                </a>

                <span class="admin-nav-label">Lainnya</span>
                <a href="{{ route('home') }}" class="admin-nav-link">
                    <span class="admin-nav-left">Lihat Storefront</span>
                </a>
            </nav>

            <div style="padding: 1rem 0.9rem; border-top: 1px solid rgba(255,255,255,0.1);">
                <div style="font-size:0.84rem; font-weight:600; color:#ffffff;">{{ auth()->user()->name }}</div>
                <div style="font-size:0.76rem; color:rgba(255,255,255,0.6); margin-bottom:0.75rem;">{{ auth()->user()->email }}</div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm btn-block">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div style="display:flex; align-items:center; gap:0.85rem;">
                    <button type="button" id="admin-sidebar-toggle" class="mobile-toggle" aria-label="Menu Admin">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                            <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>
                    <div>
                        <h1 style="margin:0; font-size:1.15rem; font-weight:700; color:var(--navy-900);">
                            @yield('page_title', 'Dashboard Admin')
                        </h1>
                        @hasSection('page_subtitle')
                            <p style="margin:0; font-size:0.82rem; color:var(--ink-500);">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:0.65rem;">
                    @yield('topbar_actions')
                    <span class="badge badge-admin">Administrator</span>
                </div>
            </header>

            <main class="admin-content">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/booksvy.js') }}"></script>
</body>
</html>
