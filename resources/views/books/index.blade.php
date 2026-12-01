
@extends('layouts.app')

@section('title', 'Katalog Buku — BooksVy')

@section('content')
<section class="section catalog-page">
    <div class="container">

        {{-- HEADER --}}
        <div class="catalog-heading">
            <div>
                <span class="section-kicker">BOOKSVY COLLECTION</span>
                <h1 class="section-title">Temukan Buku Favoritmu</h1>
                <p class="section-subtitle">
                    Jelajahi berbagai koleksi pilihan dan temukan cerita
                    baru yang menantimu.
                </p>
            </div>

            <div class="catalog-count">
                <span class="catalog-count-number">{{ $books->total() }}</span>
                <span class="catalog-count-label">Koleksi Buku</span>
            </div>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('books.index') }}" method="GET" class="catalog-filter">

            <div class="catalog-filter-search">
                <label for="catalog-search">Cari Buku</label>
                <input
                    type="text"
                    id="catalog-search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Judul, penulis, atau kategori..."
                >
            </div>

            <div class="catalog-filter-field">
                <label for="catalog-category">Kategori</label>
                <select name="category" id="catalog-category">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="catalog-filter-field">
                <label for="catalog-sort">Urutkan</label>
                <select name="sort" id="catalog-sort">
                    <option value="latest" {{ $sort == 'latest' ? 'selected' : '' }}>
                        Terbaru
                    </option>
                    <option value="popular" {{ $sort == 'popular' ? 'selected' : '' }}>
                        Terpopuler
                    </option>
                    <option value="price_asc" {{ $sort == 'price_asc' ? 'selected' : '' }}>
                        Harga Terendah
                    </option>
                    <option value="price_desc" {{ $sort == 'price_desc' ? 'selected' : '' }}>
                        Harga Tertinggi
                    </option>
                </select>
            </div>

            <div class="catalog-filter-actions">
                <button type="submit" class="btn btn-primary">
                    Terapkan
                </button>
                <a href="{{ route('books.index') }}" class="btn btn-outline">
                    Reset
                </a>
            </div>
        </form>

        {{-- FILTER INFO --}}
        @if($search || $selectedCategory)
            <div class="catalog-result-info">
                <span>
                    Menampilkan hasil
                    @if($search)
                        pencarian <strong>"{{ $search }}"</strong>
                    @endif
                    @if($selectedCategory)
                        kategori <strong>{{ $selectedCategory->name }}</strong>
                    @endif
                </span>
            </div>
        @endif

        {{-- BOOK LIST --}}
        @if($books->count() > 0)

            <div class="catalog-result-heading">
                <div>
                    <span class="section-kicker">OUR BOOKS</span>
                    <h2>Jelajahi Koleksi</h2>
                </div>
                <span>{{ $books->count() }} buku ditampilkan</span>
            </div>

            <div class="catalog-grid">

                @foreach($books as $book)
                    <article class="catalog-card">

                        {{-- COVER --}}
                        <a href="{{ route('books.show', $book) }}" class="catalog-cover">

                            @if($book->cover_image)
                                <img
                                    src="{{ asset('storage/' . $book->cover_image) }}"
                                    alt="{{ $book->title }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="catalog-cover-placeholder">
                                    <span>BOOKSVY COLLECTION</span>
                                    <strong>{{ $book->title }}</strong>
                                </div>
                            @endif

                        </a>

                        {{-- INFORMASI SINGKAT --}}
                        <div class="catalog-card-content">

                            <span class="catalog-category">
                                {{ $book->category->name ?? 'Umum' }}
                            </span>

                            <h3 class="catalog-book-title">
                                <a href="{{ route('books.show', $book) }}">
                                    {{ $book->title }}
                                </a>
                            </h3>

                            <div class="catalog-price-row">
                                <strong>
                                    Rp{{ number_format($book->price, 0, ',', '.') }}
                                </strong>
                            </div>

                            {{-- ACTIONS --}}
                            <div class="catalog-actions">

                                @if($book->stock > 0)

                                    <a
                                        href="{{ route('checkout.buy-now', $book) }}"
                                        class="catalog-buy-button"
                                    >
                                        Beli Sekarang
                                        <span>→</span>
                                    </a>

                                    <form
                                        action="{{ route('cart.add', $book) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">

                                        <button type="submit" class="catalog-cart-button">
                                            <span>＋</span>
                                            Masukkan Keranjang
                                        </button>
                                    </form>

                                @else

                                    <button
                                        type="button"
                                        class="catalog-cart-button catalog-disabled"
                                        disabled
                                    >
                                        Stok Sedang Habis
                                    </button>

                                @endif

                                <a
                                    href="{{ route('books.show', $book) }}"
                                    class="catalog-detail-link"
                                >
                                    Lihat Detail Buku
                                </a>

                            </div>

                        </div>
                    </article>
                @endforeach

            </div>

            {{-- PAGINATION --}}
            <div class="pagination-wrap">
                {{ $books->withQueryString()->links() }}
            </div>

        @else

            <div class="catalog-empty">
                <div class="catalog-empty-icon">📚</div>
                <span class="section-kicker">BOOK NOT FOUND</span>
                <h2>Buku Belum Ditemukan</h2>
                <p>
                    Maaf, kami belum menemukan buku yang sesuai dengan pencarianmu.
                    Coba gunakan kata kunci lain atau lihat semua koleksi.
                </p>
                <a href="{{ route('books.index') }}" class="btn btn-primary">
                    Lihat Semua Buku
                </a>
            </div>

        @endif

    </div>
