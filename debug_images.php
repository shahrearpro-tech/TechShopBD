<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\DB;

echo "=== Product Image Debug Report ===\n\n";

// Check if table exists
try {
    $tableExists = DB::select("SHOW TABLES LIKE 'product_images'");
    echo "✅ product_images table exists: " . (count($tableExists) > 0 ? "YES" : "NO") . "\n";
} catch (\Exception $e) {
    echo "❌ Error checking table: " . $e->getMessage() . "\n";
}

// Count records
try {
    $imageCount = ProductImage::count();
    $productCount = Product::count();
    echo "📊 Total Products: $productCount\n";
    echo "📊 Total Product Images: $imageCount\n\n";
} catch (\Exception $e) {
    echo "❌ Error counting: " . $e->getMessage() . "\n";
}

// Show first 5 products with their images
echo "=== First 5 Products ===\n";
try {
    $products = Product::with('images')->limit(5)->get();
    
    foreach ($products as $product) {
        echo "\nProduct: {$product->name}\n";
        echo "  ID: {$product->id}\n";
        echo "  Images Count: " . $product->images->count() . "\n";
        
        if ($product->images->count() > 0) {
            foreach ($product->images as $img) {
                echo "    - URL: " . ($img->image_url ?? 'NULL') . "\n";
                echo "      Path: " . ($img->image_path ?? 'NULL') . "\n";
            }
        } else {
            echo "    (No images)\n";
        }
    }
} catch (\Exception $e) {
    echo "❌ Error fetching products: " . $e->getMessage() . "\n";
}

echo "\n=== End of Report ===\n";
