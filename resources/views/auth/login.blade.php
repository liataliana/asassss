 @extends('layouts.app')

@section('title', 'Login — BooksVy')

@section('content')
<section class="section">
    <div class="container" style="max-width: 480px;">

        <div class="section-header" style="text-align:center; display:block;">
            <span class="section-kicker">Welcome Back</span>
            <h1 class="section-title">Masuk ke BooksVy</h1>
            <p class="section-subtitle">
                Masuk dan lanjutkan perjalanan membaca kamu.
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

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email</label>
                    <input
                        class="form-control"
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email kamu"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input
                        class="form-control"
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <div style="margin:1rem 0;">
                    <label style="display:flex; align-items:center; gap:8px;">
                        <input type="checkbox" name="remember" value="1">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">
                    Masuk
                </button>
            </form>

            <p style="text-align:center; margin-top:1.5rem;">
                Belum punya akun?
                <a href="{{ route('register') }}" style="color:var(--navy-700); font-weight:700;">
                    Daftar sekarang
                </a>
            </p>

        </div>
    </div>
</section>
@endsection