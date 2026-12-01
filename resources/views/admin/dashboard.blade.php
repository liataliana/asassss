
@extends('layouts.admin')

@section('title', 'Dashboard Admin - BooksVy')

@section('content')
<div class="admin-dashboard">

    <div class="admin-welcome">
        <div>
            <span class="admin-eyebrow">BOOKSVY ADMINISTRATION</span>
            <h1>Dashboard</h1>
            <p>Selamat datang, {{ auth()->user()->name }}. Kelola toko buku BooksVy dari sini.</p>
        </div>
        <div class="admin-date">{{ now()->format('d F Y') }}</div>
    </div>

    <div class="admin-stats">
        @php
            $cards = [
                ['label' => 'Total Buku', 'value' => $stats['total_books'], 'icon' => '📚'],
                ['label' => 'Total Stok', 'value' => $stats['total_stock'], 'icon' => '📦'],
                ['label' => 'Kategori', 'value' => $stats['total_categories'], 'icon' => '🏷️'],
                ['label' => 'Pelanggan', 'value' => $stats['total_users'], 'icon' => '👥'],
                ['label' => 'Total Pesanan', 'value' => $stats['total_orders'], 'icon' => '🛍️'],
                ['label' => 'Pesanan Pending', 'value' => $stats['pending_orders'], 'icon' => '⏳'],
            ];
        @endphp

        @foreach ($cards as $card)
            <div class="admin-stat-card">
                <div class="admin-stat-icon">{{ $card['icon'] }}</div>
                <div>
                    <p>{{ $card['label'] }}</p>
                    <h2>{{ number_format($card['value']) }}</h2>
                </div>
            </div>
        @endforeach
    </div>

    <div class="admin-revenue-grid">
        <div class="admin-revenue-card">
            <span>Revenue Terbayar</span>
            <h2>Rp{{ number_format($stats['paid_revenue'], 0, ',', '.') }}</h2>
            <small>Total pesanan yang sudah dibayar</small>
        </div>
        <div class="admin-revenue-card">
            <span>Potensi Pendapatan</span>
            <h2>Rp{{ number_format($stats['potential_revenue'], 0, ',', '.') }}</h2>
            <small>Total pesanan selain yang dibatalkan</small>
        </div>
        <div class="admin-revenue-card">
            <span>Pesan Belum Dibaca</span>
            <h2>{{ number_format($stats['unread_messages']) }}</h2>
            <small>Pesan dari pelanggan</small>
        </div>
    </div>

    <div class="admin-content-grid">

        <section class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Pesanan Terbaru</h2>
                    <p>Aktivitas transaksi pelanggan</p>
                </div>
                <a href="{{ route('admin.orders.index') }}">Lihat semua →</a>
            </div>

            @forelse ($recentOrders as $order)
                <div class="admin-order-row">
                    <div>
                        <strong>{{ $order->order_code }}</strong>
                        <p>{{ $order->user->name ?? $order->recipient_name }}</p>
                        <small>{{ $order->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                    <div class="admin-order-info">
                        <strong>Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong>
                        <span class="admin-status">{{ $order->order_status }}</span>
                    </div>
                </div>
            @empty
                <div class="admin-empty">Belum ada pesanan.</div>
            @endforelse
        </section>

        <section class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Stok Menipis</h2>
                    <p>Buku dengan stok 5 atau kurang</p>
                </div>
                <a href="{{ route('admin.books.index') }}">Kelola buku →</a>
            </div>

            @forelse ($lowStockBooks as $book)
                <div class="admin-stock-row">
                    <div>
                        <strong>{{ $book->title }}</strong>
                        <p>{{ $book->category->name ?? 'Tanpa kategori' }}</p>
                    </div>
                    <span class="admin-stock-number">{{ $book->stock }} stok</span>
                </div>
            @empty
                <div class="admin-empty">Semua stok buku masih aman.</div>
            @endforelse
        </section>

    </div>

</div>

<style>
.admin-dashboard { color: #25334b; }
.admin-welcome {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 28px;
}
.admin-eyebrow {
    color: #a78043;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
}
.admin-welcome h1 {
    margin: 8px 0;
    font-size: 32px;
    color: #172b4d;
}
.admin-welcome p { margin: 0; color: #788398; }
.admin-date {
    background: #fff;
    border: 1px solid #e9e5dd;
    padding: 12px 18px;
    border-radius: 10px;
    color: #68758a;
}
.admin-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
}
.admin-stat-card {
    display: flex;
    align-items: center;
    gap: 15px;
    background: #fff;
    border: 1px solid #ece9e2;
    border-radius: 13px;
    padding: 21px;
}
.admin-stat-icon { font-size: 28px; }
.admin-stat-card p { margin: 0 0 7px; color: #7b8494; font-size: 13px; }
.admin-stat-card h2 { margin: 0; font-size: 25px; color: #172b4d; }
.admin-revenue-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 25px;
}
.admin-revenue-card {
    padding: 22px;
    background: #172b4d;
    border-radius: 13px;
    color: white;
}
.admin-revenue-card span { color: #d6c5a6; font-size: 13px; }
.admin-revenue-card h2 { font-size: 22px; margin: 12px 0 8px; }
.admin-revenue-card small { color: #c3ccda; }
.admin-content-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 20px;
}
.admin-panel {
    background: #fff;
    border: 1px solid #ece9e2;
    border-radius: 14px;
    padding: 23px;
    min-width: 0;
}
.admin-panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}
.admin-panel-heading h2 { margin: 0 0 5px; font-size: 18px; color: #172b4d; }
.admin-panel-heading p { margin: 0; font-size: 12px; color: #8790a0; }
.admin-panel-heading a { color: #a78043; font-size: 12px; text-decoration: none; }
.admin-order-row, .admin-stock-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 15px 0;
    border-bottom: 1px solid #f0eee9;
}
.admin-order-row strong, .admin-stock-row strong { font-size: 13px; }
.admin-order-row p, .admin-stock-row p {
    margin: 5px 0;
    color: #778195;
    font-size: 12px;
}
.admin-order-row small { color: #9aa1ad; font-size: 11px; }
.admin-order-info { text-align: right; }
.admin-order-info strong { display: block; font-size: 12px; }
.admin-status {
    display: inline-block;
    margin-top: 7px;
    padding: 4px 9px;
    background: #fff3d9;
    color: #956c24;
    border-radius: 20px;
    font-size: 10px;
}
.admin-stock-number {
    white-space: nowrap;
    color: #a66a24;
    font-size: 12px;
    font-weight: 700;
}
.admin-empty { padding: 25px 0; color: #8b94a2; font-size: 13px; }
@media(max-width: 900px) {
    .admin-stats { grid-template-columns: repeat(2, 1fr); }
    .admin-content-grid { grid-template-columns: 1fr; }
}
@media(max-width: 600px) {
    .admin-welcome { align-items: flex-start; flex-direction: column; }
    .admin-revenue-grid { grid-template-columns: 1fr; }
    .admin-stat-card { padding: 15px; }
    .admin-stat-card h2 { font-size: 21px; }
}
</style>
@endsection
