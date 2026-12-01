
@extends('layouts.app')

@section('title', 'Profil Saya — BooksVy')

@section('content')
<section class="profile-page">
    <div class="container">

        <div class="profile-heading">
            <span class="profile-kicker">MY ACCOUNT</span>
            <h1>Profil Saya</h1>
            <p>Kelola informasi akun dan keamanan akun BooksVy kamu.</p>
        </div>

        @if(session('success'))
            <div class="profile-alert success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="profile-alert error">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="profile-layout">

            {{-- SIDEBAR --}}
            <aside class="profile-sidebar">
                <div class="profile-user-card">
                    <div class="profile-avatar">
                        <svg viewBox="0 0 24 24" width="34" height="34"
                            fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>
                    </div>

                    <h3>{{ $user->name }}</h3>
                    <p>{{ $user->email }}</p>
                    <span class="profile-member">BOOKSVY MEMBER</span>
                </div>

                <div class="profile-stat">
                    <div>
                        <span>Total Pesanan</span>
                        <strong>{{ $ordersCount }}</strong>
                    </div>
                    <div>
                        <span>Pesan ke Admin</span>
                        <strong>{{ $messagesCount }}</strong>
                    </div>
                </div>

                <a href="{{ route('orders.index') }}" class="profile-side-link">
                    Riwayat Pesanan
                    <span>→</span>
                </a>

                <a href="{{ route('home') }}" class="profile-side-link">
                    Kembali ke Beranda
                    <span>→</span>
                </a>
            </aside>

            {{-- MAIN CONTENT --}}
            <div class="profile-content">

                {{-- EDIT PERSONAL INFORMATION --}}
                <div class="profile-card">
                    <div class="profile-card-heading">
                        <div>
                            <span class="profile-card-label">PERSONAL INFORMATION</span>
                            <h2>Informasi Pribadi</h2>
                            <p>Perbarui nama dan email yang terhubung dengan akunmu.</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="profile-form-group">
                            <label for="name">Nama Lengkap</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                            @error('name')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="profile-form-group">
                            <label for="email">Alamat Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                placeholder="Masukkan alamat email"
                                required
                            >
                            @error('email')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="profile-form-footer">
                            <span>Pastikan informasi yang dimasukkan sudah benar.</span>
                            <button type="submit" class="profile-save-btn">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- CHANGE PASSWORD --}}
                <div class="profile-card">
                    <div class="profile-card-heading">
                        <div>
                            <span class="profile-card-label">ACCOUNT SECURITY</span>
                            <h2>Keamanan Akun</h2>
                            <p>Ganti password untuk menjaga keamanan akunmu.</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="profile-form-group">
                            <label for="current_password">Password Saat Ini</label>
                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                placeholder="Masukkan password saat ini"
                                required
                            >
                            @error('current_password')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="profile-form-group">
                            <label for="password">Password Baru</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                required
                            >
                            @error('password')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="profile-form-group">
                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password baru"
                                required
                            >
                        </div>

                        <div class="profile-form-footer">
                            <span>Gunakan password yang kuat dan mudah kamu ingat.</span>
                            <button type="submit" class="profile-save-btn">
                                Perbarui Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<style>
.profile-page {
    padding: 55px 0 85px;
    background: #f7f8fb;
    min-height: 75vh;
}

.profile-heading {
    margin-bottom: 32px;
}

.profile-kicker,
.profile-card-label {
    color: #a47c35;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

.profile-heading h1 {
    color: #142849;
    font-size: 34px;
    margin: 8px 0;
    font-weight: 800;
}

.profile-heading p {
    color: #8993a4;
    margin: 0;
    font-size: 14px;
}

.profile-alert {
    padding: 14px 18px;
    border-radius: 10px;
    margin-bottom: 22px;
    font-size: 14px;
}

.profile-alert.success {
    background: #eaf7ef;
    color: #267346;
    border: 1px solid #ccebd7;
}

.profile-alert.error {
    background: #fff0f0;
    color: #a83d3d;
    border: 1px solid #f1d0d0;
}

.profile-alert ul {
    margin: 6px 0 0;
    padding-left: 20px;
}

.profile-layout {
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    gap: 25px;
    align-items: start;
}

.profile-sidebar,
.profile-card {
    background: #fff;
    border: 1px solid #e9edf3;
    border-radius: 15px;
    box-shadow: 0 5px 22px rgba(20,40,73,.035);
}

.profile-sidebar {
    padding: 22px;
}

.profile-user-card {
    text-align: center;
    padding: 12px 0 23px;
}

.profile-avatar {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    background: #edf1f7;
    color: #142849;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    border: 1px solid #e0e6ef;
}

.profile-user-card h3 {
    font-size: 17px;
    color: #142849;
    margin: 0 0 5px;
}

.profile-user-card p {
    font-size: 12px;
    color: #8993a4;
    margin: 0 0 13px;
    overflow-wrap: anywhere;
}

.profile-member {
    display: inline-block;
    color: #a47c35;
    background: #f8f3e9;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

.profile-stat {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    padding: 17px 0;
    border-top: 1px solid #edf0f4;
    border-bottom: 1px solid #edf0f4;
}

.profile-stat div {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.profile-stat span {
    color: #8993a4;
    font-size: 11px;
}

.profile-stat strong {
    color: #142849;
    font-size: 23px;
}

.profile-side-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 2px;
    color: #536078;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    border-bottom: 1px solid #f0f2f5;
}

.profile-side-link:last-child {
    border-bottom: 0;
}

.profile-side-link:hover {
    color: #a47c35;
}

.profile-content {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

.profile-card {
    padding: 27px;
}

.profile-card-heading {
    margin-bottom: 25px;
}

.profile-card-heading h2 {
    color: #142849;
    font-size: 20px;
    margin: 7px 0;
    font-weight: 750;
}

.profile-card-heading p {
    color: #8993a4;
    font-size: 13px;
    margin: 0;
}

.profile-form-group {
    margin-bottom: 19px;
}

.profile-form-group label {
    display: block;
    color: #34435d;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 8px;
}

.profile-form-group input {
    width: 100%;
    box-sizing: border-box;
    min-height: 46px;
    padding: 11px 14px;
    border: 1px solid #e1e6ee;
    border-radius: 8px;
    color: #142849;
    background: #fff;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: border .2s, box-shadow .2s;
}

.profile-form-group input:focus {
    border-color: #b18a47;
    box-shadow: 0 0 0 3px rgba(177,138,71,.10);
}

.profile-form-group input::placeholder {
    color: #b0b7c3;
}

.field-error {
    display: block;
    color: #c04444;
    font-size: 11px;
    margin-top: 6px;
}

.profile-form-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    padding-top: 8px;
}

.profile-form-footer span {
    color: #929baa;
    font-size: 11px;
}

.profile-save-btn {
    border: 0;
    border-radius: 8px;
    background: #142849;
    color: #fff;
    padding: 12px 20px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.profile-save-btn:hover {
    background: #a47c35;
    transform: translateY(-1px);
}

@media(max-width: 800px) {
    .profile-layout {
        grid-template-columns: 1fr;
    }

    .profile-sidebar {
        order: 1;
    }

    .profile-content {
        order: 2;
    }
}

@media(max-width: 500px) {
    .profile-page {
        padding: 35px 0 55px;
    }

    .profile-heading h1 {
        font-size: 28px;
    }

    .profile-card {
        padding: 20px 16px;
    }

    .profile-form-footer {
        align-items: stretch;
        flex-direction: column;
    }

    .profile-save-btn {
        width: 100%;
    }
}
</style>
@endsection
