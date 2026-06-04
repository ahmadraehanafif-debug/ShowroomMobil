<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Tips Perawatan Mobil', 'Pelajari cara merawat mobil agar awet dan performa optimal'],
            ['Panduan Membeli Mobil', 'Konsultasi dan tips memilih mobil yang tepat sesuai kebutuhan'],
            ['Teknologi Otomotif', 'Update terbaru teknologi kendaraan dan inovasi industri'],
            ['Promo dan Diskon', 'Informasi promo spesial dan penawaran terbatas'],
            ['Berita Industri', 'Berita dan analisis industri otomotif Indonesia'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category[0],
                'slug' => Str::slug($category[0]),
                'description' => $category[1]
            ]);
        }
    }
}

