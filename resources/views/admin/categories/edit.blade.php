
@extends('layouts.admin')

@section('title', 'Edit Kategori - BooksVy Admin')
@section('page_title', 'Edit Kategori')
@section('page_subtitle', 'Perbarui informasi kategori buku.')

<div></div>

@section('content')
<div style="margin-bottom:20px;">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">← Kembali ke Kategori</a>
</div>

<form action="{{ route('admin.categories.update', $category) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin.categories._form', [
        'category' => $category,
        'submitLabel' => 'Simpan Perubahan'
    ])
</form>
@endsection
