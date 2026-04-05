<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Product;

echo json_encode(
    Product::with(['category', 'brand', 'images'])->first()->toArray(),
    JSON_PRETTY_PRINT
);