</section>

<style>
/* CATALOG */
.catalog-page {
    background: #faf9f6;
    min-height: 75vh;
}

.catalog-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    margin-bottom: 32px;
}

.catalog-heading .section-title {
    margin-top: 9px;
    color: #142b49;
    letter-spacing: -1px;
}

.catalog-heading .section-subtitle {
    max-width: 570px;
    line-height: 1.7;
}

.catalog-count {
    min-width: 125px;
    padding: 17px 22px;
    border: 1px solid #e9dfcc;
    border-radius: 14px;
    background: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.catalog-count-number {
    color: #a47c35;
    font-size: 1.8rem;
    font-weight: 800;
}

.catalog-count-label {
    color: #777;
    font-size: .78rem;
}

/* FILTER */
.catalog-filter {
    display: grid;
    grid-template-columns: minmax(200px, 1.6fr) minmax(150px, .9fr) minmax(150px, .9fr) auto;
    align-items: end;
    gap: 15px;
    padding: 21px;
    margin-bottom: 38px;
    border: 1px solid #eae5dc;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 5px 20px rgba(20, 43, 73, .035);
}

.catalog-filter label {
    display: block;
    margin-bottom: 8px;
    color: #253b56;
    font-size: .82rem;
    font-weight: 700;
}

.catalog-filter input,
.catalog-filter select {
    width: 100%;
    min-height: 44px;
    padding: 10px 12px;
    border: 1px solid #e3e3e3;
    border-radius: 8px;
    background: #fff;
    color: #27364a;
    font: inherit;
    font-size: .86rem;
    outline: none;
}

.catalog-filter input:focus,
.catalog-filter select:focus {
    border-color: #a47c35;
    box-shadow: 0 0 0 3px rgba(164, 124, 53, .10);
}

.catalog-filter-actions {
    display: flex;
    gap: 8px;
}

.catalog-filter-actions .btn {
    min-height: 44px;
    padding: 0 16px;
    justify-content: center;
    white-space: nowrap;
}

.catalog-result-info {
    margin: -18px 0 28px;
    padding: 12px 16px;
    border-left: 3px solid #a47c35;
    background: #f4f0e7;
    color: #586273;
    font-size: .88rem;
}

/* SECTION HEADING */
.catalog-result-heading {
    display: flex;
    justify-content: space-between;
    align-items: end;
    margin-bottom: 21px;
}

.catalog-result-heading h2 {
    margin-top: 5px;
    color: #142b49;
    font-size: 1.45rem;
    letter-spacing: -.5px;
}

.catalog-result-heading > span {
    color: #818895;
    font-size: .82rem;
}

/* BOOK GRID */
.catalog-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 23px;
}

.catalog-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #ece8e0;
    border-radius: 14px;
    background: #fff;
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}

.catalog-card:hover {
    transform: translateY(-5px);
    border-color: #dfd1b4;
    box-shadow: 0 14px 32px rgba(20, 43, 73, .10);
}

/* COVER */
.catalog-cover {
    position: relative;
    display: block;
    height: 245px;
    overflow: hidden;
    background: #f0eee9;
}

.catalog-cover img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 15px;
    transition: transform .35s ease;
}

.catalog-card:hover .catalog-cover img {
    transform: scale(1.045);
}

