@props(['book'])

<article class="book-card">
    <a href="{{ route('books.show', $book) }}" class="book-cover-wrap" aria-label="{{ $book->title }}">
        <x-book-cover :book="$book" />
    </a>

    <div class="book-card-body">
        <a href="{{ route('books.index', ['category' => $book->category_id]) }}" class="book-category-tag">
            {{ $book->category?->name ?? 'Umum' }}
        </a>

        <a href="{{ route('books.show', $book) }}">
            <h3 class="book-card-title">{{ $book->title }}</h3>
        </a>

        <p class="book-card-author">{{ $book->author }}</p>

        <div class="book-card-footer">
            <div>
                <div class="book-price">Rp {{ number_format((float) $book->price, 0, ',', '.') }}</div>
                @if ($book->stock > 5)
                    <span class="book-stock-pill stock-ok">Stok {{ $book->stock }}</span>
                @elseif ($book->stock > 0)
                    <span class="book-stock-pill stock-low">Sisa {{ $book->stock }}</span>
                @else
                    <span class="book-stock-pill stock-empty">Habis</span>
                @endif
            </div>

            @if ($book->stock > 0)
                <form action="{{ route('cart.add', $book) }}" method="POST">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-primary btn-sm" title="Tambah ke Keranjang">
                        + Keranjang
                    </button>
                </form>
            @else
                <button type="button" class="btn btn-outline btn-sm" disabled>Habis</button>
            @endif
        </div>
    </div>
</article>
