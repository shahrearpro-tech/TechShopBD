<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductImage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Brands
        $asus = Brand::create(['name' => 'ASUS', 'slug' => 'asus', 'logo' => 'https://example.com/asus.png']);
        $msi = Brand::create(['name' => 'MSI', 'slug' => 'msi', 'logo' => 'https://example.com/msi.png']);
        $intel = Brand::create(['name' => 'Intel', 'slug' => 'intel', 'logo' => 'https://example.com/intel.png']);
        $amd = Brand::create(['name' => 'AMD', 'slug' => 'amd', 'logo' => 'https://example.com/amd.png']);
        $corsair = Brand::create(['name' => 'Corsair', 'slug' => 'corsair', 'logo' => 'https://example.com/corsair.png']);
        $logitech = Brand::create(['name' => 'Logitech', 'slug' => 'logitech', 'logo' => 'https://example.com/logitech.png']);

        // 2. Create Categories
        $processors = Category::create(['name' => 'Processors', 'slug' => 'processors', 'image' => 'https://example.com/cpu.png']);
        $motherboards = Category::create(['name' => 'Motherboards', 'slug' => 'motherboards', 'image' => 'https://example.com/mb.png']);
        $ram = Category::create(['name' => 'RAM', 'slug' => 'ram', 'image' => 'https://example.com/ram.png']);
        $gpu = Category::create(['name' => 'Graphics Card', 'slug' => 'graphics-card', 'image' => 'https://example.com/gpu.png']);
        $monitors = Category::create(['name' => 'Monitors', 'slug' => 'monitors', 'image' => 'https://example.com/monitor.png']);
        $peripherals = Category::create(['name' => 'Peripherals', 'slug' => 'peripherals', 'image' => 'https://example.com/peripherals.png']);

        // 3. Create Products (Just base products first, components come later via PcComponentSeeder or shared logic)
        
        // Monitor (Non-component product example)
        $monitor = Product::create([
            'name' => 'ASUS TUF Gaming VG27AQ',
            'slug' => 'asus-tuf-gaming-vg27aq',
            'brand_id' => $asus->id,
            'category_id' => $monitors->id,
            'regular_price' => 350.00,
            'stock_quantity' => 20,
            'stock_status' => 'instock',
            'short_description' => '27 inch WQHD (2560x1440) IPS 165Hz Gaming Monitor',
            'long_description' => 'ASUS TUF Gaming VG27AQ is a 27-inch WQHD (2560x1440) HDR IPS display with an ultrafast 165Hz refresh rate designed for professional gamers and those seeking immersive gameplay.',
            'is_featured' => true,
        ]);
        ProductImage::create([
            'product_id' => $monitor->id,
            'image_path' => 'https://m.media-amazon.com/images/I/71K84j2O8wL._AC_SL1500_.jpg',
            'image_type' => 'main',
            'display_order' => 0
        ]);

        // Mouse (Non-component)
        $mouse = Product::create([
            'name' => 'Logitech G502 HERO',
            'slug' => 'logitech-g502-hero',
            'brand_id' => $logitech->id,
            'category_id' => $peripherals->id,
            'regular_price' => 49.99,
            'stock_quantity' => 100,
            'is_best_seller' => true,
            'short_description' => 'High Performance Gaming Mouse',
            'long_description' => 'Logitech G502 HERO High Performance Gaming Mouse.',
        ]);
        ProductImage::create([
            'product_id' => $mouse->id,
            'image_path' => 'https://m.media-amazon.com/images/I/61mpMH5TzkL._AC_SL1500_.jpg',
            'image_type' => 'main',
            'display_order' => 0
        ]);
    }
}
