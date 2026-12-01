
@extends('layouts.admin')

@section('title', 'Edit Buku - BooksVy Admin')
@section('page_title', 'Edit Buku')
@section('page_subtitle', 'Perbarui informasi koleksi buku.')

@section('content')
<div style="margin-bottom:20px;">
    <a href="{{ route('admin.books.index') }}" class="btn btn-outline">← Kembali ke Data Buku</a>
</div>

<form
    action="{{ route('admin.books.update', $book) }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf
    @method('PUT')

    @include('admin.books._form', [
        'book' => $book,
        'submitLabel' => 'Simpan Perubahan'
    ])
</form>
@endsection
