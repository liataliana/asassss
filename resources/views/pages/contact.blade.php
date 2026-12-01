
@extends('layouts.app')

@section('title', 'Hubungi Kami - BooksVy')

@section('content')
<div class="container section">

    <div class="section-header">
        <div>
            <span class="section-kicker">BOOKSVY SUPPORT</span>
            <h1 class="section-title">Hubungi Kami</h1>
            <p class="section-subtitle">
                Punya pertanyaan atau masukan? Kirim pesan kepada tim BooksVy.
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali formulir kamu:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="contact-layout">

        <div class="contact-info">
            <h2>Ada yang bisa kami bantu?</h2>
            <p>
                BooksVy hadir untuk membantu kamu menemukan buku
                yang sesuai dengan kebutuhan dan minat membaca.
                Jangan ragu untuk menghubungi kami.
            </p>

            <div class="contact-info-item">
                <strong>Informasi Buku</strong>
                <span>Pertanyaan mengenai koleksi dan ketersediaan buku.</span>
            </div>

            <div class="contact-info-item">
                <strong>Informasi Pesanan</strong>
                <span>Bantuan mengenai keranjang dan pesanan buku.</span>
            </div>

            <div class="contact-info-item">
                <strong>Saran dan Masukan</strong>
                <span>Kami terbuka terhadap kritik dan saran dari pengguna.</span>
            </div>
        </div>

        <div class="contact-form-card">
            <h2>Kirim Pesan</h2>
            <p>Silakan lengkapi formulir berikut.</p>

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name', auth()->user()?->name) }}"
                        placeholder="Masukkan nama kamu"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email', auth()->user()?->email) }}"
                        placeholder="nama@email.com"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="subject">Subjek</label>
                    <input
                        type="text"
                        name="subject"
                        id="subject"
                        class="form-control"
                        value="{{ old('subject') }}"
                        placeholder="Masukkan subjek pesan"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="message">Isi Pesan</label>
                    <textarea
                        name="message"
                        id="message"
                        class="form-control"
                        rows="6"
                        placeholder="Tuliskan pesan kamu minimal 10 karakter..."
                        maxlength="3000"
                        required
                    >{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Kirim Pesan
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
