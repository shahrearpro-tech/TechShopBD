<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = Illuminate\Http\Request::capture());

\App\Models\Slider::create([
    'title' => 'Revolutionize Your Setup',
    'subtitle' => 'Premium PC components for the ultimate gaming experience',
    'image_path' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&q=80&w=1920',
    'link' => '/products',
    'is_active' => true,
    'display_order' => 1
]);

echo "Sample slider inserted successfully.\n";
echo "Total Sliders: " . \App\Models\Slider::count() . "\n";
