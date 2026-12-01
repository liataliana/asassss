
@extends('layouts.admin')

@section('title', 'Detail Kategori - BooksVy Admin')
@section('page_title', 'Detail Kategori')
@section('page_subtitle', 'Informasi kategori dan daftar buku di dalamnya.')

@section('content')
<div class="category-detail">
    <div class="category-detail-header">
        <div>
            <span class="category-detail-label">KATEGORI BUKU</span>
            <h2>{{ $category->name }}</h2>
            <p>{{ $category->description ?: 'Belum ada deskripsi untuk kategori ini.' }}</p>
            <span class="category-detail-count">{{ $books->total() }} buku dalam kategori ini</span>
        </div>

        <div class="category-detail-actions">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-primary">
                Edit Kategori
            </a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">
                Kembali
            </a>
        </div>
    </div>

    <div class="category-books-heading">
        <div>
            <h3>Daftar Buku</h3>
            <p>Buku yang menggunakan kategori {{ $category->name }}.</p>
        </div>
    </div>

    @if ($books->isEmpty())
        <div class="category-no-books">
            <h3>Belum Ada Buku</h3>
            <p>Belum ada buku yang menggunakan kategori ini.</p>
            <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
                + Tambah Buku
            </a>
        </div>
    @else
        <div class="category-books-grid">
            @foreach ($books as $book)
                <article class="category-book-card">
                    <div class="category-book-cover">
                        <x-book-cover :book="$book" />
                    </div>
                    <div class="category-book-info">
                        <h4>{{ $book->title }}</h4>
                        <p>{{ $book->author }}</p>
                        <div class="category-book-meta">
                            <strong>Rp{{ number_format((float) $book->price, 0, ',', '.') }}</strong>
                            <span>Stok: {{ $book->stock }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="category-pagination">
            {{ $books->links() }}
        </div>
    @endif
</div>

<style>
.category-detail { display:flex; flex-direction:column; gap:25px; }
.category-detail-header { display:flex; justify-content:space-between; align-items:center; gap:20px; padding:25px; background:#fff; border:1px solid #e8eaf0; border-radius:15px; }
.category-detail-label { color:#b78b42; font-size:.72rem; font-weight:800; letter-spacing:2px; }
.category-detail-header h2 { margin:9px 0; color:#172d50; font-size:1.8rem; }
.category-detail-header p { margin:0 0 13px; color:#77849a; }
.category-detail-count { display:inline-block; padding:7px 11px; background:#edf3ff; color:#244b7d; border-radius:20px; font-size:.8rem; font-weight:700; }
.category-detail-actions { display:flex; gap:9px; flex-wrap:wrap; }
.category-books-heading h3 { margin:0 0 5px; color:#172d50; }
.category-books-heading p { margin:0; color:#8490a2; font-size:.88rem; }
.category-books-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(230px,1fr)); gap:17px; }
.category-book-card { display:flex; gap:14px; padding:15px; background:#fff; border:1px solid #e8eaf0; border-radius:13px; min-width:0; }
.category-book-cover { width:82px; min-width:82px; height:112px; overflow:hidden; border-radius:7px; background:#f0f2f6; }
.category-book-cover img { width:100%; height:100%; object-fit:cover; }
.category-book-info { flex:1; min-width:0; display:flex; flex-direction:column; }
.category-book-info h4 { margin:3px 0 6px; color:#172d50; font-size:.94rem; line-height:1.4; }
.category-book-info p { margin:0; color:#8490a2; font-size:.82rem; }
.category-book-meta { display:flex; flex-direction:column; gap:5px; margin-top:auto; padding-top:12px; font-size:.8rem; }
.category-book-meta strong { color:#244b7d; }
.category-book-meta span { color:#8490a2; }
.category-no-books { padding:45px 20px; text-align:center; background:#fff; border:1px solid #e8eaf0; border-radius:14px; }
.category-no-books h3 { color:#172d50; margin:0 0 8px; }
.category-no-books p { color:#8490a2; margin:0 0 18px; }
.category-pagination { margin-top:8px; }
@media(max-width:650px) {
    .category-detail-header { align-items:flex-start; flex-direction:column; }
}
</style>
@endsection
