@extends('layouts.app')

@section('title', 'Detail Pesanan - BooksVy')

@section('content')
<section class="section">
    <div class="container order-detail-page">

        <div class="order-heading">
            <div>
                <span class="section-kicker">BOOKSVY ACCOUNT</span>
                <h1 class="section-title">Detail Pesanan</h1>
                <p class="section-subtitle">
                    Lihat informasi dan status pesanan buku kamu.
                </p>
            </div>

            <a href="{{ route('orders.index') }}" class="back-link">
                ← Kembali
            </a>
        </div>

        @if (session('success'))
            <div class="notice success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="notice error">{{ session('error') }}</div>
        @endif

        <div class="order-panel">
            <div class="invoice-heading">
                <div>
                    <span class="muted">Kode Pesanan</span>
                    <h2>{{ $order->order_code }}</h2>
                    <small>{{ $order->created_at->format('d F Y, H:i') }}</small>
                </div>

                <span class="status-pill status-{{ strtolower($order->order_status) }}">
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

            @if ($order->order_status === 'Pending')
                <div class="status-message waiting-box">
                    <strong>Pesanan sedang menunggu persetujuan admin.</strong>
                    <p>
                        Pembayaran kamu sudah tercatat. Admin akan memeriksa
                        pesanan sebelum mengubah statusnya menjadi selesai.
                    </p>
                </div>
            @elseif ($order->order_status === 'Completed')
                <div class="status-message completed-box">
                    <strong>✓ Pesanan berhasil disetujui!</strong>
                    <p>
                        Pesanan kamu sudah disetujui admin dan berstatus selesai.
                        Terima kasih telah berbelanja di BooksVy!
                    </p>
                </div>
            @elseif ($order->order_status === 'Rejected')
                <div class="status-message rejected-box">
                    <strong>Pesanan ditolak admin.</strong>
                    <p>
                        Pesanan ini tidak dapat diproses lebih lanjut.
                        Silakan hubungi admin jika kamu membutuhkan informasi
                        mengenai pesanan atau pengembalian pembayaran.
                    </p>
                </div>
            @endif
        </div>

        <div class="order-columns">

            <div class="order-panel">
                <h3>Buku yang Dipesan</h3>

                @foreach ($order->items as $item)
                    <div class="book-row">
                        <div>
                            <strong>{{ $item->book_title }}</strong>
                            <small>
                                {{ $item->quantity }} ×
                                Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                            </small>
                        </div>

                        <strong>
                            Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                        </strong>
                    </div>
                @endforeach

                <div class="total-row">
                    <span>Total Pesanan</span>
                    <strong>
                        Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
                    </strong>
                </div>
            </div>

            <div class="order-panel">
                <h3>Informasi Penerima</h3>

                <div class="info-row">
                    <span>Nama Penerima</span>
                    <strong>{{ $order->recipient_name }}</strong>
                </div>

                <div class="info-row">
                    <span>Nomor Telepon</span>
                    <strong>{{ $order->phone }}</strong>
                </div>

                <div class="info-row">
                    <span>Alamat</span>
                    <strong>{{ $order->shipping_address }}</strong>
                </div>

                <h3 class="payment-heading">Informasi Pembayaran</h3>

                <div class="info-row">
                    <span>Metode Pembayaran</span>
                    <strong>{{ $order->payment_method }}</strong>
                </div>

                <div class="info-row">
                    <span>Status Pembayaran</span>
                    <strong class="payment-status">
                        {{ $order->payment_status }}
                    </strong>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
.order-detail-page {
    color: #25334b;
}

.order-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.back-link {
    text-decoration: none;
    color: #172b4d;
    border: 1px solid #e5e7eb;
    padding: 11px 16px;
    border-radius: 9px;
    font-size: 13px;
}

.order-panel {
    background: #fff;
    border: 1px solid #ece9e2;
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 20px;
}

.invoice-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.muted,
.invoice-heading small {
    color: #8993a3;
    font-size: 12px;
}

.invoice-heading h2 {
    color: #172b4d;
    margin: 7px 0;
    font-size: 22px;
}

.status-pill {
    padding: 9px 13px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
}

.status-pending {
    background: #fff3dc;
    color: #a47421;
}

.status-completed {
    background: #e5f6eb;
    color: #2d8050;
}

.status-rejected {
    background: #ffebeb;
    color: #b64c4c;
}

.status-message {
    margin-top: 25px;
    padding: 18px;
    border-radius: 10px;
    font-size: 13px;
    line-height: 1.7;
}

.status-message p {
    margin: 5px 0 0;
}

.waiting-box {
    background: #fff8e9;
    color: #88631f;
}

.completed-box {
    background: #e9f7ef;
    color: #267348;
}

.rejected-box {
    background: #ffefef;
    color: #a33e38;
}

.order-columns {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 20px;
}

.order-panel h3 {
    color: #172b4d;
    font-size: 16px;
    margin: 0 0 18px;
}

.book-row,
.total-row,
.info-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #f0f1f3;
    font-size: 12px;
}

.book-row strong,
.info-row strong {
    color: #35445b;
}

.book-row small,
.info-row span {
    display: block;
    color: #929bab;
    margin-top: 5px;
}

.total-row {
    border: 0;
    margin-top: 8px;
    color: #172b4d;
    font-weight: 800;
}

.total-row strong {
    color: #a78043;
}

.payment-heading {
    margin-top: 25px !important;
}

.payment-status {
    color: #267348 !important;
}

.notice {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 18px;
    font-size: 13px;
}

.notice.success {
    background: #e9f7ef;
    color: #267348;
}

.notice.error {
    background: #fff0ef;
    color: #a33e38;
}

@media(max-width: 750px) {
    .order-columns {
        grid-template-columns: 1fr;
    }

    .order-heading,
    .invoice-heading {
        align-items: flex-start;
    }

    .invoice-heading {
        flex-direction: column;
    }
}

@media(max-width: 480px) {
    .order-heading {
        flex-direction: column;
    }

    .order-panel {
        padding: 17px;
    }
}
</style>
@endsection