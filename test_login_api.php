<?php

use Illuminate\Support\Facades\Http;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test Login
$response = Http::post('http://localhost:8000/api/login', [
    'email' => 'admin@example.com',
    'password' => 'password',
]);

echo "Status: " . $response->status() . "\n";
echo "Body: " . json_encode($response->json(), JSON_PRETTY_PRINT) . "\n";
