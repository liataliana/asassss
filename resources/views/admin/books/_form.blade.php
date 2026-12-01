
<div class="book-form-card">

    <div class="book-form-grid">
        <div class="book-form-group full">
            <label for="title">Judul Buku *</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $book->title ?? '') }}"
                placeholder="Masukkan judul buku"
                required
            >
            @error('title') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="book-form-group">
            <label for="category_id">Kategori *</label>
            <select name="category_id" id="category_id" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string) old('category_id', $book->category_id ?? '') === (string) $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="book-form-group">
            <label for="author">Penulis *</label>
            <input
                type="text"
                id="author"
                name="author"
                value="{{ old('author', $book->author ?? '') }}"
                placeholder="Nama penulis"
                required
            >
            @error('author') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="book-form-group">
            <label for="publisher">Penerbit *</label>
            <input
                type="text"
                id="publisher"
                name="publisher"
                value="{{ old('publisher', $book->publisher ?? '') }}"
                placeholder="Nama penerbit"
                required
            >
            @error('publisher') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="book-form-group">
            <label for="publication_year">Tahun Terbit *</label>
            <input
                type="number"
                id="publication_year"
                name="publication_year"
                value="{{ old('publication_year', $book->publication_year ?? date('Y')) }}"
                min="1500"
                max="{{ date('Y') + 1 }}"
                required
            >
            @error('publication_year') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="book-form-group">
            <label for="price">Harga Buku (Rp) *</label>
            <input
                type="number"
                id="price"
                name="price"
                value="{{ old('price', $book->price ?? '') }}"
                min="0"
                step="1"
                placeholder="Contoh: 75000"
                required
            >
            @error('price') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="book-form-group">
            <label for="stock">Stok Buku *</label>
            <input
                type="number"
                id="stock"
                name="stock"
                value="{{ old('stock', $book->stock ?? 0) }}"
                min="0"
                required
            >
            @error('stock') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="book-form-group full">
            <label for="description">Deskripsi Buku</label>
            <textarea
                id="description"
                name="description"
                rows="5"
                placeholder="Tuliskan deskripsi atau sinopsis buku..."
            >{{ old('description', $book->description ?? '') }}</textarea>
            @error('description') <small class="form-error">{{ $message }}</small> @enderror
        </div>

        <div class="book-form-group full">
            <label for="cover_image">Cover Buku</label>

            @if (!empty($book?->cover_image))
                <div class="current-cover">
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Cover buku saat ini">
                    <span>Cover saat ini</span>
                </div>
            @endif

            <input
                type="file"
                id="cover_image"
                name="cover_image"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >
            <small class="form-help">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
            @error('cover_image') <small class="form-error">{{ $message }}</small> @enderror

            <div id="cover-preview" class="cover-preview" hidden>
                <img id="cover-preview-image" src="" alt="Preview cover">
                <span>Preview cover baru</span>
            </div>
        </div>
    </div>

    <div class="book-form-actions">
        <a href="{{ route('admin.books.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    </div>
</div>

<style>
.book-form-card { max-width:950px; background:#fff; padding:25px; border:1px solid #e8ebf0; border-radius:13px; }
.book-form-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
.book-form-group { display:flex; flex-direction:column; gap:8px; }
.book-form-group.full { grid-column:1/-1; }
.book-form-group label { color:#192f50; font-weight:700; font-size:.88rem; }
.book-form-group input,.book-form-group select,.book-form-group textarea { width:100%; padding:12px 13px; border:1px solid #dce2eb; border-radius:8px; font:inherit; color:#34445d; outline:none; background:#fff; }
.book-form-group input:focus,.book-form-group select:focus,.book-form-group textarea:focus { border-color:#244b7d; }
.book-form-group textarea { resize:vertical; }
.form-error { color:#c24141; font-size:.78rem; }
.form-help { color:#8490a1; font-size:.78rem; }
.current-cover,.cover-preview { display:flex; align-items:center; gap:12px; color:#718096; font-size:.82rem; }
.current-cover img,.cover-preview img { width:75px; height:100px; object-fit:cover; border-radius:7px; border:1px solid #e3e8ef; }
.book-form-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:25px; padding-top:20px; border-top:1px solid #edf0f4; }
@media(max-width:650px) { .book-form-grid { grid-template-columns:1fr; } .book-form-group.full { grid-column:auto; } .book-form-card { padding:17px; } }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('cover_image');
    const preview = document.getElementById('cover-preview');
    const previewImage = document.getElementById('cover-preview-image');

    if (!input || !preview || !previewImage) return;

    input.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            preview.hidden = true;
            previewImage.removeAttribute('src');
            return;
        }

        previewImage.src = URL.createObjectURL(file);
        preview.hidden = false;
    });
});
</script>
