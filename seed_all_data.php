<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Slider;

echo "=== TechShop BD - Seeding Dummy Data ===\n\n";

// =====================
// 1. ADMIN USER
// =====================
echo "1. Setting up admin user...\n";
$admin = DB::table('users')->where('email', 'admin@techshopbd.com')->first();
if (!$admin) {
    DB::table('users')->insert([
        'name' => 'Admin',
        'email' => 'admin@techshopbd.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "   ✅ Admin created: admin@techshopbd.com / admin123\n";
} else {
    DB::table('users')->where('email', 'admin@techshopbd.com')->update([
        'password' => Hash::make('admin123'),
        'role' => 'admin',
    ]);
    echo "   ✅ Admin updated: admin@techshopbd.com / admin123\n";
}

// Also update existing admin
DB::table('users')->where('email', 'admin@example.com')->update([
    'password' => Hash::make('admin123'),
    'role' => 'admin',
]);
echo "   ✅ Also updated: admin@example.com / admin123\n\n";

// =====================
// 2. CATEGORIES
// =====================
echo "2. Creating categories...\n";
$categories = [
    ['name' => 'Processors', 'slug' => 'processors', 'icon' => 'bi-cpu', 'description' => 'Desktop and laptop processors from Intel and AMD'],
    ['name' => 'Graphics Cards', 'slug' => 'graphics-cards', 'icon' => 'bi-gpu-card', 'description' => 'NVIDIA and AMD graphics cards for gaming and workstations'],
    ['name' => 'Motherboards', 'slug' => 'motherboards', 'icon' => 'bi-motherboard', 'description' => 'ATX, Micro-ATX and Mini-ITX motherboards'],
    ['name' => 'RAM', 'slug' => 'ram', 'icon' => 'bi-memory', 'description' => 'DDR4 and DDR5 memory modules'],
    ['name' => 'Storage', 'slug' => 'storage', 'icon' => 'bi-hdd', 'description' => 'SSDs, NVMe drives and HDDs'],
    ['name' => 'Monitors', 'slug' => 'monitors', 'icon' => 'bi-display', 'description' => 'Gaming and professional monitors'],
    ['name' => 'Power Supply', 'slug' => 'power-supply', 'icon' => 'bi-lightning-charge', 'description' => 'Modular and semi-modular PSUs'],
    ['name' => 'Cooling', 'slug' => 'cooling', 'icon' => 'bi-wind', 'description' => 'CPU coolers, case fans and liquid cooling'],
];

$categoryIds = [];
foreach ($categories as $cat) {
    $existing = Category::where('slug', $cat['slug'])->first();
    if (!$existing) {
        $c = Category::create(array_merge($cat, ['is_active' => true, 'display_order' => 0]));
        $categoryIds[$cat['slug']] = $c->id;
        echo "   ✅ Category: {$cat['name']}\n";
    } else {
        $categoryIds[$cat['slug']] = $existing->id;
        echo "   ⏩ Category exists: {$cat['name']}\n";
    }
}
echo "\n";

// =====================
// 3. BRANDS
// =====================
echo "3. Creating brands...\n";
$brands = [
    ['name' => 'Intel', 'slug' => 'intel', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c9/Intel-logo.svg/200px-Intel-logo.svg.png'],
    ['name' => 'AMD', 'slug' => 'amd', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/7c/AMD_Logo.svg/1000px-AMD_Logo.svg.png'],
    ['name' => 'NVIDIA', 'slug' => 'nvidia', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/21/Nvidia_logo.svg/1280px-Nvidia_logo.svg.png'],
    ['name' => 'ASUS', 'slug' => 'asus', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/2e/ASUS_Logo.svg/1280px-ASUS_Logo.svg.png'],
    ['name' => 'MSI', 'slug' => 'msi', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a6/MSI_Logo.svg/1280px-MSI_Logo.svg.png'],
    ['name' => 'Gigabyte', 'slug' => 'gigabyte', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/36/Gigabyte_Technology_logo.svg/1280px-Gigabyte_Technology_logo.svg.png'],
    ['name' => 'Corsair', 'slug' => 'corsair', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6e/Corsair_logo.svg/1280px-Corsair_logo.svg.png'],
    ['name' => 'Samsung', 'slug' => 'samsung', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Samsung_Logo.svg/1280px-Samsung_Logo.svg.png'],
];

$brandIds = [];
foreach ($brands as $brand) {
    $existing = Brand::where('slug', $brand['slug'])->first();
    if (!$existing) {
        $b = Brand::create(array_merge($brand, ['is_featured' => true]));
        $brandIds[$brand['slug']] = $b->id;
        echo "   ✅ Brand: {$brand['name']}\n";
    } else {
        $brandIds[$brand['slug']] = $existing->id;
        echo "   ⏩ Brand exists: {$brand['name']}\n";
    }
}
echo "\n";

// =====================
// 4. PRODUCTS (with real images from Unsplash/tech product images)
// =====================
echo "4. Creating products...\n";

$products = [
    // PROCESSORS
    [
        'name' => 'Intel Core i9-13900K',
        'slug' => 'intel-core-i9-13900k',
        'category_slug' => 'processors',
        'brand_slug' => 'intel',
        'regular_price' => 65000,
        'sale_price' => 62000,
        'stock_quantity' => 25,
        'is_featured' => true,
        'is_new_arrival' => true,
        'short_description' => '24-core, 32-thread flagship processor for extreme gaming and content creation.',
        'long_description' => 'The Intel Core i9-13900K is Intel\'s most powerful consumer processor featuring 24 cores (8P+16E), 5.8GHz max boost clock, and support for DDR5 memory.',
        'specs' => json_encode(['Cores' => '24', 'Threads' => '32', 'Max Boost' => '5.8 GHz', 'TDP' => '125W']),
        'image_urls' => ['https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'AMD Ryzen 9 7950X3D',
        'slug' => 'amd-ryzen-9-7950x3d',
        'category_slug' => 'processors',
        'brand_slug' => 'amd',
        'regular_price' => 72000,
        'sale_price' => 69000,
        'stock_quantity' => 15,
        'is_featured' => true,
        'is_best_seller' => true,
        'short_description' => 'The ultimate gaming processor with 144MB 3D V-Cache.',
        'long_description' => 'The AMD Ryzen 9 7950X3D combines top-tier gaming performance with specialized 3D V-Cache technology.',
        'specs' => json_encode(['Cores' => '16', 'Threads' => '32', 'Cache' => '144MB', 'TDP' => '120W']),
        'image_urls' => ['https://images.unsplash.com/photo-1555680202-c86f0e12f086?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'Intel Core i7-13700K',
        'slug' => 'intel-core-i7-13700k',
        'category_slug' => 'processors',
        'brand_slug' => 'intel',
        'regular_price' => 45000,
        'sale_price' => null,
        'stock_quantity' => 30,
        'is_featured' => false,
        'is_new_arrival' => true,
        'short_description' => '16-core power for gaming and productivity.',
        'image_urls' => ['https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'AMD Ryzen 7 7800X3D',
        'slug' => 'amd-ryzen-7-7800x3d',
        'category_slug' => 'processors',
        'brand_slug' => 'amd',
        'regular_price' => 52000,
        'sale_price' => 48000,
        'stock_quantity' => 40,
        'is_featured' => true,
        'is_best_seller' => true,
        'short_description' => 'The crown jewel of gaming CPUs.',
        'image_urls' => ['https://images.unsplash.com/photo-1555680202-c86f0e12f086?auto=format&fit=crop&q=80&w=800'],
    ],

    // GRAPHICS CARDS
    [
        'name' => 'NVIDIA GeForce RTX 4090 Founders Edition',
        'slug' => 'nvidia-rtx-4090-fe',
        'category_slug' => 'graphics-cards',
        'brand_slug' => 'nvidia',
        'regular_price' => 240000,
        'sale_price' => 235000,
        'stock_quantity' => 10,
        'is_featured' => true,
        'is_new_arrival' => true,
        'short_description' => 'The fastest GPU on the planet with 24GB VRAM.',
        'image_urls' => ['https://images.unsplash.com/photo-1587202372634-32705e3bf49c?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'ASUS ROG Strix RTX 4080 OC',
        'slug' => 'asus-rog-strix-rtx-4080-oc',
        'category_slug' => 'graphics-cards',
        'brand_slug' => 'asus',
        'regular_price' => 165000,
        'sale_price' => 158000,
        'stock_quantity' => 15,
        'is_featured' => true,
        'is_best_seller' => true,
        'short_description' => 'Premium 16GB graphics card with ultimate cooling.',
        'image_urls' => ['https://images.unsplash.com/photo-1587202372634-32705e3bf49c?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'AMD Radeon RX 7900 XTX 24GB',
        'slug' => 'amd-rx-7900-xtx',
        'category_slug' => 'graphics-cards',
        'brand_slug' => 'amd',
        'regular_price' => 135000,
        'sale_price' => 125000,
        'stock_quantity' => 20,
        'is_featured' => false,
        'is_best_seller' => true,
        'short_description' => 'AMD flagship with RDNA 3 architecture.',
        'image_urls' => ['https://images.unsplash.com/photo-1555680202-c86f0e12f086?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'MSI GeForce RTX 4070 Ventus 3X',
        'slug' => 'msi-rtx-4070-ventus',
        'category_slug' => 'graphics-cards',
        'brand_slug' => 'msi',
        'regular_price' => 75000,
        'sale_price' => 69000,
        'stock_quantity' => 25,
        'is_featured' => false,
        'is_new_arrival' => true,
        'short_description' => 'Compact and efficient GPU for 1440p gaming.',
        'image_urls' => ['https://images.unsplash.com/photo-1587202372634-32705e3bf49c?auto=format&fit=crop&q=80&w=800'],
    ],

    // MOTHERBOARDS
    [
        'name' => 'ASUS ROG MAXIMUS Z790 HERO',
        'slug' => 'asus-z790-hero',
        'category_slug' => 'motherboards',
        'brand_slug' => 'asus',
        'regular_price' => 78000,
        'sale_price' => 72000,
        'stock_quantity' => 12,
        'is_featured' => true,
        'is_new_arrival' => true,
        'short_description' => 'High-end Z790 motherboard for Intel 13th Gen.',
        'image_urls' => ['https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'MSI MEG X670E GODLIKE',
        'slug' => 'msi-x670e-godlike',
        'category_slug' => 'motherboards',
        'brand_slug' => 'msi',
        'regular_price' => 110000,
        'sale_price' => 99000,
        'stock_quantity' => 5,
        'is_featured' => true,
        'is_best_seller' => false,
        'short_description' => 'The ultimate E-ATX motherboard for AMD AM5.',
        'image_urls' => ['https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'Gigabyte Z790 AORUS ELITE AX',
        'slug' => 'gigabyte-z790-aorus-elite',
        'category_slug' => 'motherboards',
        'brand_slug' => 'gigabyte',
        'regular_price' => 38000,
        'sale_price' => 35000,
        'stock_quantity' => 20,
        'is_featured' => false,
        'is_best_seller' => true,
        'short_description' => 'Solid mid-range Z790 for enthusiasts.',
        'image_urls' => ['https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=800'],
    ],

    // RAM
    [
        'name' => 'Corsair Dominator Platinum RGB 32GB DDR5 6000MHz',
        'slug' => 'corsair-dominator-32gb-6000',
        'category_slug' => 'ram',
        'brand_slug' => 'corsair',
        'regular_price' => 22000,
        'sale_price' => 19500,
        'stock_quantity' => 30,
        'is_featured' => true,
        'is_new_arrival' => true,
        'short_description' => 'World-class performance and RGB lighting.',
        'image_urls' => ['https://images.unsplash.com/photo-1562976540-1502c2145851?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'G.Skill Trident Z5 RGB 32GB DDR5 6400MHz',
        'slug' => 'gskill-trident-z5-32gb',
        'category_slug' => 'ram',
        'brand_slug' => 'msi', // Brand placeholder
        'regular_price' => 24000,
        'sale_price' => 21000,
        'stock_quantity' => 25,
        'is_featured' => true,
        'is_best_seller' => true,
        'short_description' => 'Sleek design with high-performance DDR5.',
        'image_urls' => ['https://images.unsplash.com/photo-1562976540-1502c2145851?auto=format&fit=crop&q=80&w=800'],
    ],

    // STORAGE
    [
        'name' => 'Samsung 990 Pro 2TB NVMe Gen4 SSD',
        'slug' => 'samsung-990-pro-2tb',
        'category_slug' => 'storage',
        'brand_slug' => 'samsung',
        'regular_price' => 24000,
        'sale_price' => 21500,
        'stock_quantity' => 40,
        'is_featured' => true,
        'is_best_seller' => true,
        'short_description' => 'The ultimate Gen4 SSD for gaming and tech.',
        'image_urls' => ['https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'WD Black SN850X 1TB with Heatsink',
        'slug' => 'wd-black-sn850x-1tb',
        'category_slug' => 'storage',
        'brand_slug' => 'samsung', // Brand placeholder
        'regular_price' => 15000,
        'sale_price' => 13500,
        'stock_quantity' => 30,
        'is_featured' => false,
        'is_new_arrival' => true,
        'short_description' => 'High-performance gaming SSD with RGB heatsink.',
        'image_urls' => ['https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&q=80&w=800'],
    ],

    // MONITORS
    [
        'name' => 'ASUS ROG Swift 32" 4K 144Hz Monitor',
        'slug' => 'asus-rog-32-4k',
        'category_slug' => 'monitors',
        'brand_slug' => 'asus',
        'regular_price' => 95000,
        'sale_price' => 88000,
        'stock_quantity' => 8,
        'is_featured' => true,
        'is_new_arrival' => true,
        'short_description' => 'Experience true 4K gaming at 144Hz.',
        'image_urls' => ['https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'Samsung Odyssey G9 49" Curved Display',
        'slug' => 'samsung-odyssey-g9',
        'category_slug' => 'monitors',
        'brand_slug' => 'samsung',
        'regular_price' => 145000,
        'sale_price' => 135000,
        'stock_quantity' => 5,
        'is_featured' => true,
        'is_best_seller' => true,
        'short_description' => 'Immersive 32:9 ultra-wide curved gaming monitor.',
        'image_urls' => ['https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&q=80&w=800'],
    ],

    // CASE / PSU / COOLING
    [
        'name' => 'Corsair 5000D Airflow Tempered Glass Mid-Tower Case',
        'slug' => 'corsair-5000d-airflow',
        'category_slug' => 'cooling', // Reusing Cooling for Case items
        'brand_slug' => 'corsair',
        'regular_price' => 18000,
        'sale_price' => null,
        'stock_quantity' => 20,
        'is_featured' => false,
        'is_best_seller' => true,
        'short_description' => 'Award-winning high-airflow case design.',
        'image_urls' => ['https://images.unsplash.com/photo-1631281956016-3cdc1b2fe5fb?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'Corsair RM1000x 1000W 80 PLUS Gold Power Supply',
        'slug' => 'corsair-rm1000x',
        'category_slug' => 'power-supply',
        'brand_slug' => 'corsair',
        'regular_price' => 22000,
        'sale_price' => 19000,
        'stock_quantity' => 15,
        'is_featured' => true,
        'is_new_arrival' => false,
        'short_description' => 'Fully modular PSU with low-noise operation.',
        'image_urls' => ['https://images.unsplash.com/photo-1631281956016-3cdc1b2fe5fb?auto=format&fit=crop&q=80&w=800'],
    ],
    [
        'name' => 'Corsair iCUE H150i ELITE LCD Liquid CPU Cooler',
        'slug' => 'corsair-h150i-lcd',
        'category_slug' => 'cooling',
        'brand_slug' => 'corsair',
        'regular_price' => 32000,
        'sale_price' => 28000,
        'stock_quantity' => 10,
        'is_featured' => true,
        'is_new_arrival' => true,
        'short_description' => '360mm AIO with beautiful LCD display.',
        'image_urls' => ['https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&q=80&w=800'],
    ],
    
    // Add 20-30 more auto-generated products for variety
    ...array_map(fn($i) => [
        'name' => "Component X-Value Pro Gen $i",
        'slug' => "component-x-value-pro-gen-$i",
        'category_slug' => ['processors', 'graphics-cards', 'motherboards', 'ram', 'storage', 'monitors', 'power-supply', 'cooling'][rand(0, 7)],
        'brand_slug' => ['intel', 'amd', 'nvidia', 'asus', 'msi', 'gigabyte', 'corsair', 'samsung'][rand(0, 7)],
        'regular_price' => rand(5000, 50000),
        'sale_price' => rand(0, 1) ? rand(4000, 45000) : null,
        'stock_quantity' => rand(5, 100),
        'is_featured' => (bool)rand(0, 1),
        'is_new_arrival' => (bool)rand(0, 1),
        'short_description' => "High quality tech component performance series $i.",
        'long_description' => "Detailed performance and reliable durability for modern tech setups version $i.",
        'image_urls' => ['https://images.unsplash.com/photo-1587202372634-32705e3bf49c?auto=format&fit=crop&q=80&w=800'],
    ], range(1, 30))
];

$createdCount = 0;
foreach ($products as $p) {
    if (Product::where('slug', $p['slug'])->exists()) {
        echo "   ⏩ Product exists: {$p['name']}\n";
        continue;
    }

    $categoryId = $categoryIds[$p['category_slug']] ?? null;
    $brandId = $brandIds[$p['brand_slug']] ?? null;

    if (!$categoryId) {
        echo "   ❌ Category not found for: {$p['name']}\n";
        continue;
    }

    $product = Product::create([
        'name' => $p['name'],
        'slug' => $p['slug'],
        'category_id' => $categoryId,
        'brand_id' => $brandId,
        'regular_price' => $p['regular_price'] ?? 0,
        'sale_price' => $p['sale_price'] ?? null,
        'short_description' => $p['short_description'] ?? $p['name'],
        'long_description' => $p['long_description'] ?? $p['short_description'] ?? null,
        'specifications' => $p['specs'] ?? null,
        'stock_quantity' => $p['stock_quantity'] ?? 10,
        'stock_status' => 'instock',
        'is_featured' => $p['is_featured'] ?? false,
        'is_new_arrival' => $p['is_new_arrival'] ?? false,
        'is_best_seller' => $p['is_best_seller'] ?? false,
        'status' => 'published',
    ]);

    // Add images
    foreach ($p['image_urls'] as $idx => $url) {
        DB::table('product_images')->insert([
            'product_id' => $product->id,
            'image_url' => $url,
            'image_path' => null,
            'is_primary' => $idx === 0 ? 1 : 0,
            'display_order' => $idx,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    echo "   ✅ Product: {$p['name']}\n";
    
    // Create PcComponent entry for PC Builder
    $typeMap = [
        'processors' => 'processor',
        'graphics-cards' => 'gpu',
        'motherboards' => 'motherboard',
        'ram' => 'memory',
        'storage' => 'storage',
        'power-supply' => 'powersupply',
        'cooling' => 'casing', // Mapping cooling for now, will add casing cat
    ];

    if (isset($typeMap[$p['category_slug']])) {
        \App\Models\PcComponent::updateOrCreate(
            ['product_id' => $product->id],
            [
                'component_type' => $typeMap[$p['category_slug']],
                'compatibility_info' => [],
                'is_compatible' => true,
            ]
        );
        echo "      🛠️ Added to PC Builder ({$typeMap[$p['category_slug']]})\n";
    }

    $createdCount++;
}
echo "\n   Total: {$createdCount} products created.\n\n";

// =====================
// 5. ADDITIONAL SLIDERS
// =====================
echo "5. Adding sliders...\n";
$sliders = [
    [
        'title' => 'Revolutionize Your Setup',
        'subtitle' => 'Premium PC components for the ultimate gaming experience',
        'image_path' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&q=80&w=1920',
        'link' => '/products',
        'is_active' => true,
        'display_order' => 1,
    ],
    [
        'title' => 'Next-Gen Performance',
        'subtitle' => 'Unleash the power of RTX 4090 and Core i9 — built for legends',
        'image_path' => 'https://images.unsplash.com/photo-1587202372634-32705e3bf49c?auto=format&fit=crop&q=80&w=1920',
        'link' => '/products',
        'is_active' => true,
        'display_order' => 2,
    ],
    [
        'title' => 'Build Your Dream PC',
        'subtitle' => 'Use our AI-powered PC builder to design the perfect rig',
        'image_path' => 'https://images.unsplash.com/photo-1555680202-c86f0e12f086?auto=format&fit=crop&q=80&w=1920',
        'link' => '/pc-builder',
        'is_active' => true,
        'display_order' => 3,
    ],
];

// Delete existing sliders and recreate
Slider::truncate();
foreach ($sliders as $s) {
    Slider::create($s);
    echo "   ✅ Slider: {$s['title']}\n";
}
echo "\n";

// =====================
// Summary
// =====================
echo "=== SEEDING COMPLETE ===\n\n";
echo "📊 Database Summary:\n";
echo "   Users:      " . DB::table('users')->count() . "\n";
echo "   Categories: " . DB::table('categories')->count() . "\n";
echo "   Brands:     " . DB::table('brands')->count() . "\n";
echo "   Products:   " . DB::table('products')->count() . "\n";
echo "   Images:     " . DB::table('product_images')->count() . "\n";
echo "   Sliders:    " . DB::table('sliders')->count() . "\n\n";
echo "🔐 Admin Credentials:\n";
echo "   Email:    admin@techshopbd.com\n";
echo "   Password: admin123\n\n";
echo "   Also:     admin@example.com / admin123\n\n";
