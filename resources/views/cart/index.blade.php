
@extends('layouts.app')

@section('title', 'Keranjang Belanja - BooksVy')

@section('content')
<div class="container section">

    <div class="section-header">
        <div>
            <span class="section-kicker">BOOKSVY SHOPPING</span>
            <h1 class="section-title">Keranjang Belanja</h1>
            <p class="section-subtitle">
                Periksa kembali buku yang ingin kamu beli.
            </p>
        </div>
    </div>

    @if ($items->isEmpty())
        <div class="empty-state">
            <h2>Keranjang Kamu Masih Kosong</h2>
            <p>Yuk, temukan buku menarik dan tambahkan ke keranjang!</p>
            <a href="{{ route('books.index') }}" class="btn btn-primary">
                Jelajahi Buku
            </a>
        </div>
    @else
        <div class="cart-layout">

            <div class="cart-items">
                @foreach ($items as $item)
                    @php
                        $book = $item->book;
                    @endphp

                    @if ($book)
                        <div class="cart-item">
                            <div class="cart-item-image">
                                @if ($book->cover_image)
                                    <img
                                        src="{{ asset('storage/' . $book->cover_image) }}"
                                        alt="{{ $book->title }}"
                                    >
                                @else
                                    <div class="cart-no-image">
                                        Tidak ada sampul
                                    </div>
                                @endif
                            </div>

                            <div class="cart-item-info">
                                <h3>{{ $book->title }}</h3>
                                <p>{{ $book->author }}</p>

                                @if ($book->category)
                                    <span>{{ $book->category->name }}</span>
                                @endif

                                <strong>
                                    Rp{{ number_format($book->price, 0, ',', '.') }}
                                </strong>

                                <small>
                                    Stok tersedia: {{ $book->stock }}
                                </small>
                            </div>

                            <div class="cart-item-actions">
                                <form
                                    action="{{ route('cart.items.update', $item->id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <label for="quantity-{{ $item->id }}">
                                        Jumlah
                                    </label>

                                    <input
                                        type="number"
                                        id="quantity-{{ $item->id }}"
                                        name="quantity"
                                        value="{{ $item->quantity }}"
                                        min="1"
                                        max="{{ $book->stock }}"
                                        class="form-control"
                                        required
                                    >

                                    <button type="submit" class="btn btn-outline">
                                        Perbarui
                                    </button>
                                </form>

                                <form
                                    action="{{ route('cart.items.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus buku ini dari keranjang?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                            <div class="cart-item-subtotal">
                                <small>Subtotal</small>
                                <strong>
                                    Rp{{ number_format($book->price * $item->quantity, 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <aside class="cart-summary">
                <h2>Ringkasan Belanja</h2>

                <div>
                    <span>Total Buku</span>
                    <strong>{{ $totalQuantity }} buku</strong>
                </div>

                <div>
                    <span>Total Harga</span>
                    <strong class="cart-total">
                        Rp{{ number_format($totalPrice, 0, ',', '.') }}
                    </strong>
                </div>

                <p>
                    Total harga belum termasuk biaya pengiriman.
                </p>

                <a href="{{ route('books.index') }}" class="btn btn-outline">
                    Lanjut Belanja
                </a>
                
                <a href="{{ route('checkout.index') }}" class="btn btn-primary">
                    Lanjut ke Checkout →
                </a>
            </aside>

        </div>
    @endif

</div>
@endsection
