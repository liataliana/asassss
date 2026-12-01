@extends('layouts.app')

@section('title', 'Daftar — BooksVy')

@section('content')
<section class="section">
    <div class="container" style="max-width: 480px;">

        <div class="section-header" style="text-align:center; display:block;">
            <span class="section-kicker">Join Our Community</span>
            <h1 class="section-title">Buat Akun BooksVy</h1>
            <p class="section-subtitle">
                Daftar untuk mulai menjelajahi koleksi buku kami.
            </p>
        </div>

        <div class="hero-showcase" style="padding:2rem; background:white; border:1px solid var(--border);">

            @if ($errors->any())
                <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:8px; margin-bottom:1rem;">
                    @foreach ($errors->all() as $error)
                        <p style="margin:0;">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input
                        class="form-control"
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email</label>
                    <input
                        class="form-control"
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input
                        class="form-control"
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                    <input
                        class="form-control"
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">
                    Daftar Sekarang
                </button>
            </form>

            <p style="text-align:center; margin-top:1.5rem;">
                Sudah punya akun?
                <a href="{{ route('login') }}" style="color:var(--navy-700); font-weight:700;">
                    Masuk di sini
                </a>
            </p>

        </div>
    </div>
</section>
@endsection