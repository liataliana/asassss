
@extends('layouts.admin')

@section('title', 'Kategori Buku - BooksVy Admin')
@section('page_title', 'Kategori Buku')
@section('page_subtitle', 'Kelola kategori buku di toko BooksVy.')

@section('content')
<div class="category-admin">
    <div class="category-toolbar">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="category-search">
            <input type="text" name="q" value="{{ $search }}"
                   placeholder="Cari nama kategori...">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if ($search)
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            + Tambah Kategori
        </a>
    </div>

    <div class="category-table-wrap">
        <table class="category-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $categories->firstItem() + $loop->index }}</td>
                        <td>
                            <strong>{{ $category->name }}</strong>
                        </td>
                        <td>{{ $category->description ?: 'Belum ada deskripsi' }}</td>
                        <td>
                            <span class="category-count">
                                {{ $category->books_count }} buku
                            </span>
                        </td>
                        <td>
                            <div class="category-actions">
                                <a href="{{ route('admin.categories.show', $category) }}"
                                   class="category-action detail">Detail</a>

                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="category-action edit">Edit</a>

                                <form action="{{ route('admin.categories.destroy', $category) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="category-action delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="category-empty">
                            Belum ada kategori yang tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="category-pagination">
        {{ $categories->links() }}
    </div>
</div>

<style>
.category-admin { display:flex; flex-direction:column; gap:22px; }
.category-toolbar { display:flex; justify-content:space-between; align-items:center; gap:14px; flex-wrap:wrap; }
.category-search { display:flex; gap:9px; flex-wrap:wrap; }
.category-search input { min-width:240px; padding:11px 14px; border:1px solid #dce2eb; border-radius:9px; font:inherit; }
.category-table-wrap { overflow-x:auto; background:#fff; border:1px solid #e8eaf0; border-radius:14px; }
.category-table { width:100%; border-collapse:collapse; min-width:760px; }
.category-table th { background:#f7f8fb; color:#65738a; font-size:.8rem; text-align:left; padding:16px; }
.category-table td { padding:17px 16px; border-top:1px solid #edf0f4; color:#34445d; font-size:.9rem; }
.category-table td strong { color:#172d50; }
.category-count { display:inline-block; padding:6px 10px; border-radius:20px; background:#edf3ff; color:#244b7d; font-size:.8rem; font-weight:700; }
.category-actions { display:flex; align-items:center; gap:7px; flex-wrap:wrap; }
.category-action { border:0; border-radius:7px; padding:7px 10px; font-size:.78rem; font-weight:700; text-decoration:none; cursor:pointer; }
.category-action.detail { background:#eaf1ff; color:#244b7d; }
.category-action.edit { background:#fff4df; color:#9b6814; }
.category-action.delete { background:#ffeded; color:#bd3e3e; }
.category-empty { text-align:center; padding:35px !important; color:#8490a2 !important; }
.category-pagination { margin-top:5px; }
@media(max-width:650px) {
    .category-toolbar { align-items:stretch; }
    .category-search { width:100%; }
    .category-search input { min-width:0; flex:1; width:100%; }
}
</style>
@endsection
