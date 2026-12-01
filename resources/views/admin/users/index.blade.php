
@extends('layouts.admin')

@section('title', 'Data Pengguna - BooksVy Admin')
@section('page_title', 'Data Pengguna')
@section('page_subtitle', 'Pantau informasi dan aktivitas pengguna BooksVy.')

@section('content')
<div class="user-admin-page">

    <div class="user-page-heading">
        <div>
            <span class="user-eyebrow">MANAJEMEN PENGGUNA</span>
            <h2>Daftar Pengguna</h2>
            <p>Lihat informasi akun dan aktivitas pelanggan BooksVy.</p>
        </div>

        <div class="user-total-card">
            <span>Total Pengguna</span>
            <strong>{{ $users->total() }}</strong>
        </div>
    </div>

    <div class="user-stats">
        <div class="user-stat-card">
            <span>Pengguna Ditampilkan</span>
            <strong>{{ $users->count() }}</strong>
        </div>

        <div class="user-stat-card">
            <span>Total Pesanan</span>
            <strong>{{ $users->sum('orders_count') }}</strong>
        </div>

        <div class="user-stat-card">
            <span>Total Pesan Masuk</span>
            <strong>{{ $users->sum('contact_messages_count') }}</strong>
        </div>
    </div>

    <div class="user-filter-card">
        <form action="{{ route('admin.users.index') }}" method="GET">
            <div class="user-filter-grid">
                <div class="user-search">
                    <label for="q">Cari Pengguna</label>
                    <input
                        type="text"
                        id="q"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari nama atau email pengguna..."
                    >
                </div>

                <div class="user-filter-actions">
                    <button type="submit" class="user-btn-primary">
                        Cari
                    </button>

                    <a href="{{ route('admin.users.index') }}" class="user-btn-reset">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="user-table-card">

        <div class="user-table-heading">
            <div>
                <h3>Semua Pengguna</h3>
                <p>Informasi akun pengguna yang terdaftar di BooksVy.</p>
            </div>

            <span>
                {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                dari {{ $users->total() }} pengguna
            </span>
        </div>

        <div class="user-table-wrapper">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>PENGGUNA</th>
                        <th>ROLE</th>
                        <th>PESANAN</th>
                        <th>PESAN MASUK</th>
                        <th>TANGGAL BERGABUNG</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $user->name }}</strong>
                                        <small>{{ $user->email }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if ($user->role === 'admin')
                                    <span class="user-role admin">Admin</span>
                                @else
                                    <span class="user-role customer">User</span>
                                @endif
                            </td>

                            <td>
                                <span class="user-count">
                                    {{ $user->orders_count }} pesanan
                                </span>
                            </td>

                            <td>
                                <span class="user-count">
                                    {{ $user->contact_messages_count }} pesan
                                </span>
                            </td>

                            <td>
                                <div class="user-date">
                                    {{ $user->created_at->format('d M Y') }}
                                    <small>{{ $user->created_at->format('H:i') }}</small>
                                </div>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.users.show', $user) }}"
                                    class="user-detail-btn"
                                >
                                    Lihat Detail →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="user-empty">
                                    <div>👥</div>
                                    <h3>Pengguna tidak ditemukan</h3>
                                    <p>Coba ubah kata kunci atau filter pencarian.</p>
                                    <a href="{{ route('admin.users.index') }}">
                                        Tampilkan semua pengguna
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="user-pagination">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

<style>
.user-admin-page { color: #25334b; }

.user-page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 22px;
}

.user-eyebrow {
    color: #a78043;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

.user-page-heading h2 {
    margin: 8px 0;
    color: #172b4d;
    font-size: 27px;
}

.user-page-heading p {
    margin: 0;
    color: #8490a2;
    font-size: 14px;
}

.user-total-card {
    min-width: 145px;
    padding: 14px 20px;
    background: #fff;
    border: 1px solid #ece9e2;
    border-radius: 12px;
}

.user-total-card span,
.user-total-card strong {
    display: block;
}

.user-total-card span {
    color: #8790a0;
    font-size: 12px;
}

.user-total-card strong {
    margin-top: 5px;
    color: #172b4d;
    font-size: 23px;
}

.user-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.user-stat-card {
    padding: 17px 20px;
    background: #fff;
    border: 1px solid #ece9e2;
    border-radius: 12px;
}

.user-stat-card span,
.user-stat-card strong {
    display: block;
}

.user-stat-card span {
    color: #8790a0;
    font-size: 12px;
}

.user-stat-card strong {
    margin-top: 8px;
    color: #172b4d;
    font-size: 23px;
}

.user-filter-card,
.user-table-card {
    background: #fff;
    border: 1px solid #ece9e2;
    border-radius: 14px;
    margin-bottom: 22px;
}

.user-filter-card { padding: 21px; }

.user-filter-grid {
    display: grid;
    grid-template-columns: 2fr 1fr auto;
    align-items: end;
    gap: 15px;
}

.user-filter-grid label {
    display: block;
    margin-bottom: 8px;
    color: #59677c;
    font-size: 12px;
    font-weight: 700;
}

.user-filter-grid input,
.user-filter-grid select {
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

.user-filter-grid input:focus,
.user-filter-grid select:focus {
    border-color: #a78043;
}

.user-filter-actions {
    display: flex;
    gap: 8px;
}

.user-btn-primary,
.user-btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 43px;
    padding: 0 16px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
}

.user-btn-primary {
    border: 0;
    background: #172b4d;
    color: #fff;
}

.user-btn-reset {
    border: 1px solid #e2e4e8;
    color: #647187;
}

.user-table-card { overflow: hidden; }

.user-table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 21px;
}

.user-table-heading h3 {
    margin: 0 0 5px;
    color: #172b4d;
    font-size: 17px;
}

.user-table-heading p {
    margin: 0;
    color: #929bab;
    font-size: 12px;
}

.user-table-heading > span {
    color: #8490a2;
    font-size: 12px;
    white-space: nowrap;
}

.user-table-wrapper { overflow-x: auto; }

.user-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
    text-align: left;
}