.catalog-cover-placeholder {
    width: 100%;
    height: 100%;
    padding: 25px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 15px;
    text-align: center;
    color: #fff;
    background: linear-gradient(145deg, #142b49, #263f60);
}

.catalog-cover-placeholder span {
    color: #d9bd83;
    font-size: .6rem;
    letter-spacing: 2px;
}

.catalog-cover-placeholder strong {
    font-family: Georgia, serif;
    font-size: 1.2rem;
    line-height: 1.35;
}

/* CARD CONTENT */
.catalog-card-content {
    padding: 17px;
}

.catalog-category {
    display: inline-block;
    margin-bottom: 9px;
    color: #a47c35;
    font-size: .7rem;
    font-weight: 800;
    letter-spacing: .8px;
    text-transform: uppercase;
}

.catalog-book-title {
    min-height: 43px;
    margin: 0;
    color: #142b49;
    font-size: .98rem;
    font-weight: 750;
    line-height: 1.45;
}

.catalog-book-title a {
    color: inherit;
    text-decoration: none;
}

.catalog-book-title a:hover {
    color: #a47c35;
}

.catalog-price-row {
    margin: 13px 0 16px;
}

.catalog-price-row strong {
    color: #142b49;
    font-size: 1.15rem;
    font-weight: 800;
}

/* BUTTONS */
.catalog-actions {
    display: grid;
    gap: 8px;
}

.catalog-buy-button {
    min-height: 41px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 13px;
    border-radius: 8px;
    background: #142b49;
    color: #fff;
    font-size: .82rem;
    font-weight: 700;
    text-decoration: none;
    transition: background .2s ease;
}

.catalog-buy-button:hover {
    background: #a47c35;
    color: #fff;
}

.catalog-buy-button span {
    font-size: 1.1rem;
}

.catalog-cart-button {
    width: 100%;
    min-height: 39px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    padding: 7px 10px;
    border: 1px solid #d9c9a8;
    border-radius: 8px;
    background: #fff;
    color: #8b682e;
    font-family: inherit;
    font-size: .78rem;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s ease;
}

.catalog-cart-button:hover:not(:disabled) {
    background: #f8f4eb;
    border-color: #a47c35;
}

.catalog-cart-button span {
    font-size: 1rem;
}

.catalog-disabled {
    color: #aaa;
    border-color: #e5e5e5;
    background: #f6f6f6;
    cursor: not-allowed;
}

.catalog-detail-link {
    margin-top: 4px;
    padding: 5px;
    color: #777f8b;
    text-align: center;
    font-size: .76rem;
    text-decoration: none;
    transition: color .2s;
}

.catalog-detail-link:hover {
    color: #a47c35;
    text-decoration: underline;
}

/* EMPTY STATE */
.catalog-empty {
    padding: 75px 20px;
    border: 1px dashed #d9d2c5;
    border-radius: 15px;
    background: #fff;
    text-align: center;
}

.catalog-empty-icon {
    margin-bottom: 15px;
    font-size: 2.7rem;
}

.catalog-empty h2 {
    margin: 8px 0;
    color: #142b49;
    font-size: 1.5rem;
}

.catalog-empty p {
    max-width: 450px;
    margin: 0 auto 22px;
    color: #7c8490;
    line-height: 1.7;
}

/* RESPONSIVE */
@media (max-width: 1100px) {
    .catalog-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .catalog-filter {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 760px) {
    .catalog-heading {
        align-items: flex-start;
    }

    .catalog-count {
        min-width: 95px;
        padding: 12px;
    }

    .catalog-count-number {
        font-size: 1.4rem;
    }

    .catalog-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .catalog-cover {
        height: 190px;
    }

    .catalog-card-content {
        padding: 12px;
    }

    .catalog-book-title {
        font-size: .88rem;
    }

    .catalog-price-row strong {
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .catalog-heading {
        flex-direction: column;
    }

    .catalog-count {
        flex-direction: row;
        gap: 9px;
        align-items: center;
    }

    .catalog-filter {
        grid-template-columns: 1fr;
        padding: 15px;
    }

    .catalog-filter-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .catalog-result-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 5px;
    }

    .catalog-cover {
        height: 155px;
    }

    .catalog-cover-placeholder {
        padding: 12px;
    }

    .catalog-cover-placeholder strong {
        font-size: .95rem;
    }

    .catalog-cart-button {
        font-size: .69rem;
    }

    .catalog-buy-button {
        font-size: .75rem;
    }
}
</style>
@endsection
