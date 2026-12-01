
@extends('layouts.admin')

@section('title', 'Tambah Kategori - BooksVy Admin')
@section('page_title', 'Tambah Kategori')
@section('page_subtitle', 'Tambahkan kategori baru ke katalog BooksVy.')

@section('content')
<div style="margin-bottom:20px;">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">← Kembali ke Kategori</a>
</div>

<form action="{{ route('admin.categories.store') }}" method="POST">
    @csrf
    @include('admin.categories._form', [
        'submitLabel' => 'Simpan Kategori'
    ])
</form>
@endsection
