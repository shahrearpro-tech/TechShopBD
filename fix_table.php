<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Fixing product_images table structure...\n\n";

try {
    // Make image_path nullable
    DB::statement('ALTER TABLE product_images MODIFY COLUMN image_path VARCHAR(255) NULL');
    echo "✅ Made image_path nullable\n";
} catch (\Exception $e) {
    echo "⚠️  image_path: " . $e->getMessage() . "\n";
}

echo "\n✅ Product images table structure fixed!\n";
echo "You can now run: php add_product_images.php\n";
