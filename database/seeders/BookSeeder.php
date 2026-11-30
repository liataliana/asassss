<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');

        $books = [
            [
                'category' => 'Fiksi & Sastra',
                'title' => 'Laut Bercerita',
                'author' => 'Leila S. Chudori',
                'publisher' => 'Kepustakaan Populer Gramedia',
                'description' => 'Novel sejarah yang mengisahkan persahabatan, cinta, kehilangan, dan perjuangan para aktivis mahasiswa pada masa akhir Orde Baru.',
                'price' => 115000,
                'stock' => 24,
                'publication_year' => 2017,
            ],
            [
                'category' => 'Fiksi & Sastra',
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'publisher' => 'Lentera Dipantara',
                'description' => 'Roman sejarah tetralogi Buru pertama yang memotret pergulatan Minke di tengah kolonialisme Hindia Belanda.',
                'price' => 135000,
                'stock' => 18,
                'publication_year' => 2005,
            ],
            [
                'category' => 'Teknologi & Pemrograman',
                'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'author' => 'Robert C. Martin',
                'publisher' => 'Prentice Hall',
                'description' => 'Panduan praktis menulis kode yang bersih, terstruktur, mudah dirawat, dan bebas dari code smell.',
                'price' => 245000,
                'stock' => 15,
                'publication_year' => 2008,
            ],
            [
                'category' => 'Teknologi & Pemrograman',
                'title' => 'Laravel: Up & Running',
                'author' => 'Matt Stauffer',
                'publisher' => "O'Reilly Media",
                'description' => 'Referensi komprehensif membangun aplikasi web modern menggunakan framework Laravel, Blade, dan Eloquent ORM.',
                'price' => 260000,
                'stock' => 12,
                'publication_year' => 2023,
            ],
            [
                'category' => 'Bisnis & Ekonomi',
                'title' => 'The Psychology of Money',
                'author' => 'Morgan Housel',
                'publisher' => 'Harriman House',
                'description' => 'Pelajaran berharga tentang kekayaan, ketamakan, dan kebahagiaan melalui sudut pandang perilaku manusia.',
                'price' => 98000,
                'stock' => 30,
                'publication_year' => 2020,
            ],
            [
                'category' => 'Bisnis & Ekonomi',
                'title' => 'Zero to One',
                'author' => 'Peter Thiel',
                'publisher' => 'Crown Business',
                'description' => 'Catatan tentang bagaimana membangun startup yang menciptakan inovasi baru dan nilai jangka panjang.',
                'price' => 110000,
                'stock' => 16,
                'publication_year' => 2014,
            ],
            [
                'category' => 'Pengembangan Diri',
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'publisher' => 'Gramedia Pustaka Utama',
                'description' => 'Kerangka kerja praktis untuk membangun kebiasaan baik dan menghentikan kebiasaan buruk melalui perubahan kecil yang konsisten.',
                'price' => 108000,
                'stock' => 35,
                'publication_year' => 2018,
            ],
            [
                'category' => 'Pengembangan Diri',
                'title' => 'Deep Work',
                'author' => 'Cal Newport',
                'publisher' => 'Grand Central Publishing',
                'description' => 'Aturan untuk mencapai fokus mendalam dan menghasilkan karya bernilai tinggi di tengah dunia yang penuh distraksi.',
                'price' => 120000,
                'stock' => 20,
                'publication_year' => 2016,
            ],
            [
                'category' => 'Sejarah & Budaya',
                'title' => 'Sapiens: Riwayat Singkat Umat Manusia',
                'author' => 'Yuval Noah Harari',
                'publisher' => 'Kepustakaan Populer Gramedia',
                'description' => 'Penelusuran perjalanan Homo sapiens dari era prasejarah hingga revolusi kognitif, agraris, dan ilmiah.',
                'price' => 145000,
                'stock' => 22,
                'publication_year' => 2017,
            ],
            [
                'category' => 'Sains & Pengetahuan',
                'title' => 'Cosmos',
                'author' => 'Carl Sagan',
                'publisher' => 'Kepustakaan Populer Gramedia',
                'description' => 'Eksplorasi mendalam mengenai alam semesta, evolusi bintang, dan kedudukan manusia di tengah kosmos.',
                'price' => 139000,
                'stock' => 14,
                'publication_year' => 2016,
            ],
        ];

        foreach ($books as $book) {
            $categoryId = $categories[$book['category']] ?? null;
            if (! $categoryId) {
                continue;
            }

            Book::updateOrCreate(
                [
                    'title' => $book['title'],
                    'author' => $book['author'],
                ],
                [
                    'category_id' => $categoryId,
                    'publisher' => $book['publisher'],
                    'description' => $book['description'],
                    'price' => $book['price'],
                    'stock' => $book['stock'],
                    'cover_image' => null,
                    'publication_year' => $book['publication_year'],
                ]
            );
        }
    }
}
