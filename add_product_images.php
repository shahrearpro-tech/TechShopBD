<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Product;
use App\Models\ProductImage;

// High-quality Unsplash images for tech products
$productImages = [
    // Monitors
    'ASUS TUF Gaming VG27AQ' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=800&q=80',
    'LG UltraGear 27GL850' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?w=800&q=80',
    'Samsung Odyssey G7' => 'https://images.unsplash.com/photo-1585792180666-f7347c490ee2?w=800&q=80',
    
    // Processors
    'Intel Core i9-13900K' => 'https://images.unsplash.com/photo-1555617981-dac3880eac6e?w=800&q=80',
    'AMD Ryzen 9 7950X' => 'https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?w=800&q=80',
    'Intel Core i7-13700K' => 'https://images.unsplash.com/photo-1555617981-dac3880eac6e?w=800&q=80',
    
    // Graphics Cards
    'NVIDIA RTX 4090' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?w=800&q=80',
    'AMD RX 7900 XTX' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=800&q=80',
    'NVIDIA RTX 4080' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?w=800&q=80',
    
    // Motherboards
    'ASUS ROG Maximus Z790 Hero' => 'https://images.unsplash.com/photo-1555680202-c86f0e12f086?w=800&q=80',
    'MSI MPG X670E Carbon WiFi' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&q=80',
    'Gigabyte Z790 AORUS Master' => 'https://images.unsplash.com/photo-1555680202-c86f0e12f086?w=800&q=80',
    
    // RAM
    'Corsair Vengeance RGB DDR5 32GB' => 'https://images.unsplash.com/photo-1541893378661-042f0ca67e81?w=800&q=80',
    'G.Skill Trident Z5 RGB 64GB' => 'https://images.unsplash.com/photo-1562976540-1502c2145186?w=800&q=80',
    'Kingston Fury Beast DDR5 32GB' => 'https://images.unsplash.com/photo-1541893378661-042f0ca67e81?w=800&q=80',
    
    // Storage (SSD/HDD)
    'Samsung 990 PRO 2TB' => 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?w=800&q=80',
    'WD Black SN850X 1TB' => 'https://images.unsplash.com/photo-1531492746076-161ca9bcad58?w=800&q=80',
    'Crucial P5 Plus 2TB' => 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?w=800&q=80',
    
    // Power Supplies
    'Corsair RM1000x' => 'https://images.unsplash.com/photo-1587202372616-b43abea06c2a?w=800&q=80',
    'EVGA SuperNOVA 850 G6' => 'https://images.unsplash.com/photo-1587202372583-49330a15584d?w=800&q=80',
    
    // PC Cases
    'NZXT H510 Elite' => 'https://images.unsplash.com/photo-1587202372634-32bd2d0e14ad?w=800&q=80',
    'Lian Li O11 Dynamic' => 'https://images.unsplash.com/photo-1587202372616-b43abea06c2a?w=800&q=80',
    'Fractal Design Meshify C' => 'https://images.unsplash.com/photo-1587202372634-32bd2d0e14ad?w=800&q=80',
    
    // Peripherals
    'Logitech G502 HERO' => 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=800&q=80',
    'Razer BlackWidow V3' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?w=800&q=80',
    'SteelSeries Arctis 7' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800&q=80',
];

echo "Starting to add product images from Unsplash...\n\n";

$products = Product::all();
$updatedCount = 0;

foreach ($products as $product) {
    // Check if product already has an image
    $existingImage = ProductImage::where('product_id', $product->id)->first();
    
    if ($existingImage) {
        echo "⏭️  Skipping '{$product->name}' - already has image\n";
        continue;
    }
    
    // Try to find a matching image URL
    $imageUrl = null;
    
    // Exact match
    if (isset($productImages[$product->name])) {
        $imageUrl = $productImages[$product->name];
    } else {
        // Partial match - find similar product
        foreach ($productImages as $productName => $url) {
            if (stripos($product->name, $productName) !== false || stripos($productName, $product->name) !== false) {
                $imageUrl = $url;
                break;
            }
        }
    }
    
    // Generic fallback based on category
    if (!$imageUrl) {
        $categoryName = $product->category->name ?? '';
        
        if (stripos($categoryName, 'monitor') !== false) {
            $imageUrl = 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=800&q=80';
        } elseif (stripos($categoryName, 'processor') !== false || stripos($categoryName, 'cpu') !== false) {
            $imageUrl = 'https://images.unsplash.com/photo-1555617981-dac3880eac6e?w=800&q=80';
        } elseif (stripos($categoryName, 'graphics') !== false || stripos($categoryName, 'gpu') !== false) {
            $imageUrl = 'https://images.unsplash.com/photo-1591488320449-011701bb6704?w=800&q=80';
        } elseif (stripos($categoryName, 'motherboard') !== false) {
            $imageUrl = 'https://images.unsplash.com/photo-1555680202-c86f0e12f086?w=800&q=80';
        } elseif (stripos($categoryName, 'ram') !== false || stripos($categoryName, 'memory') !== false) {
            $imageUrl = 'https://images.unsplash.com/photo-1541893378661-042f0ca67e81?w=800&q=80';
        } elseif (stripos($categoryName, 'storage') !== false || stripos($categoryName, 'ssd') !== false || stripos($categoryName, 'hdd') !== false) {
            $imageUrl = 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?w=800&q=80';
        } elseif (stripos($categoryName, 'power') !== false || stripos($categoryName, 'psu') !== false) {
            $imageUrl = 'https://images.unsplash.com/photo-1587202372616-b43abea06c2a?w=800&q=80';
        } elseif (stripos($categoryName, 'case') !== false || stripos($categoryName, 'casing') !== false) {
            $imageUrl = 'https://images.unsplash.com/photo-1587202372634-32bd2d0e14ad?w=800&q=80';
        } elseif (stripos($categoryName, 'peripheral') !== false || stripos($categoryName, 'mouse') !== false || stripos($categoryName, 'keyboard') !== false) {
            $imageUrl = 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=800&q=80';
        } else {
            // Generic tech product image
            $imageUrl = 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&q=80';
        }
    }
    
    // Create the product image
    ProductImage::create([
        'product_id' => $product->id,
        'image_url' => $imageUrl,
        'image_path' => null,
        'is_primary' => true,
    ]);
    
    $updatedCount++;
    echo "✅ Added image for '{$product->name}'\n";
}

echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "✨ Successfully added images to {$updatedCount} products!\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
