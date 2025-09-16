<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;


use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 5 kategori oluştur
        Category::factory(5)->create()->each(function ($category) {
            // Her kategoriye 10 ürün ekle
            Product::factory(10)->create([
                'category_id' => $category->id,
            ]);
        });
    }
}
