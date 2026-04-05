<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;

class ProductImageController extends Controller
{
    /**
     * Upload and attach new images to a product
     */
    public function store(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|max:2048',
            'image_urls' => 'nullable|array',
            'image_urls.*' => 'nullable|url'
        ]);

        $uploadedImages = [];
        $maxOrder = $product->images()->max('display_order') ?? 0;

        // Handle file uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                $maxOrder++;
                
                $image = $product->images()->create([
                    'image_path' => $path,
                    'display_order' => $maxOrder,
                    'is_primary' => $product->images()->count() === 0 ? 1 : 0
                ]);
                
                $uploadedImages[] = $image;
            }
        }

        // Handle URL uploads
        if ($request->has('image_urls')) {
            foreach ($request->image_urls as $url) {
                if (!empty($url)) {
                    $maxOrder++;
                    
                    $image = $product->images()->create([
                        'image_url' => $url,
                        'display_order' => $maxOrder,
                        'is_primary' => $product->images()->count() === 0 ? 1 : 0
                    ]);
                    
                    $uploadedImages[] = $image;
                }
            }
        }

        return response()->json([
            'message' => 'Images uploaded successfully',
            'images' => $uploadedImages
        ], 201);
    }

    /**
     * Delete individual image
     */
    public function destroy($productId, $imageId)
    {
        $product = Product::findOrFail($productId);
        $image = ProductImage::where('product_id', $productId)
            ->where('id', $imageId)
            ->firstOrFail();

        // If deleting primary image, set another as primary
        if ($image->is_primary) {
            $nextImage = $product->images()
                ->where('id', '!=', $imageId)
                ->orderBy('display_order')
                ->first();
            
            if ($nextImage) {
                $nextImage->update(['is_primary' => 1]);
            }
        }

        // Delete file if it exists
        if ($image->image_path && \Storage::disk('public')->exists($image->image_path)) {
            \Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return response()->json([
            'message' => 'Image deleted successfully'
        ]);
    }

    /**
     * Update image order via drag-and-drop
     */
    public function reorder(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        $request->validate([
            'images' => 'required|array',
            'images.*.id' => 'required|exists:product_images,id',
            'images.*.display_order' => 'required|integer'
        ]);

        foreach ($request->images as $imageData) {
            ProductImage::where('id', $imageData['id'])
                ->where('product_id', $productId)
                ->update(['display_order' => $imageData['display_order']]);
        }

        return response()->json([
            'message' => 'Images reordered successfully',
            'images' => $product->images()->orderBy('display_order')->get()
        ]);
    }

    /**
     * Set image as primary
     */
    public function setPrimary($productId, $imageId)
    {
        $product = Product::findOrFail($productId);
        
        // Remove primary from all images
        $product->images()->update(['is_primary' => 0]);
        
        // Set new primary
        $image = ProductImage::where('product_id', $productId)
            ->where('id', $imageId)
            ->firstOrFail();
        
        $image->update(['is_primary' => 1]);

        return response()->json([
            'message' => 'Primary image updated successfully',
            'image' => $image
        ]);
    }
}
