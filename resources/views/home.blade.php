
@extends('layouts.app')

@section('title', 'BooksVy — Temukan Buku Favoritmu')

@section('content')

{{-- HERO SECTION --}}
<section class="hero-section">
    <div class="container">
        <div class="hero-grid">
            <div>
                <span class="hero-eyebrow">
                    ✦ Selamat Datang di BooksVy
                </span>

                <h1 class="hero-title font-serif">
                    Setiap Buku Punya Cerita,
                    Temukan Ceritamu di Sini.
                </h1>

                <p class="hero-subtitle">
                    Jelajahi berbagai koleksi buku pilihan.
                    Temukan inspirasi, pengetahuan, dan cerita
                    baru yang menantimu.
                </p>

                <form action="{{ route('books.index') }}"
                      method="GET"
                      class="hero-search-form">

                    <input
                        type="text"
                        name="q"
                        placeholder="Cari judul buku atau penulis..."
                        value="{{ request('q') }}"
                    >

                    <button type="submit" class="btn btn-accent">
                        Cari Buku
                    </button>
                </form>

                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-value">
                            {{ number_format($stats['books']) }}+
                        </div>
                        <div class="hero-stat-label">Koleksi Buku</div>
                    </div>

                    <div>
                        <div class="hero-stat-value">
                            {{ number_format($stats['categories']) }}
                        </div>
                        <div class="hero-stat-label">Kategori</div>
                    </div>

                    <div>
                        <div class="hero-stat-value">
                            {{ number_format($stats['stock']) }}
                        </div>
                        <div class="hero-stat-label">Stok Buku</div>
                    </div>
                </div>
            </div>

            <div class="hero-showcase">
                <div class="hero-feature-list">

                    <div class="hero-feature-item">
                        <div class="hero-feature-icon">📚</div>
                        <div>
                            <strong>Koleksi Lengkap</strong>
                            <p>Berbagai pilihan buku untukmu.</p>
                        </div>
                    </div>

                    <div class="hero-feature-item">
                        <div class="hero-feature-icon">🔎</div>
                        <div>
                            <strong>Mudah Ditemukan</strong>
                            <p>Cari buku favorit dengan mudah.</p>
                        </div>
                    </div>

                    <div class="hero-feature-item">
                        <div class="hero-feature-icon">📦</div>
                        <div>
                            <strong>Bayar di Tempat</strong>
                            <p>Praktis dengan Payment at Delivery.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


{{-- KATEGORI --}}
<section class="section">
    <div class="container">

        <div class="section-header">
            <div>
                <span class="section-kicker">Jelajahi</span>
                <h2 class="section-title">Kategori Buku</h2>
                <p class="section-subtitle">
                    Temukan buku berdasarkan minatmu.
                </p>
            </div>

            <a href="{{ route('books.index') }}" class="btn btn-outline">
                Lihat Semua
            </a>
        </div>

        @if($categories->count() > 0)

            <div class="category-grid">
                @foreach($categories as $category)

                    <a href="{{ route('books.index', ['category' => $category->id]) }}"
                       class="category-card">

                        <span class="category-card-title">
                            {{ $category->name }}
                        </span>

                        <span class="category-card-count">
                            {{ $category->books_count }} Buku
                        </span>

                    </a>

                @endforeach
            </div>

        @else

            <div class="empty-state">
                <h3>Belum Ada Kategori</h3>
                <p>Kategori buku akan ditampilkan di sini.</p>
            </div>

        @endif

    </div>
</section>


{{-- BUKU TERBARU --}}
<section class="section section-alt">
    <div class="container">

        <div class="section-header">
            <div>
                <span class="section-kicker">New Arrivals</span>
                <h2 class="section-title">Buku Terbaru</h2>
                <p class="section-subtitle">
                    Koleksi buku yang baru ditambahkan.
                </p>
            </div>

            <a href="{{ route('books.index') }}" class="btn btn-outline">
                Lihat Semua
            </a>
        </div>

        @if($latestBooks->count() > 0)

            <div class="book-grid">

                @foreach($latestBooks as $book)

                    <a href="{{ route('books.show', $book) }}"
                       class="book-card">

                        <div class="book-cover-wrap">

                            @if($book->cover_image)
                                <img
                                    src="{{ asset('storage/' . $book->cover_image) }}"
                                    alt="{{ $book->title }}"
                                    class="book-cover-img"
                                >
                            @else
                                <div class="book-cover-placeholder">
                                    <span class="book-cover-badge">
                                        BooksVy Collection
                                    </span>

                                    <span class="book-cover-title">
                                        {{ $book->title }}
                                    </span>

                                    <span class="book-cover-author">
                                        {{ $book->author }}
                                    </span>
                                </div>
                            @endif

                        </div>

                        <div class="book-card-body">

                            <span class="book-category-tag">
                                {{ $book->category->name ?? 'Umum' }}
                            </span>

                            <h3 class="book-card-title">
                                {{ $book->title }}
                            </h3>

                            <p class="book-card-author">
                                {{ $book->author }}
                            </p>

                            <div class="book-card-footer">
                                <span class="book-price">
                                    Rp {{ number_format($book->price, 0, ',', '.') }}
                                </span>

                                <span class="book-stock-pill {{ $book->stock > 0 ? 'stock-ok' : 'stock-empty' }}">
                                    {{ $book->stock > 0 ? 'Tersedia' : 'Habis' }}
                                </span>
                            </div>

                        </div>

                    </a>

                @endforeach

            </div>

        @else

            <div class="empty-state">
                <h3>Belum Ada Buku</h3>
                <p>Buku terbaru akan muncul setelah admin menambahkan koleksi.</p>
            </div>

        @endif

    </div>
