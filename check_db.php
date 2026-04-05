<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ProductImage;

$image = ProductImage::first();
if ($image) {
    echo "Product Image data:\n";
    print_r($image->toArray());
} else {
    echo "No images found in product_images table.\n";
}
