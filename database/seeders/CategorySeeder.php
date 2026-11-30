<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fiksi & Sastra',
                'description' => 'Novel, kumpulan cerpen, dan karya sastra klasik maupun kontemporer.',
            ],
            [
                'name' => 'Teknologi & Pemrograman',
                'description' => 'Buku pengembangan perangkat lunak, arsitektur sistem, AI, dan rekayasa web.',
            ],
            [
                'name' => 'Bisnis & Ekonomi',
                'description' => 'Strategi manajemen, kewirausahaan, keuangan, dan kepemimpinan modern.',
            ],
            [
                'name' => 'Pengembangan Diri',
                'description' => 'Produktivitas, psikologi terapan, kebiasaan baik, dan pengembangan karier.',
            ],
            [
                'name' => 'Sejarah & Budaya',
                'description' => 'Catatan sejarah dunia, peradaban Nusantara, dan kajian budaya.',
            ],
            [
                'name' => 'Sains & Pengetahuan',
                'description' => 'Buku sains populer, fisika, biologi, dan penemuan ilmiah.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
