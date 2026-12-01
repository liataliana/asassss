
@extends('layouts.admin')

@section('title', 'Detail Pesanan - BooksVy')
@section('page_title', 'Detail Pesanan')
@section('page_subtitle', 'Informasi lengkap transaksi pelanggan')

@section('content')
<div class="admin-order-detail">

    <div class="detail-heading">
        <div>
            <span class="detail-kicker">INFORMASI TRANSAKSI</span>
            <h2>Detail Pesanan</h2>
            <p>Informasi buku dan data pembelian pelanggan.</p>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="detail-back">
            ← Kembali ke Pesanan
        </a>
    </div>

    @if (session('success'))
        <div class="detail-alert success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="detail-alert error">{{ session('error') }}</div>
    @endif

    <div class="detail-invoice">
        <div>
            <span>Kode Pesanan</span>
            <h3>{{ $order->order_code }}</h3>
            <small>
                Dibuat pada {{ $order->created_at->format('d F Y, H:i') }}
            </small>
        </div>

        <div class="detail-status">
            <span class="detail-badge {{ strtolower($order->order_status) }}">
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

            <span class="detail-badge payment">
                Pembayaran: {{ $order->payment_status }}
            </span>
        </div>
    </div>

    {{-- AKSI ADMIN --}}
    @if ($order->order_status === 'Pending')
        <div class="approval-action">
            <div class="approval-description">
                <strong>Pesanan menunggu persetujuan</strong>
                <p>
                    Pembayaran tercatat {{ $order->payment_status }}.
                    Periksa detail pesanan sebelum menyetujui atau menolaknya.
                </p>
            </div>

            <div class="approval-buttons">
                <form
                    action="{{ route('admin.orders.approve', $order) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menyetujui pesanan ini? Statusnya akan langsung menjadi Selesai.')"
                >
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="approve-button">
                        ✓ Setujui Pesanan
                    </button>
                </form>

                <form
                    action="{{ route('admin.orders.reject', $order) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menolak pesanan ini? Stok buku akan dikembalikan.')"
                >
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="reject-button">
                        Tolak Pesanan
                    </button>
                </form>
            </div>
        </div>
    @elseif ($order->order_status === 'Completed')
        <div class="decision-info completed-info">
            ✓ Pesanan telah disetujui admin dan statusnya sudah selesai.
        </div>
    @elseif ($order->order_status === 'Rejected')
        <div class="decision-info rejected-info">
            Pesanan telah ditolak admin. Stok buku sudah dikembalikan.
            Status pembayaran di aplikasi tetap tercatat sebagai
            {{ $order->payment_status }}. Pengembalian uang tidak dilakukan
            otomatis oleh aplikasi.
        </div>
    @endif

    <div class="detail-grid">

        <section class="detail-card">
            <h3>Informasi Pelanggan</h3>

            <div class="detail-info">
                <span>Nama Pelanggan</span>
                <strong>{{ $order->user->name ?? $order->recipient_name }}</strong>
            </div>

            <div class="detail-info">
                <span>Email Akun</span>
                <strong>{{ $order->user->email ?? '-' }}</strong>
            </div>

            <div class="detail-info">
                <span>Nama Penerima</span>
                <strong>{{ $order->recipient_name }}</strong>
            </div>

            <div class="detail-info">
                <span>Nomor Telepon</span>
                <strong>{{ $order->phone }}</strong>
            </div>

            <div class="detail-info">
                <span>Alamat Pengiriman</span>
                <strong>{{ $order->shipping_address }}</strong>
            </div>
        </section>

        <section class="detail-card">
            <h3>Informasi Pembayaran</h3>

            <div class="detail-info">
                <span>Metode Pembayaran</span>
                <strong>{{ $order->payment_method }}</strong>
            </div>

            <div class="detail-info">
                <span>Status Pembayaran</span>
                <strong class="paid-text">{{ $order->payment_status }}</strong>
            </div>

            <div class="detail-info">
                <span>Status Pesanan</span>
                <strong>{{ $order->order_status }}</strong>
            </div>

            <div class="detail-info total-info">
                <span>Total Pembayaran</span>
                <strong>
                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                </strong>
            </div>
        </section>

    </div>

    <section class="detail-card detail-items">
        <div class="detail-items-heading">
            <div>
                <h3>Daftar Buku yang Dipesan</h3>
                <p>Rincian produk dalam transaksi ini.</p>
            </div>

            <span>{{ $order->items->count() }} Jenis Buku</span>
        </div>

        <div class="detail-table-wrapper">
            <table class="detail-table">
                <thead>
                    <tr>
                        <th>BUKU</th>
                        <th>HARGA</th>
                        <th>JUMLAH</th>
                        <th>SUBTOTAL</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($order->items as $item)
                        <tr>
                            <td>
                                <strong>
                                    {{ $item->book->title ?? $item->book_title }}
                                </strong>
                            </td>

                            <td>
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                            </td>

                            <td>{{ $item->quantity }} buku</td>

                            <td>
                                <strong>
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </strong>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada rincian buku.</td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="3">Total Pesanan</td>
                        <td>
                            Rp{{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

</div>

<style>
.admin-order-detail {
    color: #263750;
}

.detail-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 22px;
}

.detail-kicker {
    color: #a78043;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.8px;
}

.detail-heading h2 {
    color: #172b4d;
    font-size: 27px;
    margin: 7px 0;
}

.detail-heading p,
.detail-items-heading p {
    color: #8993a3;
    font-size: 13px;
    margin: 0;
}

.detail-back {
    text-decoration: none;
    color: #172b4d;
    border: 1px solid #e5e7eb;
    background: white;
    padding: 11px 16px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
}

.detail-invoice,
.detail-card {
    background: white;
    border: 1px solid #eae8e2;
    border-radius: 13px;
}

.detail-invoice {
    padding: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 20px;
}

.detail-invoice span {
    color: #8791a1;
    font-size: 12px;
}

.detail-invoice h3 {
    color: #172b4d;
    margin: 7px 0;
    font-size: 21px;
}

.detail-invoice small {
    color: #929bab;
}

.detail-status {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.detail-badge {
    background: #fff3dc;
    color: #9a701f;
    padding: 8px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
}

.detail-badge.payment {
    background: #e5f6eb;
    color: #2d8050;
}

.detail-badge.completed {
    background: #e5f6eb;
    color: #2d8050;
}

.detail-badge.rejected {
    background: #ffebeb;
    color: #b64c4c;
}

.approval-action {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 22px;
    margin-bottom: 20px;
    background: #f7f8fb;
    border: 1px solid #e4e9f1;
    border-radius: 13px;
}

.approval-description strong {
    display: block;
    color: #172b4d;
    font-size: 14px;
}

.approval-description p {
    margin: 6px 0 0;
    color: #8490a2;
    font-size: 12px;
    line-height: 1.6;
}

.approval-buttons {
    display: flex;
    gap: 9px;
    flex-shrink: 0;
}

.approve-button,
.reject-button {
    padding: 12px 16px;
    border: 0;
    border-radius: 8px;
    color: white;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.approve-button {
    background: #24784c;
}

.approve-button:hover {
    background: #1c633e;
}

.reject-button {
    background: #b84c4c;
}

.reject-button:hover {
    background: #963b3b;
}

.decision-info {
    padding: 16px 19px;
    margin-bottom: 20px;
    border-radius: 10px;
    font-size: 13px;
    line-height: 1.7;
}

.completed-info {
    background: #e9f7ef;
    color: #267348;
}

.rejected-info {
    background: #ffefef;
    color: #a33e38;
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.detail-card {
    padding: 22px;
}

.detail-card h3 {
    color: #172b4d;
    font-size: 16px;
    margin: 0 0 20px;
}

.detail-info {
    padding: 12px 0;
    border-bottom: 1px solid #f0f1f3;
}

.detail-info:last-child {
    border-bottom: 0;
}

.detail-info span,
.detail-info strong {
    display: block;
}

.detail-info span {
    color: #929bab;
    font-size: 11px;
    margin-bottom: 6px;
}

.detail-info strong {
    color: #35445b;
    font-size: 13px;
    overflow-wrap: anywhere;
}

.paid-text {
    color: #267348 !important;
}

.total-info strong {
    color: #a78043;
    font-size: 20px;
}

.detail-items {
    padding: 0;
    overflow: hidden;
}

.detail-items-heading {
    padding: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.detail-items-heading h3 {
    margin: 0 0 6px;
}

.detail-items-heading > span {
    color: #a78043;
    font-size: 12px;
    font-weight: 700;
}

.detail-table-wrapper {
    overflow-x: auto;
}

.detail-table {
    width: 100%;
    min-width: 550px;
    border-collapse: collapse;
    text-align: left;
}

.detail-table th {
    background: #f7f8fa;
    color: #818c9d;
    font-size: 10px;
    padding: 14px 20px;
}

.detail-table td {
    padding: 17px 20px;
    border-bottom: 1px solid #f0f1f3;
    color: #59677c;
    font-size: 12px;
}

.detail-table td strong {
    color: #263750;
}

.detail-table tfoot td {
    background: #f8f9fb;
    color: #172b4d;
    font-weight: 800;
}

.detail-alert {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 18px;
    font-size: 13px;
}

.detail-alert.success {
    background: #e9f7ef;
    color: #267348;
}

.detail-alert.error {
    background: #fff0ef;
    color: #a33e38;
}

@media(max-width: 750px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }

    .detail-heading,
    .detail-invoice {
        align-items: flex-start;
        flex-direction: column;
    }

    .approval-action {
        align-items: flex-start;
        flex-direction: column;
    }

    .approval-buttons {
        width: 100%;
        flex-wrap: wrap;
    }
}

@media(max-width: 480px) {
    .approval-buttons form {
        flex: 1;
    }

    .approve-button,
    .reject-button {
        width: 100%;
    }
}
</style>
@endsection
