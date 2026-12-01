
@extends('layouts.admin')

@section('title', 'Data Buku - BooksVy Admin')
@section('page_title', 'Data Buku')
@section('page_subtitle', 'Kelola seluruh koleksi buku BooksVy.')

@section('content')
<div class="book-admin-page">

    <div class="book-admin-heading">
        <div>
            <h2>Daftar Buku</h2>
            <p>Kelola informasi, harga, kategori, dan stok buku.</p>
        </div>

        <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
            + Tambah Buku
        </a>
    </div>

    <div class="book-admin-stats">
        <div class="book-admin-stat">
            <span>Total Buku</span>
            <strong>{{ $books->total() }}</strong>
        </div>
        <div class="book-admin-stat">
            <span>Total Kategori</span>
            <strong>{{ $categories->count() }}</strong>
        </div>
    </div>

    <form action="{{ route('admin.books.index') }}" method="GET" class="book-filter">
        <input
            type="text"
            name="q"
            value="{{ $search }}"
            placeholder="Cari judul, penulis, atau penerbit..."
        >

        <select name="category">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected((string) $categoryId === (string) $category->id)
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('admin.books.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <div class="book-table-card">
        <div class="book-table-header">
            <h3>Koleksi Buku</h3>
            <span>{{ $books->total() }} buku ditemukan</span>
        </div>

        <div class="table-responsive">
            <table class="book-admin-table">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td>
                                <div class="book-table-info">
                                    @if ($book->cover_image)
                                        <img
                                            src="{{ asset('storage/' . $book->cover_image) }}"
                                            alt="{{ $book->title }}"
                                        >
                                    @else
                                        <div class="book-no-cover">No Cover</div>
                                    @endif

                                    <div>
                                        <strong>{{ $book->title }}</strong>
                                        <small>{{ $book->publisher }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $book->category->name ?? 'Tanpa kategori' }}</td>
                            <td>{{ $book->author }}</td>
                            <td class="book-price">
                                Rp{{ number_format((float) $book->price, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($book->stock <= 5)
                                    <span class="book-stock low">{{ $book->stock }}</span>
                                @else
                                    <span class="book-stock">{{ $book->stock }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="book-action-group">
                                    <a
                                        href="{{ route('admin.books.edit', $book) }}"
                                        class="book-action edit"
                                    >Edit</a>

                                    <form
                                        action="{{ route('admin.books.destroy', $book) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus buku {{ addslashes($book->title) }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="book-action delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="book-empty">
                                <strong>Belum ada buku ditemukan.</strong>
                                <p>Coba ubah kata pencarian atau tambahkan buku baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="book-pagination">
            {{ $books->links() }}
        </div>
    </div>
</div>

<style>
.book-admin-page { color:#192f50; }
.book-admin-heading { display:flex; justify-content:space-between; align-items:center; gap:18px; margin-bottom:24px; }
.book-admin-heading h2 { margin:0 0 6px; font-size:1.35rem; }
.book-admin-heading p { margin:0; color:#7b8799; font-size:.9rem; }
.book-admin-stats { display:flex; gap:15px; margin-bottom:22px; }
.book-admin-stat { background:#fff; border:1px solid #e8ebf0; border-radius:12px; padding:17px 22px; min-width:160px; }
.book-admin-stat span { display:block; color:#7b8799; font-size:.83rem; margin-bottom:7px; }
.book-admin-stat strong { font-size:1.5rem; }
.book-filter { display:flex; flex-wrap:wrap; gap:10px; padding:18px; margin-bottom:20px; background:#fff; border:1px solid #e8ebf0; border-radius:12px; }
.book-filter input { flex:1; min-width:220px; }
.book-filter input,.book-filter select { padding:11px 13px; border:1px solid #dce2eb; border-radius:8px; font:inherit; color:#34445d; }
.book-table-card { background:#fff; border:1px solid #e8ebf0; border-radius:13px; overflow:hidden; }
.book-table-header { display:flex; justify-content:space-between; align-items:center; padding:19px 21px; border-bottom:1px solid #edf0f4; }
.book-table-header h3 { margin:0; font-size:1rem; }
.book-table-header span { color:#8792a3; font-size:.82rem; }
.table-responsive { width:100%; overflow-x:auto; }
.book-admin-table { width:100%; border-collapse:collapse; min-width:800px; }
.book-admin-table th { background:#f7f9fc; color:#758196; text-align:left; font-size:.77rem; text-transform:uppercase; letter-spacing:.04em; padding:14px 16px; }
.book-admin-table td { padding:14px 16px; border-top:1px solid #edf0f4; font-size:.86rem; }
.book-table-info { display:flex; align-items:center; gap:12px; min-width:210px; }
.book-table-info img,.book-no-cover { width:48px; height:65px; object-fit:cover; border-radius:6px; background:#edf1f6; }
.book-no-cover { display:flex; align-items:center; justify-content:center; text-align:center; font-size:.58rem; color:#7b8799; }
.book-table-info strong,.book-table-info small { display:block; }
.book-table-info strong { max-width:210px; line-height:1.4; }
.book-table-info small { margin-top:4px; color:#8792a3; }
.book-price { font-weight:700; white-space:nowrap; }
.book-stock { display:inline-block; padding:5px 10px; border-radius:20px; background:#e9f5ee; color:#267347; font-weight:700; }
.book-stock.low { background:#fff1e5; color:#bd702b; }
.book-action-group { display:flex; align-items:center; gap:7px; }
.book-action { display:inline-block; border:0; border-radius:7px; padding:7px 11px; font-size:.78rem; font-weight:700; text-decoration:none; cursor:pointer; }
.book-action.edit { background:#eaf0fa; color:#244b7d; }
.book-action.delete { background:#fff0ef; color:#bd4141; }
.book-empty { text-align:center; padding:45px 15px !important; color:#718096; }
.book-empty p { margin:6px 0 0; }
.book-pagination { padding:18px; border-top:1px solid #edf0f4; }
@media(max-width:650px) {
    .book-admin-heading { align-items:flex-start; flex-direction:column; }
    .book-admin-stats { flex-wrap:wrap; }
    .book-filter { flex-direction:column; }
    .book-filter input,.book-filter select { width:100%; }
}
</style>
@endsection
