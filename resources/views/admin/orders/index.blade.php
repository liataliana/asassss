
@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - BooksVy')
@section('page_title', 'Manajemen Pesanan')
@section('page_subtitle', 'Kelola transaksi dan pesanan pelanggan BooksVy')

@section('content')
<div class="order-management">

    <div class="order-page-heading">
        <div>
            <span class="order-eyebrow">TRANSAKSI TOKO</span>
            <h2>Daftar Pesanan</h2>
            <p>Pantau dan kelola seluruh pesanan pelanggan.</p>
        </div>
        <div class="order-total">
            <span>Total ditemukan</span>
            <strong>{{ $orders->total() }} Pesanan</strong>
        </div>
    </div>

    @if (session('success'))
        <div class="order-alert success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="order-alert error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="order-alert error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="order-filter-card">
        <form action="{{ route('admin.orders.index') }}" method="GET">
            <div class="order-filter-grid">
                <div class="order-filter-search">
                    <label for="q">Cari Pesanan</label>
                    <input
                        type="text"
                        id="q"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Kode pesanan, nama, atau email..."
                    >
                </div>

                <div>
                    <label for="order_status">Status Pesanan</label>
                    <select name="order_status" id="order_status">
                        <option value="">Semua Status</option>
                        @foreach (['Pending', 'Completed', 'Rejected'] as $status)
    <option value="{{ $status }}" @selected($orderStatus === $status)>
        {{ $status }}
    </option>
