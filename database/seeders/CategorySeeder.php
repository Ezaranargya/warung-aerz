<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Makanan', 'description' => 'Kategori untuk produk makanan'],
            ['name' => 'Minuman', 'description' => 'Kategori untuk produk minuman'],
            ['name' => 'Perlengkapan Mandi dan Kebersihan', 'description' => 'Kategori untuk produk mandi dan kebersihan'],
            ['name' => 'Sembako', 'description' => 'Kategori untuk sembako'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}