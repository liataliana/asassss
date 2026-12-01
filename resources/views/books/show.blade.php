
@extends('layouts.app')

@section('title', $book->title . ' — BooksVy')

@section('content')
<section class="section">
    <div class="container">

        <div style="margin-bottom:1.5rem;">
            <a href="{{ route('books.index') }}"
               style="color:var(--navy-700); font-weight:600;">
                ← Kembali ke Katalog
            </a>
        </div>

        <div class="book-detail-grid">

            {{-- COVER BUKU --}}
            <div class="book-detail-cover">

                @if($book->cover_image)
                    <img
                        src="{{ asset('storage/' . $book->cover_image) }}"
                        alt="{{ $book->title }}"
                        style="width:100%; height:100%; object-fit:cover;">
                @else
                    <div class="book-cover-placeholder">
                        <span class="book-cover-badge">BooksVy Collection</span>
                        <span class="book-cover-title">
                            {{ $book->title }}
                        </span>
                        <span class="book-cover-author">
                            {{ $book->author }}
                        </span>
                    </div>
                @endif

            </div>

            {{-- INFORMASI BUKU --}}
            <div>

                <span class="book-category-tag">
                    {{ $book->category->name ?? 'Umum' }}
                </span>

                <h1 class="font-serif"
                    style="font-size:clamp(1.8rem,4vw,2.6rem);
                           color:var(--navy-900);
                           line-height:1.2;
                           margin:0.5rem 0;">
                    {{ $book->title }}
                </h1>

                <p style="color:var(--ink-500);">
                    Ditulis oleh
                    <strong style="color:var(--ink-700);">
                        {{ $book->author }}
                    </strong>
                </p>

                <h2 style="color:var(--navy-900);
                           font-size:1.8rem;
                           margin:1.5rem 0;">
                    Rp{{ number_format($book->price, 0, ',', '.') }}
                </h2>

                <div class="book-meta-grid">
                    <div>
                        <small style="color:var(--ink-500);">Kategori</small>
                        <strong style="display:block;">
                            {{ $book->category->name ?? 'Umum' }}
                        </strong>
                    </div>

                    <div>
                        <small style="color:var(--ink-500);">Stok</small>
                        <strong style="display:block;">
                            {{ $book->stock }} Buku
                        </strong>
                    </div>
                </div>

                <h3 style="color:var(--navy-900);">
                    Deskripsi Buku
                </h3>

                <p style="color:var(--ink-700);
                          line-height:1.9;
                          white-space:pre-line;">
                    {{ $book->description ?: 'Belum ada deskripsi untuk buku ini.' }}
                </p>

                {{-- TAMBAH KE KERANJANG --}}
                @auth
                    @if($book->stock > 0)
                        <form action="{{ route('cart.add', $book) }}"
                              method="POST"
                              style="margin-top:1.5rem;">
                            @csrf

                            <div class="form-group">
                                <label class="form-label">
                                    Jumlah Buku
                                </label>

                                <input
                                    type="number"
                                    name="quantity"
                                    class="form-control"
                                    value="1"
                                    min="1"
                                    max="{{ $book->stock }}"
                                    required
                                    style="max-width:120px;">
                            </div>

                            <button type="submit"
                                    class="btn btn-primary btn-lg">
                                + Tambahkan ke Keranjang
                            </button>
                        </form>
                    @else
                        <button class="btn btn-outline btn-lg" disabled>
                            Stok Habis
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="btn btn-primary btn-lg"
                       style="margin-top:1.5rem;">
                        Masuk untuk Membeli
                    </a>
                @endauth

            </div>

        </div>

        {{-- BUKU TERKAIT --}}
        @if($relatedBooks->count() > 0)
            <div style="margin-top:4rem;">

                <div class="section-header">
                    <div>
                        <span class="section-kicker">Pilihan Lain</span>
                        <h2 class="section-title">Buku Terkait</h2>
                    </div>
                </div>

                <div class="book-grid">
                    @foreach($relatedBooks as $related)
                        <article class="book-card">

                            <a href="{{ route('books.show', $related) }}"
                               class="book-cover-wrap">

                                @if($related->cover_image)
                                    <img
                                        src="{{ asset('storage/' . $related->cover_image) }}"
                                        alt="{{ $related->title }}"
                                        class="book-cover-img">
                                @else
                                    <div class="book-cover-placeholder">
                                        <span class="book-cover-badge">
                                            BooksVy
                                        </span>
                                        <span class="book-cover-title">
                                            {{ $related->title }}
                                        </span>
                                        <span class="book-cover-author">
                                            {{ $related->author }}
                                        </span>
                                    </div>
                                @endif

                            </a>

                            <div class="book-card-body">
                                <h3 class="book-card-title">
                                    {{ $related->title }}
                                </h3>

                                <p class="book-card-author">
                                    {{ $related->author }}
                                </p>

                                <div class="book-price">
                                    Rp{{ number_format($related->price, 0, ',', '.') }}
                                </div>
                            </div>

                        </article>
                    @endforeach
                </div>

            </div>
        @endif

    </div>
</section>
@endsection
