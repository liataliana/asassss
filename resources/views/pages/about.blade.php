
@extends('layouts.app')

@section('title', 'Tentang Kami — BooksVy')

@section('content')
<section class="section">
    <div class="container">

        <div style="background:linear-gradient(135deg,#101f3c,#1d355b); border-radius:22px; padding:55px 35px; color:white; text-align:center; margin-bottom:45px;">
            <span style="color:#e5bd70; font-weight:700; letter-spacing:2px; font-size:0.8rem;">
                GET TO KNOW US
            </span>

            <h1 style="font-family:'Playfair Display',serif; font-size:clamp(2rem,5vw,3.3rem); margin:15px 0; color:white;">
                Tentang BooksVy
            </h1>

            <p style="max-width:650px; margin:0 auto; line-height:1.8; color:rgba(255,255,255,0.8);">
                Lebih dari sekadar toko buku online. BooksVy hadir untuk
                membantu setiap orang menemukan bacaan yang menginspirasi,
                menambah wawasan, dan membuka berbagai perspektif baru.
            </p>
        </div>

        <div style="max-width:850px; margin:0 auto 45px; text-align:center;">
            <span class="section-kicker">OUR STORY</span>

            <h2 class="section-title" style="margin-top:10px;">
                Membuka Dunia Melalui Buku
            </h2>

            <p style="line-height:1.9; color:var(--ink-500); margin-top:18px;">
                BooksVy merupakan platform toko buku online yang dirancang
                untuk memberikan pengalaman berbelanja buku secara praktis
                dan nyaman. Kami percaya bahwa setiap buku memiliki cerita,
                pengetahuan, dan inspirasi yang dapat memberikan dampak
                positif bagi pembacanya.
            </p>

            <p style="line-height:1.9; color:var(--ink-500); margin-top:12px;">
                Melalui BooksVy, pelanggan dapat menjelajahi berbagai kategori
                buku, menemukan bacaan favorit, serta melakukan pemesanan
                dengan proses yang sederhana.
            </p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px; margin-bottom:50px;">

            <div class="card" style="padding:28px; text-align:center;">
                <div style="font-size:2rem; margin-bottom:12px;">📚</div>
                <h3 style="font-size:1.8rem; color:var(--navy-900);">
                    {{ number_format($stats['books']) }}
                </h3>
                <p style="color:var(--ink-500);">Koleksi Buku</p>
            </div>

            <div class="card" style="padding:28px; text-align:center;">
                <div style="font-size:2rem; margin-bottom:12px;">📖</div>
                <h3 style="font-size:1.8rem; color:var(--navy-900);">
                    {{ number_format($stats['categories']) }}
                </h3>
                <p style="color:var(--ink-500);">Kategori Buku</p>
            </div>

            <div class="card" style="padding:28px; text-align:center;">
                <div style="font-size:2rem; margin-bottom:12px;">👥</div>
                <h3 style="font-size:1.8rem; color:var(--navy-900);">
                    {{ number_format($stats['readers']) }}
                </h3>
                <p style="color:var(--ink-500);">Pembaca Terdaftar</p>
            </div>

        </div>

        <div style="background:#f8f7f3; border-radius:20px; padding:35px; margin-bottom:40px;">
            <div style="text-align:center; margin-bottom:30px;">
                <span class="section-kicker">WHY BOOKSVY?</span>
                <h2 class="section-title" style="margin-top:10px;">
                    Mengapa Memilih Kami?
                </h2>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:25px;">

                <div>
                    <h3 style="color:var(--navy-900); margin-bottom:10px;">
                        ✦ Pilihan Buku
                    </h3>
                    <p style="color:var(--ink-500); line-height:1.8;">
                        Jelajahi berbagai pilihan buku berdasarkan kategori
                        dan temukan bacaan yang sesuai dengan minatmu.
                    </p>
                </div>

                <div>
                    <h3 style="color:var(--navy-900); margin-bottom:10px;">
                        ✦ Belanja Praktis
                    </h3>
                    <p style="color:var(--ink-500); line-height:1.8;">
                        Cari buku, masukkan ke keranjang, dan lakukan
                        pemesanan melalui satu platform.
                    </p>
                </div>

                <div>
                    <h3 style="color:var(--navy-900); margin-bottom:10px;">
                        ✦ Layanan Pelanggan
                    </h3>
                    <p style="color:var(--ink-500); line-height:1.8;">
                        Hubungi admin BooksVy jika membutuhkan bantuan
                        atau memiliki pertanyaan mengenai pesanan.
                    </p>
                </div>

            </div>
        </div>

        <div style="text-align:center; padding:20px 0 35px;">
            <h2 class="section-title">Temukan Bacaan Favoritmu</h2>
            <p style="color:var(--ink-500); margin:12px 0 22px;">
                Mulai perjalanan membaca bersama BooksVy.
            </p>

            <a href="{{ route('books.index') }}" class="btn btn-primary">
                Jelajahi Katalog Buku
            </a>
        </div>

    </div>
</section>
@endsection