</section>


{{-- BUKU POPULER --}}
<section class="section">
    <div class="container">

        <div class="section-header">
            <div>
                <span class="section-kicker">Reader Favorites</span>
                <h2 class="section-title">Buku Populer</h2>
                <p class="section-subtitle">
                    Buku yang banyak dipesan oleh pembaca.
                </p>
            </div>
        </div>

        @if($popularBooks->count() > 0)

            <div class="book-grid">

                @foreach($popularBooks as $book)

                    <a href="{{ route('books.show', $book) }}"
                       class="book-card">

                        <div class="book-cover-wrap">

                            @if($book->cover_image)
                                <img
                                    src="{{ asset('storage/' . $book->cover_image) }}"
                                    alt="{{ $book->title }}"
                                    class="book-cover-img"
                                >
                            @else
                                <div class="book-cover-placeholder">
                                    <span class="book-cover-badge">
                                        Popular Book
                                    </span>

                                    <span class="book-cover-title">
                                        {{ $book->title }}
                                    </span>

                                    <span class="book-cover-author">
                                        {{ $book->author }}
                                    </span>
                                </div>
                            @endif

                        </div>

                        <div class="book-card-body">

                            <span class="book-category-tag">
                                {{ $book->category->name ?? 'Umum' }}
                            </span>

                            <h3 class="book-card-title">
                                {{ $book->title }}
                            </h3>

                            <p class="book-card-author">
                                {{ $book->author }}
                            </p>

                            <div class="book-card-footer">
                                <span class="book-price">
                                    Rp {{ number_format($book->price, 0, ',', '.') }}
                                </span>

                                <span class="book-stock-pill stock-ok">
                                    {{ $book->total_sold ?? 0 }} Terjual
                                </span>
                            </div>

                        </div>

                    </a>

                @endforeach

            </div>

        @else

            <div class="empty-state">
                <h3>Belum Ada Pesanan</h3>
                <p>Buku populer akan muncul setelah ada transaksi.</p>
            </div>

        @endif

    </div>
</section>


{{-- REKOMENDASI BUKU --}}
<section class="section section-alt">
    <div class="container">

        <div class="section-header">
            <div>
                <span class="section-kicker">Recommended For You</span>
                <h2 class="section-title">Rekomendasi Buku</h2>
                <p class="section-subtitle">
                    Pilihan buku yang tersedia untuk kamu.
                </p>
            </div>

            <a href="{{ route('books.index') }}" class="btn btn-outline">
                Jelajahi Semua Buku
            </a>
        </div>

        @if($recommendedBooks->count() > 0)

            <div class="book-grid">

                @foreach($recommendedBooks as $book)

                    <a href="{{ route('books.show', $book) }}"
                       class="book-card">

                        <div class="book-cover-wrap">

                            @if($book->cover_image)
                                <img
                                    src="{{ asset('storage/' . $book->cover_image) }}"
                                    alt="{{ $book->title }}"
                                    class="book-cover-img"
                                >
                            @else
                                <div class="book-cover-placeholder">
                                    <span class="book-cover-badge">
                                        Recommended
                                    </span>

                                    <span class="book-cover-title">
                                        {{ $book->title }}
                                    </span>

                                    <span class="book-cover-author">
                                        {{ $book->author }}
                                    </span>
                                </div>
                            @endif

                        </div>

                        <div class="book-card-body">

                            <span class="book-category-tag">
                                {{ $book->category->name ?? 'Umum' }}
                            </span>

                            <h3 class="book-card-title">
                                {{ $book->title }}
                            </h3>

                            <p class="book-card-author">
                                {{ $book->author }}
                            </p>

                            <div class="book-card-footer">
                                <span class="book-price">
                                    Rp {{ number_format($book->price, 0, ',', '.') }}
                                </span>

                                <span class="book-stock-pill stock-ok">
                                    Stok: {{ $book->stock }}
                                </span>
                            </div>

                        </div>

                    </a>

                @endforeach

            </div>

        @else

            <div class="empty-state">
                <h3>Belum Ada Rekomendasi</h3>
                <p>Rekomendasi buku akan ditampilkan di sini.</p>
            </div>

        @endif

    </div>
</section>


{{-- CALL TO ACTION --}}
<section class="section">
    <div class="container">
        <div class="hero-showcase" style="background:var(--navy-900); color:white; text-align:center; padding:3rem 1.5rem;">

            <span class="section-kicker">
                Start Your Reading Journey
            </span>

            <h2 class="section-title" style="color:white; margin-bottom:1rem;">
                Temukan Cerita Favoritmu Hari Ini
            </h2>

            <p style="color:#dbe4f0; margin-bottom:1.5rem;">
                Jelajahi koleksi BooksVy dan temukan buku yang sesuai denganmu.
            </p>

            <a href="{{ route('books.index') }}" class="btn btn-accent btn-lg">
                Mulai Jelajahi Buku
            </a>

        </div>
    </div>
</section>

@endsection
