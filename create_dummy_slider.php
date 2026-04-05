<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = Illuminate\Http\Request::capture());

// Create a dummy slider if none exist
if (\App\Models\Slider::count() === 0) {
    \App\Models\Slider::create([
        'title' => 'Test Slider',
        'subtitle' => 'This is a test subtitle',
        'image_path' => 'sliders/test.jpg', // Path might not exist, but let's test DB first
        'is_active' => true,
        'display_order' => 0
    ]);
    echo "Dummy slider created.\n";
} else {
    echo "Sliders already exist.\n";
}
