<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'images']);
        
        // Search
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Category Filter (supports slug or ID)
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                if (is_numeric($request->category)) {
                    $q->where('id', $request->category);
                } else {
                    $q->where('slug', $request->category);
                }
            });
        }

        // Brand Filter
        if ($request->has('brand')) {
            $query->whereHas('brand', function($q) use ($request) {
                if (is_numeric($request->brand)) {
                    $q->where('id', $request->brand);
                } else {
                    $q->where('name', $request->brand);
                }
            });
        }

        // Price Range
        if ($request->has('min_price')) {
            $query->where('regular_price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('regular_price', '<=', $request->max_price);
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('regular_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('regular_price', 'desc');
                break;
            case 'popular':
                $query->orderBy('id', 'asc'); // Basic popular for now
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $products = $query->paginate($request->get('per_page', 12));
        
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required|string',
            'slug' => 'required|string|unique:products,slug',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'regular_price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'stock_quantity' => 'required|integer',
            'status' => 'required|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|max:2048',
            'image_urls' => 'nullable|array',
            'image_urls.*' => 'nullable|url'
        ]);

        $product = Product::create(\Illuminate\Support\Arr::except($fields, ['image_url', 'image_file', 'images', 'image_urls']));

        $imageCount = 0;

        // Handle single image upload (backward compatibility)
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products', 'public');
            $product->images()->create([
                'image_path' => $path,
                'is_primary' => 1,
                'display_order' => $imageCount++
            ]);
        } elseif ($request->image_url) {
            $product->images()->create([
                'image_url' => $request->image_url,
                'is_primary' => 1,
                'display_order' => $imageCount++
            ]);
        }

        // Handle multiple file uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $imageCount === 0 ? 1 : 0,
                    'display_order' => $imageCount++
                ]);
            }
        }

        // Handle multiple URL uploads
        if ($request->has('image_urls')) {
            foreach ($request->image_urls as $url) {
                if (!empty($url)) {
                    $product->images()->create([
                        'image_url' => $url,
                        'is_primary' => $imageCount === 0 ? 1 : 0,
                        'display_order' => $imageCount++
                    ]);
                }
            }
        }

        return response()->json($product->load('images'), 201);
    }

    public function show($id)
    {
        return Product::with(['category', 'brand', 'images', 'variants'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $fields = $request->validate([
            'name' => 'required|string',
            'slug' => 'required|string|unique:products,slug,' . $id,
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'regular_price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'stock_quantity' => 'required|integer',
            'status' => 'required|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|max:2048',
            'image_urls' => 'nullable|array',
            'image_urls.*' => 'nullable|url'
        ]);

        $product->update(\Illuminate\Support\Arr::except($fields, ['image_url', 'image_file', 'images', 'image_urls']));

        $maxOrder = $product->images()->max('display_order') ?? 0;

        // Handle single file upload (backward compatibility)
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products', 'public');
            $product->images()->create([
                'image_path' => $path,
                'is_primary' => $product->images()->count() === 0 ? 1 : 0,
                'display_order' => ++$maxOrder
            ]);
        } elseif ($request->image_url) {
            $product->images()->create([
                'image_url' => $request->image_url,
                'is_primary' => $product->images()->count() === 0 ? 1 : 0,
                'display_order' => ++$maxOrder
            ]);
        }

        // Handle multiple file uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $product->images()->count() === 0 ? 1 : 0,
                    'display_order' => ++$maxOrder
                ]);
            }
        }

        // Handle multiple URL uploads
        if ($request->has('image_urls')) {
            foreach ($request->image_urls as $url) {
                if (!empty($url)) {
                    $product->images()->create([
                        'image_url' => $url,
                        'is_primary' => $product->images()->count() === 0 ? 1 : 0,
                        'display_order' => ++$maxOrder
                    ]);
                }
            }
        }

        return response()->json($product->load('images'));
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->images()->delete();
        $product->delete();
        return response()->json(['message' => 'Product deleted']);
    }
}
