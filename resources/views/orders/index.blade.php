
@extends('layouts.app')

@section('title', 'Pesanan Saya - BooksVy')

@section('content')
<div class="container section">

    <div class="section-header">
        <div>
            <span class="section-kicker">BOOKSVY ACCOUNT</span>
            <h1 class="section-title">Pesanan Saya</h1>
            <p class="section-subtitle">
                Lihat dan pantau seluruh pesanan buku kamu.
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($orders->isEmpty())
        <div class="empty-state">
            <h2>Belum Ada Pesanan</h2>
            <p>
                Kamu belum memiliki pesanan buku.
                Yuk, temukan buku favoritmu di BooksVy!
            </p>

            <a href="{{ route('books.index') }}" class="btn btn-primary">
                Jelajahi Buku
            </a>
        </div>
    @else

        <div class="orders-list">

            @foreach ($orders as $order)
                <article class="order-card">

                    <div class="order-card-header">
                        <div>
                            <span class="order-label">Nomor Pesanan</span>
                            <strong>{{ $order->order_code }}</strong>
                        </div>

                        <span class="order-status status-{{ strtolower($order->order_status) }}">
    @switch($order->order_status)
        @case('Pending')
            Menunggu Persetujuan
            @break
        @case('Completed')
            Selesai
            @break
        @case('Rejected')
            Ditolak
            @break
        @default
            {{ $order->order_status }}
    @endswitch
</span>
                    </div>

                    <div class="order-card-body">

                        <div class="order-info">
                            <span>Tanggal Pesanan</span>
                            <strong>
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </strong>
                        </div>

                        <div class="order-info">
                            <span>Jumlah Buku</span>
                            <strong>
                                {{ $order->items->sum('quantity') }} buku
                            </strong>
                        </div>

                        <div class="order-info">
                            <span>Metode Pembayaran</span>
                            <strong>
                                {{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}
                            </strong>
                        </div>

                        <div class="order-info">
                            <span>Status Pembayaran</span>
                            <strong>
                                {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                            </strong>
                        </div>

                    </div>

                    <div class="order-card-footer">
                        <div>
                            <span>Total Pesanan</span>
                            <strong>
                                Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
                            </strong>
                        </div>

                        <a
                            href="{{ route('orders.show', $order->id) }}"
                            class="btn btn-primary"
                        >
                            Lihat Detail
                        </a>
                    </div>

                </article>
            @endforeach

        </div>

        <div class="orders-pagination">

            {{ $orders->links() }}
        </div>

    @endif

</div>
@endsection
