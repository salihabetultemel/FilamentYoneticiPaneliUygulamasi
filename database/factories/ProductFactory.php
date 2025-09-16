<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Category;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->words(2, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(100, 999),
            'description' => $this->faker->sentence(12),
            'price' => $this->faker->randomFloat(2, 10, 2000),
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'is_featured' => $this->faker->boolean(20), // %20 öne çıkan
            'is_active' => $this->faker->boolean(90), // %90 aktif
        ];
    }
}
