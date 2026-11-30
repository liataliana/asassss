<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BooksVy - Toko Buku Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">BooksVy</a>
            <div class="flex gap-4 text-sm">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                <a href="#" class="hover:text-indigo-600">Kategori</a>
                <a href="#" class="hover:text-indigo-600">Keranjang</a>
                <a href="#" class="hover:text-indigo-600">Login</a>
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="bg-indigo-600 text-white">
        <div class="max-w-6xl mx-auto px-4 py-16 text-center">
            <h1 class="text-4xl font-bold mb-3">Selamat Datang di BooksVy</h1>
            <p class="text-indigo-100 mb-6">Temukan buku favoritmu dengan harga terbaik.</p>
            <a href="#" class="inline-block bg-white text-indigo-600 font-semibold px-6 py-3 rounded-lg hover:bg-indigo-50">
                Jelajahi Buku
            </a>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="max-w-6xl mx-auto px-4 -mt-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-2xl font-bold text-indigo-600">{{ $totalBooks ?? 0 }}</p>
                <p class="text-sm text-gray-500">Total Buku</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-2xl font-bold text-indigo-600">{{ $totalStock ?? 0 }}</p>
                <p class="text-sm text-gray-500">Stok Tersedia</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-2xl font-bold text-indigo-600">{{ count($categories ?? []) }}</p>
                <p class="text-sm text-gray-500">Kategori</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-2xl font-bold text-indigo-600">24/7</p>
                <p class="text-sm text-gray-500">Layanan</p>
            </div>
        </div>
    </section>

    {{-- KATEGORI --}}
    @if(!empty($categories) && count($categories) > 0)
    <section class="max-w-6xl mx-auto px-4 py-10">
        <h2 class="text-xl font-bold mb-4">Kategori</h2>
        <div class="flex flex-wrap gap-3">
            @foreach($categories as $category)
                <a href="#" class="bg-white border border-gray-200 rounded-full px-4 py-2 text-sm hover:border-indigo-500 hover:text-indigo-600">
                    {{ $category->name }}
                    <span class="text-gray-400">({{ $category->books_count ?? 0 }})</span>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- BUKU TERBARU --}}
    @if(!empty($latestBooks) && count($latestBooks) > 0)
    <section class="max-w-6xl mx-auto px-4 py-10">
        <h2 class="text-xl font-bold mb-4">Buku Terbaru</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($latestBooks as $book)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                    <div class="h-40 bg-gray-100 flex items-center justify-center text-gray-400">Cover</div>
                    <div class="p-3">
                        <h3 class="font-semibold text-sm truncate">{{ $book->title }}</h3>
                        <p class="text-xs text-gray-500">{{ $book->author ?? '-' }}</p>
                        <p class="text-indigo-600 font-bold mt-1">Rp {{ number_format($book->price ?? 0, 0, ',', '.') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- BUKU TERLARIS --}}
    @if(!empty($bestSellers) && count($bestSellers) > 0)
    <section class="max-w-6xl mx-auto px-4 py-10">
        <h2 class="text-xl font-bold mb-4">Buku Terlaris</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($bestSellers as $book)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                    <div class="h-40 bg-gray-100 flex items-center justify-center text-gray-400">Cover</div>
                    <div class="p-3">
                        <h3 class="font-semibold text-sm truncate">{{ $book->title }}</h3>
                        <p class="text-xs text-gray-500">Terjual: {{ $book->total_sold ?? 0 }}</p>
                        <p class="text-indigo-600 font-bold mt-1">Rp {{ number_format($book->price ?? 0, 0, ',', '.') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- BUKU STOK TERSEDIA --}}
    @if(!empty($availableBooks) && count($availableBooks) > 0)
    <section class="max-w-6xl mx-auto px-4 py-10">
        <h2 class="text-xl font-bold mb-4">Stok Tersedia</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($availableBooks as $book)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                    <div class="h-40 bg-gray-100 flex items-center justify-center text-gray-400">Cover</div>
                    <div class="p-3">
                        <h3 class="font-semibold text-sm truncate">{{ $book->title }}</h3>
                        <p class="text-xs text-gray-500">Stok: {{ $book->stock ?? 0 }}</p>
                        <p class="text-indigo-600 font-bold mt-1">Rp {{ number_format($book->price ?? 0, 0, ',', '.') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- FOOTER --}}
    <footer class="bg-white border-t mt-10">
        <div class="max-w-6xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} BooksVy. All rights reserved.
        </div>
    </footer>

</body>
</html>