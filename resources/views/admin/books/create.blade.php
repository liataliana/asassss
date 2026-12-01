
@extends('layouts.admin')

@section('title', 'Tambah Buku - BooksVy Admin')
@section('page_title', 'Tambah Buku')
@section('page_subtitle', 'Tambahkan koleksi buku baru ke BooksVy.')

@section('content')
<div style="margin-bottom:20px;">
    <a href="{{ route('admin.books.index') }}" class="btn btn-outline">← Kembali ke Data Buku</a>
</div>

<form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @include('admin.books._form', [
        'submitLabel' => 'Simpan Buku'
    ])
</form>
@endsection
