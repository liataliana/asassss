
@extends('layouts.app')

@section('title', 'Pesanan Berhasil — BooksVy')

@section('content')
<section class="section">
    <div class="container">

        <div style="max-width:760px; margin:20px auto;">

            {{-- SUCCESS HEADER --}}
            <div style="text-align:center; padding:35px 20px 30px;">
                <div style="width:76px; height:76px; margin:0 auto 20px; border-radius:50%; background:#e8f5ec; display:flex; align-items:center; justify-content:center;">
                    <span style="font-size:38px; color:#26834a;">✓</span>
                </div>

                <span class="section-kicker">ORDER CONFIRMED</span>

                <h1 style="font-family:'Playfair Display',serif; color:var(--navy-900); font-size:2.2rem; margin:12px 0;">
                    Pesanan Berhasil!
                </h1>

                <p style="color:var(--ink-500); line-height:1.8;">
                    Pesanan kamu berhasil dibuat dan sedang diproses oleh tim BooksVy.
                    Kamu bisa memantau status pengiriman melalui halaman detail pesanan.
                </p>
            </div>

            {{-- ORDER CODE --}}
            <div class="card" style="padding:25px; text-align:center; margin-bottom:20px;">
                <span style="font-size:0.85rem; color:var(--ink-500);">
                    Kode Pesanan
                </span>

                <h2 style="font-size:1.5rem; color:#a47c35; margin:8px 0;">
                    {{ $order->order_code }}
                </h2>

                <span style="font-size:0.82rem; color:var(--ink-500);">
                    Simpan kode ini untuk melihat detail pesanan.
                </span>
            </div>

            {{-- ORDER DETAILS --}}
            <div class="card" style="padding:25px; margin-bottom:20px;">
                <h2 style="font-size:1.15rem; color:var(--navy-900); margin-bottom:20px;">
                    Detail Pesanan
                </h2>

                <div style="display:grid; gap:14px;">

                    @foreach ($order->items as $item)
                        <div style="display:flex; justify-content:space-between; gap:15px; padding-bottom:13px; border-bottom:1px solid #eee;">
                            <div>
                                <strong style="display:block; color:var(--navy-900);">
                                    {{ $item->book_title }}
                                </strong>
                                <span style="font-size:0.84rem; color:var(--ink-500);">
                                    {{ $item->quantity }} × Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <strong style="white-space:nowrap;">
                                Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endforeach

                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
                    <strong style="color:var(--navy-900);">Total Pembayaran</strong>
                    <strong style="font-size:1.3rem; color:#a47c35;">
                        Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
                    </strong>
                </div>
            </div>

            {{-- SHIPPING INFORMATION --}}
            <div class="card" style="padding:25px; margin-bottom:20px;">
                <h2 style="font-size:1.15rem; color:var(--navy-900); margin-bottom:18px;">
                    Informasi Pengiriman
                </h2>

                <div style="display:grid; gap:15px;">

                    <div>
                        <span style="font-size:0.82rem; color:var(--ink-500);">Nama Penerima</span>
                        <strong style="display:block; margin-top:4px;">
                            {{ $order->recipient_name }}
                        </strong>
                    </div>

                    <div>
                        <span style="font-size:0.82rem; color:var(--ink-500);">Nomor Telepon</span>
                        <strong style="display:block; margin-top:4px;">
                            {{ $order->phone }}
                        </strong>
                    </div>

                    <div>
                        <span style="font-size:0.82rem; color:var(--ink-500);">Alamat Pengiriman</span>
                        <strong style="display:block; margin-top:4px; line-height:1.7;">
                            {{ $order->shipping_address }}
                        </strong>
                    </div>

                </div>
            </div>

            {{-- PAYMENT AND STATUS --}}
            <div class="card" style="padding:25px; margin-bottom:25px;">
                <h2 style="font-size:1.15rem; color:var(--navy-900); margin-bottom:18px;">
                    Informasi Pembayaran
                </h2>

                <div style="display:flex; justify-content:space-between; gap:15px; margin-bottom:14px;">
                    <span style="color:var(--ink-500);">Metode Pembayaran</span>
                    <strong>{{ $order->payment_method }}</strong>
                </div>

                <div style="display:flex; justify-content:space-between; gap:15px; margin-bottom:14px;">
                    <span style="color:var(--ink-500);">Status Pembayaran</span>
                    <span class="badge badge-warning">
                        {{ $order->payment_status }}
                    </span>
                </div>

                <div style="display:flex; justify-content:space-between; gap:15px;">
                    <span style="color:var(--ink-500);">Status Pesanan</span>
                    <span class="badge badge-warning">
                        {{ $order->order_status }}
                    </span>
                </div>
            </div>

            {{-- ACTIONS --}}
            <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center;">
                <a href="{{ route('orders.show', $order) }}" class="btn btn-primary">
                    Lihat Detail Pesanan
                </a>

                <a href="{{ route('books.index') }}" class="btn btn-outline">
                    Belanja Lagi
                </a>
            </div>

        </div>
    </div>
</section>
@endsection