@endforeach
                    </select>
                </div>

                <div>
                    <label for="payment_status">Status Pembayaran</label>
                    <select name="payment_status" id="payment_status">
                        <option value="">Semua Pembayaran</option>
                        <option value="Paid" @selected($paymentStatus === 'Paid')> Paid </option>
                    </select>
                </div>

                <div class="order-filter-actions">
                    <button type="submit" class="order-btn-primary">Terapkan</button>
                    <a href="{{ route('admin.orders.index') }}" class="order-btn-reset">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="order-table-card">
        <div class="order-table-heading">
            <div>
                <h3>Semua Transaksi</h3>
                <p>Daftar pesanan yang masuk ke toko BooksVy</p>
            </div>
            <span class="order-result-count">
                {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }}
                dari {{ $orders->total() }}
            </span>
        </div>

        <div class="order-table-wrapper">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>KODE PESANAN</th>
                        <th>PELANGGAN</th>
                        <th>TANGGAL</th>
                        <th>JUMLAH ITEM</th>
                        <th>TOTAL</th>
                        <th>STATUS PESANAN</th>
                        <th>PEMBAYARAN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <strong class="order-code">
                                    {{ $order->order_code }}
                                </strong>
                            </td>

                            <td>
                                <div class="order-customer">
                                    <strong>{{ $order->user->name ?? $order->recipient_name }}</strong>
                                    <small>{{ $order->user->email ?? $order->phone }}</small>
                                </div>
                            </td>

                            <td>
                                <div class="order-date">
                                    {{ $order->created_at->format('d M Y') }}
                                    <small>{{ $order->created_at->format('H:i') }}</small>
                                </div>
                            </td>

                            <td>{{ $order->items_count }} item</td>

                            <td>
                                <strong class="order-price">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                <span class="order-status status-{{ strtolower($order->order_status) }}">
                                    {{ $order->order_status }}
                                </span>
                            </td>

                            <td>
                                <span class="payment-status payment-{{ strtolower($order->payment_status) }}">
                                    {{ $order->payment_status }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="order-detail-btn">
                                    Detail →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="order-empty">
                                    <div>📦</div>
                                    <h3>Pesanan tidak ditemukan</h3>
                                    <p>Coba ubah kata kunci atau filter pencarian.</p>
                                    <a href="{{ route('admin.orders.index') }}">Lihat semua pesanan</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="order-pagination">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>

<style>
.order-management { color: #25334b; }
.order-page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}
.order-eyebrow {
    color: #a78043;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}
.order-page-heading h2 {
    margin: 8px 0;
    color: #172b4d;
    font-size: 28px;
}
.order-page-heading p {
    margin: 0;
    color: #8490a2;
    font-size: 14px;
}
.order-total {
    background: #fff;
    border: 1px solid #e9e5dd;
    padding: 13px 20px;
    border-radius: 12px;
}
.order-total span, .order-total strong { display: block; }
.order-total span { color: #8790a0; font-size: 12px; }
.order-total strong { margin-top: 5px; color: #172b4d; }
.order-alert {
    padding: 14px 17px;
    border-radius: 10px;
    margin-bottom: 18px;
    font-size: 13px;
}
.order-alert.success { background: #e9f7ef; color: #267348; }
.order-alert.error { background: #fff0ef; color: #a33e38; }
.order-filter-card, .order-table-card {
    background: #fff;
    border: 1px solid #ece9e2;
    border-radius: 14px;
    margin-bottom: 22px;
}
.order-filter-card { padding: 22px; }
.order-filter-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    align-items: end;
    gap: 15px;
}
.order-filter-grid label {
    display: block;
    margin-bottom: 8px;
    font-size: 12px;
    font-weight: 700;
    color: #59677c;
}
.order-filter-grid input, .order-filter-grid select {
    width: 100%;
    height: 43px;
    padding: 0 12px;
    border: 1px solid #e4e6eb;
    border-radius: 8px;
    outline: none;
    background: #fff;
    color: #263750;
    font: inherit;
    font-size: 12px;
}
.order-filter-grid input:focus, .order-filter-grid select:focus {
    border-color: #a78043;
}
.order-filter-actions {
    display: flex;
    gap: 8px;
}
.order-btn-primary, .order-btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 43px;
    padding: 0 15px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
}
.order-btn-primary {
    border: 0;
    background: #172b4d;
    color: #fff;
}
.order-btn-reset {
    border: 1px solid #e2e4e8;
    color: #647187;
}
.order-table-card { overflow: hidden; }
.order-table-heading {
    padding: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}
.order-table-heading h3 {
    margin: 0 0 5px;
    color: #172b4d;
    font-size: 17px;
}
.order-table-heading p {
    margin: 0;
    color: #929bab;
    font-size: 12px;
}
.order-result-count {
    color: #8490a2;
    font-size: 12px;
}
.order-table-wrapper { overflow-x: auto; }
.order-table {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse;
    text-align: left;
}
.order-table th {
    padding: 14px 17px;
    background: #f7f8fa;
    color: #7c8799;
    font-size: 10px;
    letter-spacing: .6px;
    white-space: nowrap;
}
.order-table td {
    padding: 17px;
    border-bottom: 1px solid #f0f1f3;
    font-size: 12px;
    color: #59677c;
    vertical-align: middle;
}
.order-table tbody tr:hover { background: #fcfcfd; }
.order-code { color: #172b4d; white-space: nowrap; }
.order-customer strong, .order-customer small,
.order-date small { display: block; }
.order-customer strong { color: #34435a; }
.order-customer small, .order-date small {
    margin-top: 5px;
    color: #929bab;
    font-size: 11px;
}
.order-price { color: #172b4d; white-space: nowrap; }
.order-status, .payment-status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}
.status-pending {
    background: #fff3dc;
    color: #a47421;
}

.status-completed,
.payment-paid {
    background: #e5f6eb;
    color: #2d8050;
}

.status-rejected {
    background: #ffebeb;
    color: #b64c4c;
}
.order-detail-btn {
    display: inline-block;
    padding: 8px 11px;
    border-radius: 7px;
    background: #172b4d;
    color: white;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}
.order-detail-btn:hover { background: #263f67; }
.order-empty {
    text-align: center;
    padding: 55px 15px;
}
.order-empty div { font-size: 35px; }
.order-empty h3 { color: #172b4d; margin: 12px 0 6px; }
.order-empty p { color: #929bab; font-size: 13px; }
.order-empty a { color: #a78043; font-size: 13px; }
.order-pagination { padding: 20px; }
@media(max-width: 1000px) {
    .order-filter-grid { grid-template-columns: 1fr 1fr; }
}
@media(max-width: 600px) {
    .order-page-heading { align-items: flex-start; flex-direction: column; }
    .order-filter-grid { grid-template-columns: 1fr; }
    .order-filter-actions { width: 100%; }
    .order-btn-primary, .order-btn-reset { flex: 1; }
}
</style>
@endsection
