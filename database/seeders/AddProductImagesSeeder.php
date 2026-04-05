<?php

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;

class AddProductImagesSeeder extends Seeder
{
    public function run()
    {
        // Sample tech product images from public/accessible sources
        $imageUrls = [
            // Processors
            'https://m.media-amazon.com/images/I/61u0uWBx+tL._AC_SL1500_.jpg',
            'https://m.media-amazon.com/images/I/71mdbE+eJyL._AC_SL1500_.jpg',
            
            // Graphics Cards
            'https://m.media-amazon.com/images/I/81xLTrp0+AL._AC_SL1500_.jpg',
            'https://m.media-amazon.com/images/I/81VZVrXqFoL._AC_SL1500_.jpg',
            
            // Motherboards
            'https://m.media-amazon.com/images/I/81I-G+4qDPL._AC_SL1500_.jpg',
            'https://m.media-amazon.com/images/I/81pVGeYHiiL._AC_SL1500_.jpg',
            
            // RAM
            'https://m.media-amazon.com/images/I/61Nl-tJj6oL._AC_SL1500_.jpg',
            'https://m.media-amazon.com/images/I/71xKmhUTH-L._AC_SL1500_.jpg',
            
            // Storage
            'https://m.media-amazon.com/images/I/71bgBzJ3MqL._AC_SL1500_.jpg',
            'https://m.media-amazon.com/images/I/81zGHWKoFaL._AC_SL1500_.jpg',
            
            // Monitors
            'https://m.media-amazon.com/images/I/81K09FkD-sL._AC_SL1500_.jpg',
            'https://m.media-amazon.com/images/I/81DH3XzL8hL._AC_SL1500_.jpg',
        ];

        echo "Starting to add images to products...\n";

        $products = Product::doesntHave('images')->get();
        
        if ($products->isEmpty()) {
            echo "All products already have images!\n";
            return;
        }

        echo "Found {$products->count()} products without images\n";

        $imageIndex = 0;
        foreach ($products as $product) {
            // Use images cyclically
            $imageUrl = $imageUrls[$imageIndex % count($imageUrls)];
            
            ProductImage::create([
                'product_id' => $product->id,
                'image_url' => $imageUrl,
                'is_primary' => true,
                'sort_order' => 0
            ]);

            echo "Added image to product: {$product->name}\n";
            $imageIndex++;
        }

        echo "\nSuccessfully added images to {$products->count()} products!\n";
    }
}
