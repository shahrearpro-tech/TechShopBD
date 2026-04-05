<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = Illuminate\Http\Request::capture());

echo "Slider Count: " . \App\Models\Slider::count() . "\n";
echo "Active Sliders: " . \App\Models\Slider::where('is_active', 1)->count() . "\n";
foreach(\App\Models\Slider::all() as $s) {
    echo "ID: {$s->id}, Title: {$s->title}, Active: {$s->is_active}, Path: {$s->image_path}\n";
}
