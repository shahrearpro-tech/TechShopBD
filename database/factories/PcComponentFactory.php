<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PcComponentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => \App\Models\Product::factory(),
            'component_type' => 'processor',
            'compatibility_info' => json_encode(['socket' => 'AM4', 'cores' => 6]),
            // Add other mock fields
        ];
    }
}
