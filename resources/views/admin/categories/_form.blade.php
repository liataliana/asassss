
<div class="category-form-card">
    <div class="form-group">
        <label for="name">Nama Kategori</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $category->name ?? '') }}"
            placeholder="Contoh: Novel, Pendidikan, Teknologi"
            required
        >
        @error('name')
            <small class="form-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="description">Deskripsi Kategori</label>
        <textarea
            id="description"
            name="description"
            rows="5"
            placeholder="Masukkan deskripsi kategori..."
        >{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
            <small class="form-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="category-form-actions">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    </div>
</div>

<style>
.category-form-card { max-width:750px; padding:25px; background:#fff; border:1px solid #e8eaf0; border-radius:14px; }
.form-group { display:flex; flex-direction:column; gap:9px; margin-bottom:22px; }
.form-group label { color:#172d50; font-size:.9rem; font-weight:700; }
.form-group input,.form-group textarea { width:100%; padding:12px 14px; border:1px solid #dce2eb; border-radius:9px; font:inherit; color:#34445d; outline:none; }
.form-group input:focus,.form-group textarea:focus { border-color:#244b7d; }
.form-group textarea { resize:vertical; }
.form-error { color:#bd3e3e; }
.category-form-actions { display:flex; justify-content:flex-end; gap:10px; padding-top:10px; border-top:1px solid #edf0f4; }
</style>
