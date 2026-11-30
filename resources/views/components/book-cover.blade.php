@props(['book', 'class' => 'book-cover-img'])

@if ($book->cover_image)
    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Sampul {{ $book->title }}" class="{{ $class }}">
@else
    <div class="book-cover-placeholder">
        <span class="book-cover-badge">{{ $book->category?->name ?? 'BooksVy' }}</span>
        <div class="book-cover-title">{{ $book->title }}</div>
        <div class="book-cover-author">{{ $book->author }}</div>
    </div>
@endif