.user-table th {
    padding: 14px 17px;
    background: #f7f8fa;
    color: #7c8799;
    font-size: 10px;
    letter-spacing: .6px;
    white-space: nowrap;
}

.user-table td {
    padding: 16px 17px;
    border-bottom: 1px solid #f0f1f3;
    color: #59677c;
    font-size: 12px;
    vertical-align: middle;
}

.user-table tbody tr:hover { background: #fcfcfd; }

.user-info {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 210px;
}

.user-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 39px;
    height: 39px;
    border-radius: 50%;
    background: #edf1f8;
    color: #172b4d;
    font-size: 15px;
    font-weight: 800;
}

.user-info strong,
.user-info small {
    display: block;
}

.user-info strong {
    color: #34435a;
    font-size: 12px;
}

.user-info small {
    margin-top: 5px;
    color: #929bab;
    font-size: 11px;
}

.user-role {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 700;
}

.user-role.admin {
    background: #eeeaff;
    color: #6851a6;
}

.user-role.customer {
    background: #e9f1ff;
    color: #3867a8;
}

.user-count {
    color: #34435a;
    font-weight: 600;
    white-space: nowrap;
}

.user-date { color: #59677c; }
.user-date small {
    display: block;
    margin-top: 5px;
    color: #929bab;
    font-size: 11px;
}

.user-detail-btn {
    display: inline-block;
    padding: 8px 11px;
    border-radius: 7px;
    background: #172b4d;
    color: #fff;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.user-detail-btn:hover { background: #263f67; }

.user-empty {
    padding: 50px 15px;
    text-align: center;
}

.user-empty div { font-size: 35px; }

.user-empty h3 {
    margin: 12px 0 6px;
    color: #172b4d;
}

.user-empty p {
    color: #929bab;
    font-size: 13px;
}

.user-empty a {
    color: #a78043;
    font-size: 13px;
}

.user-pagination { padding: 20px; }

@media(max-width: 900px) {
    .user-filter-grid {
        grid-template-columns: 1fr 1fr;
    }

    .user-search { grid-column: 1 / -1; }
}

@media(max-width: 600px) {
    .user-page-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .user-stats {
        grid-template-columns: 1fr;
    }

    .user-filter-grid {
        grid-template-columns: 1fr;
    }

    .user-search { grid-column: auto; }

    .user-filter-actions { width: 100%; }

    .user-btn-primary,
    .user-btn-reset { flex: 1; }

    .user-table-heading {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>
@endsection
