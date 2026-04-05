<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'slug' => fake()->slug(),
            'long_description' => fake()->paragraph(),
            'short_description' => fake()->sentence(),
            'regular_price' => fake()->randomFloat(2, 50, 1000),
            'sale_price' => null,
            'stock_status' => 'instock',
            'stock_quantity' => 10,
            // 'image_path' removed as it's not in products table. Handled by configure().
            'category_id' => \App\Models\Category::factory(),
            'brand_id' => \App\Models\Brand::factory(),
        ];
    }
    
    public function configure()
    {
        return $this->afterCreating(function (\App\Models\Product $product) {
            $product->images()->create([
                'image_path' => fake()->imageUrl(),
                'image_type' => 'main',
                'display_order' => 0
            ]);
        });
    }
}
