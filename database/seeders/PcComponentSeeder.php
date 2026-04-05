<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\PcComponent;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductImage;

class PcComponentSeeder extends Seeder
{
    public function run(): void
    {
        $intel = Brand::where('slug', 'intel')->first() ?? Brand::create(['name' => 'Intel', 'slug' => 'intel']);
        $amd = Brand::where('slug', 'amd')->first() ?? Brand::create(['name' => 'AMD', 'slug' => 'amd']);
        $asus = Brand::where('slug', 'asus')->first() ?? Brand::create(['name' => 'ASUS', 'slug' => 'asus']);
        $corsair = Brand::where('slug', 'corsair')->first() ?? Brand::create(['name' => 'Corsair', 'slug' => 'corsair']);
        $msi = Brand::where('slug', 'msi')->first() ?? Brand::create(['name' => 'MSI', 'slug' => 'msi']);

        $processors = Category::where('slug', 'processors')->first() ?? Category::create(['name' => 'Processors', 'slug' => 'processors']);
        $motherboards = Category::where('slug', 'motherboards')->first() ?? Category::create(['name' => 'Motherboards', 'slug' => 'motherboards']);
        $ram = Category::where('slug', 'ram')->first() ?? Category::create(['name' => 'RAM', 'slug' => 'ram']);
        $gpu = Category::where('slug', 'graphics-card')->first() ?? Category::create(['name' => 'Graphics Card', 'slug' => 'graphics-card']);

        // --- CPUs --- //
        
        // Intel i9-13900K
        $i9 = Product::create([
            'name' => 'Intel Core i9-13900K',
            'slug' => 'intel-core-i9-13900k',
            'brand_id' => $intel->id,
            'category_id' => $processors->id,
            'regular_price' => 589.99,
            'stock_quantity' => 50,
            'short_description' => '24 Cores (8P+16E), up to 5.8 GHz',
            'is_featured' => true,
        ]);
        ProductImage::create(['product_id' => $i9->id, 'image_path' => 'https://m.media-amazon.com/images/I/61K09FkD-sL._AC_SL1200_.jpg']);
        PcComponent::create([
            'product_id' => $i9->id,
            'component_type' => 'processor',
            'compatibility_info' => ['socket' => 'LGA1700'],
            'socket_type' => 'LGA1700',
            'wattage' => 125
        ]);

        // AMD Ryzen 9 7950X
        $r9 = Product::create([
            'name' => 'AMD Ryzen 9 7950X',
            'slug' => 'amd-ryzen-9-7950x',
            'brand_id' => $amd->id,
            'category_id' => $processors->id,
            'regular_price' => 549.99,
            'stock_quantity' => 45,
            'short_description' => '16 Cores, 32 Threads, up to 5.7 GHz',
            'is_featured' => true,
        ]);
        ProductImage::create(['product_id' => $r9->id, 'image_path' => 'https://m.media-amazon.com/images/I/51jPJ+6-2EL._AC_SL1000_.jpg']);
        PcComponent::create([
            'product_id' => $r9->id,
            'component_type' => 'processor',
            'compatibility_info' => ['socket' => 'AM5'],
            'socket_type' => 'AM5',
            'wattage' => 170
        ]);

        // --- Motherboards --- //

        // ASUS ROG MAXIMUS Z790 HERO (Intel)
        $z790 = Product::create([
            'name' => 'ASUS ROG Maximus Z790 Hero',
            'slug' => 'asus-rog-maximus-z790-hero',
            'brand_id' => $asus->id,
            'category_id' => $motherboards->id,
            'regular_price' => 629.99,
            'stock_quantity' => 25,
            'short_description' => 'Intel Z790 LGA 1700 ATX Motherboard',
        ]);
        ProductImage::create(['product_id' => $z790->id, 'image_path' => 'https://m.media-amazon.com/images/I/81xLTrp0+AL._AC_SL1500_.jpg']);
        PcComponent::create([
            'product_id' => $z790->id,
            'component_type' => 'motherboard',
            'compatibility_info' => ['socket' => 'LGA1700'], // Compatible with i9
            'socket_type' => 'LGA1700',
            'form_factor' => 'ATX'
        ]);

        // MSI MPG X670E CARBON WIFI (AMD)
        $x670 = Product::create([
            'name' => 'MSI MPG X670E Carbon WiFi',
            'slug' => 'msi-mpg-x670e-carbon-wifi',
            'brand_id' => $msi->id,
            'category_id' => $motherboards->id,
            'regular_price' => 479.99,
            'stock_quantity' => 30,
            'short_description' => 'AMD X670E AM5 ATX Motherboard',
        ]);
        ProductImage::create(['product_id' => $x670->id, 'image_path' => 'https://m.media-amazon.com/images/I/81I-G+4qDPL._AC_SL1500_.jpg']);
        PcComponent::create([
            'product_id' => $x670->id,
            'component_type' => 'motherboard',
            'compatibility_info' => ['socket' => 'AM5'], // Compatible with Ryzen 9
            'socket_type' => 'AM5',
            'form_factor' => 'ATX'
        ]);

         // --- RAM --- //
         $ram1 = Product::create([
            'name' => 'Corsair Vengeance RGB DDR5 32GB',
            'slug' => 'corsair-vengeance-rgb-ddr5-32gb',
            'brand_id' => $corsair->id,
            'category_id' => $ram->id,
            'regular_price' => 149.99,
            'stock_quantity' => 60,
            'short_description' => 'DDR5 32GB (2x16GB) 6000MHz C36',
        ]);
        ProductImage::create(['product_id' => $ram1->id, 'image_path' => 'https://m.media-amazon.com/images/I/61Nl-tJj6oL._AC_SL1500_.jpg']);
        PcComponent::create([
            'product_id' => $ram1->id,
            'component_type' => 'ram',
            'compatibility_info' => ['type' => 'DDR5'],
            'memory_type' => 'DDR5',
        ]);

        // --- GPU --- //
        $rtx4090 = Product::create([
            'name' => 'ASUS ROG Strix GeForce RTX 4090 OC',
            'slug' => 'asus-rog-strix-rtx-4090-oc',
            'brand_id' => $asus->id,
            'category_id' => $gpu->id,
            'regular_price' => 1999.99,
            'stock_quantity' => 10,
            'short_description' => '24GB GDDR6X',
            'is_featured' => true,
        ]);
        ProductImage::create(['product_id' => $rtx4090->id, 'image_path' => 'https://m.media-amazon.com/images/I/81I-G+4qDPL._AC_SL1500_.jpg']); // Placeholder img
        PcComponent::create([
            'product_id' => $rtx4090->id,
            'component_type' => 'gpu',
            'wattage' => 450
        ]);

        // --- Storage --- //
        $storage = Category::where('slug', 'storage')->first() ?? Category::create(['name' => 'Storage', 'slug' => 'storage']);
        
        $nvme = Product::create([
            'name' => 'Samsung 990 Pro 2TB NVMe SSD',
            'slug' => 'samsung-990-pro-2tb',
            'brand_id' => $asus->id, // Using existing brand for simplicity
            'category_id' => $storage->id,
            'regular_price' => 199.99,
            'stock_quantity' => 40,
            'short_description' => '2TB PCIe 4.0 NVMe M.2 SSD',
        ]);
        ProductImage::create(['product_id' => $nvme->id, 'image_path' => 'https://m.media-amazon.com/images/I/71rO+P9PhLL._AC_SL1500_.jpg']);
        PcComponent::create([
            'product_id' => $nvme->id,
            'component_type' => 'storage',
            'storage_capacity' => '2TB',
        ]);

        // --- Power Supply --- //
        $psu = Category::where('slug', 'power-supply')->first() ?? Category::create(['name' => 'Power Supply', 'slug' => 'power-supply']);
        
        $psu850 = Product::create([
            'name' => 'Corsair RM850x 850W 80+ Gold',
            'slug' => 'corsair-rm850x-850w',
            'brand_id' => $corsair->id,
            'category_id' => $psu->id,
            'regular_price' => 139.99,
            'stock_quantity' => 35,
            'short_description' => '850W Modular Power Supply',
        ]);
        ProductImage::create(['product_id' => $psu850->id, 'image_path' => 'https://m.media-amazon.com/images/I/71nNGkS3TFL._AC_SL1500_.jpg']);
        PcComponent::create([
            'product_id' => $psu850->id,
            'component_type' => 'powersupply',
            'wattage' => 850,
        ]);

        // --- Casing --- //
        $cases = Category::where('slug', 'cases')->first() ?? Category::create(['name' => 'Cases', 'slug' => 'cases']);
        
        $case1 = Product::create([
            'name' => 'NZXT H510 Elite Mid Tower',
            'slug' => 'nzxt-h510-elite',
            'brand_id' => $asus->id,
            'category_id' => $cases->id,
            'regular_price' => 149.99,
            'stock_quantity' => 20,
            'short_description' => 'Tempered Glass Mid Tower Case',
        ]);
        ProductImage::create(['product_id' => $case1->id, 'image_path' => 'https://m.media-amazon.com/images/I/71bI9C0GtfL._AC_SL1500_.jpg']);
        PcComponent::create([
            'product_id' => $case1->id,
            'component_type' => 'casing',
            'form_factor' => 'Mid Tower',
        ]);
    }
}
