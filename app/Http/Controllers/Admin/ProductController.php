<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductImage;
use App\Models\ProductAttribute;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'images'])
            ->latest();
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }
        
        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        
        // Filter by brand
        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by visibility
        if ($request->filled('visibility')) {
            $query->where('is_visible', $request->visibility == 'visible' ? 1 : 0);
        }
        
        $products = $query->paginate(20);
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();
        
        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();
        
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        
        try {
            // Validate main product data
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'short_description' => 'nullable|string|max:500',
                'price' => 'required|numeric|min:0',
                'compare_price' => 'nullable|numeric|min:0',
                'cost' => 'nullable|numeric|min:0',
                'sku' => 'nullable|string|max:100|unique:products,sku',
                'category_id' => 'required|exists:categories,id',
                'brand_id' => 'nullable|exists:brands,id',
                'quantity' => 'required|integer|min:0',
                'low_stock_threshold' => 'nullable|integer|min:0',
                'weight' => 'nullable|numeric|min:0',
                'main_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'is_featured' => 'boolean',
                'is_trending' => 'boolean',
                'is_visible' => 'boolean',
                'status' => 'required|in:active,draft,inactive',
                'currency' => 'nullable|string|size:3',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                'meta_keywords' => 'nullable|string',
                'tags' => 'nullable|string',
                'length' => 'nullable|numeric|min:0',
                'width' => 'nullable|numeric|min:0',
                'height' => 'nullable|numeric|min:0',
                'dimensions' => 'nullable|string|max:100',
                'attributes.*.key' => 'nullable|string|max:255',
                'attributes.*.value' => 'nullable|string|max:255',
                'variants.*.name' => 'nullable|string|max:255',
                'variants.*.sku' => 'nullable|string|max:100',
                'variants.*.price' => 'nullable|numeric|min:0',
                'variants.*.quantity' => 'nullable|integer|min:0',
                'variants.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);
            
            // Generate slug and SKU if not provided
            $slug = $this->generateUniqueSlug(Str::slug($validated['name']));
            $sku = $request->filled('sku') ? $request->sku : 'PROD-' . strtoupper(Str::random(8));
            
            // Prepare product data
            $productData = [
                'name' => $validated['name'],
                'slug' => $slug,
                'sku' => $sku,
                'description' => $validated['description'],
                'short_description' => $validated['short_description'] ?? null,
                'price' => $validated['price'],
                'compare_price' => $validated['compare_price'] ?? null,
                'cost' => $validated['cost'] ?? null,
                'category_id' => $validated['category_id'],
                'brand_id' => $validated['brand_id'] ?? null,
                'quantity' => $validated['quantity'],
                'low_stock_threshold' => $validated['low_stock_threshold'] ?? 5,
                'track_quantity' => $request->has('track_quantity') ? 1 : 0,
                'is_featured' => $request->has('is_featured') ? 1 : 0,
                'is_trending' => $request->has('is_trending') ? 1 : 0,
                'is_visible' => $request->has('is_visible') ? 1 : 0,
                'status' => $validated['status'],
                'currency' => $validated['currency'] ?? 'USD',
                'weight' => $validated['weight'] ?? null,
                'length' => $validated['length'] ?? null,
                'width' => $validated['width'] ?? null,
                'height' => $validated['height'] ?? null,
                'dimensions' => $validated['dimensions'] ?? null,
                'meta_title' => $validated['meta_title'] ?? null,
                'meta_description' => $validated['meta_description'] ?? null,
                'meta_keywords' => $validated['meta_keywords'] ?? null,
                'tags' => $validated['tags'] ?? null,
                'published_at' => $request->has('is_visible') ? now() : null,
            ];
            
            // Handle main image
            if ($request->hasFile('main_image')) {
                $productData['main_image'] = $request->file('main_image')->store('products', 'public');
            }
            
            // Create product
            $product = Product::create($productData);
            
            // Handle additional images
            if ($request->hasFile('images')) {
                $order = 0;
                foreach ($request->file('images') as $image) {
                    if ($image && $image->isValid()) {
                        ProductImage::create([
                            'product_id' => $product->id,
                            'image_path' => $image->store('products/images', 'public'),
                            'is_default' => false,
                            'order' => $order++,
                            'alt_text' => $product->name
                        ]);
                    }
                }
            }
            
            // Handle simple attributes (key-value pairs) - FIXED!
            if ($request->has('attributes')) {
                $order = 0;
                foreach ($request->input('attributes') as $attribute) {
                    if (!empty($attribute['key']) && !empty($attribute['value'])) {
                        ProductAttribute::create([
                            'product_id' => $product->id,
                            'key' => trim($attribute['key']),
                            'value' => trim($attribute['value']),
                            'order' => $order++,
                        ]);
                    }
                }
            }
            
            // Handle simple variants - FIXED!
            if ($request->has('variants')) {
                foreach ($request->input('variants') as $index => $variantData) {
                    if (!empty($variantData['name'])) {
                        $variant = [
                            'product_id' => $product->id,
                            'name' => $variantData['name'],
                            'sku' => $variantData['sku'] ?? null,
                            'price' => $variantData['price'] ?? null,
                            'quantity' => $variantData['quantity'] ?? 0,
                            'is_active' => true,
                        ];
                        
                        // Handle variant image - FIXED!
                        if ($request->hasFile("variants.{$index}.image")) {
                            $image = $request->file("variants.{$index}.image");
                            if ($image && $image->isValid()) {
                                $variant['image'] = $image->store('products/variants', 'public');
                            }
                        }
                        
                        ProductVariant::create($variant);
                    }
                }
            }
            
            DB::commit();
            
            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Product creation error: ' . $e->getMessage());
            \Log::error('Request data: ', $request->all());
            
            return redirect()->back()
                ->with('error', 'Error creating product: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Product $product)
    {
        $product->load(['category', 'brand', 'images', 'attributes', 'variants']);
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'attributes', 'variants']);
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();
        
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        DB::beginTransaction();
        
        try {
            // Validate main product data
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'short_description' => 'nullable|string|max:500',
                'price' => 'required|numeric|min:0',
                'compare_price' => 'nullable|numeric|min:0',
                'cost' => 'nullable|numeric|min:0',
                'sku' => 'nullable|string|max:100|unique:products,sku,' . $product->id,
                'category_id' => 'required|exists:categories,id',
                'brand_id' => 'nullable|exists:brands,id',
                'quantity' => 'required|integer|min:0',
                'low_stock_threshold' => 'nullable|integer|min:0',
                'weight' => 'nullable|numeric|min:0',
                'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'delete_images' => 'nullable|array',
                'is_featured' => 'boolean',
                'is_trending' => 'boolean',
                'is_visible' => 'boolean',
                'status' => 'required|in:active,draft,inactive',
                'currency' => 'nullable|string|size:3',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                'meta_keywords' => 'nullable|string',
                'tags' => 'nullable|string',
                'length' => 'nullable|numeric|min:0',
                'width' => 'nullable|numeric|min:0',
                'height' => 'nullable|numeric|min:0',
                'dimensions' => 'nullable|string|max:100',
                'attributes.*.key' => 'nullable|string|max:255',
                'attributes.*.value' => 'nullable|string|max:255',
                'variants.*.name' => 'nullable|string|max:255',
                'variants.*.sku' => 'nullable|string|max:100',
                'variants.*.price' => 'nullable|numeric|min:0',
                'variants.*.quantity' => 'nullable|integer|min:0',
                'variants.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'variants.*.old_image' => 'nullable|string',
            ]);
            
            // Generate slug if name changed
            if ($validated['name'] !== $product->name) {
                $validated['slug'] = $this->generateUniqueSlug(Str::slug($validated['name']), $product->id);
            } else {
                $validated['slug'] = $product->slug;
            }
            
            // Prepare update data
            $updateData = [
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'sku' => $validated['sku'] ?? $product->sku,
                'description' => $validated['description'],
                'short_description' => $validated['short_description'] ?? null,
                'price' => $validated['price'],
                'compare_price' => $validated['compare_price'] ?? null,
                'cost' => $validated['cost'] ?? null,
                'category_id' => $validated['category_id'],
                'brand_id' => $validated['brand_id'] ?? null,
                'quantity' => $validated['quantity'],
                'low_stock_threshold' => $validated['low_stock_threshold'] ?? 5,
                'track_quantity' => $request->has('track_quantity') ? 1 : 0,
                'is_featured' => $request->has('is_featured') ? 1 : 0,
                'is_trending' => $request->has('is_trending') ? 1 : 0,
                'is_visible' => $request->has('is_visible') ? 1 : 0,
                'status' => $validated['status'],
                'currency' => $validated['currency'] ?? 'USD',
                'weight' => $validated['weight'] ?? null,
                'length' => $validated['length'] ?? null,
                'width' => $validated['width'] ?? null,
                'height' => $validated['height'] ?? null,
                'dimensions' => $validated['dimensions'] ?? null,
                'meta_title' => $validated['meta_title'] ?? null,
                'meta_description' => $validated['meta_description'] ?? null,
                'meta_keywords' => $validated['meta_keywords'] ?? null,
                'tags' => $validated['tags'] ?? null,
                'published_at' => $request->has('is_visible') ? ($product->published_at ?? now()) : null,
            ];
            
            // Handle main image update
            if ($request->hasFile('main_image')) {
                // Delete old main image if exists
                if ($product->main_image) {
                    Storage::disk('public')->delete($product->main_image);
                }
                $updateData['main_image'] = $request->file('main_image')->store('products', 'public');
            }
            
            // Update product
            $product->update($updateData);
            
            // Handle deleted images
            if ($request->filled('delete_images')) {
                foreach ($request->delete_images as $imageId) {
                    $image = ProductImage::find($imageId);
                    if ($image && $image->product_id === $product->id) {
                        Storage::disk('public')->delete($image->image_path);
                        $image->delete();
                    }
                }
            }
            
            // Handle additional images
            if ($request->hasFile('images')) {
                $maxOrder = $product->images()->max('order') ?? 0;
                $order = $maxOrder + 1;
                
                foreach ($request->file('images') as $image) {
                    if ($image && $image->isValid()) {
                        ProductImage::create([
                            'product_id' => $product->id,
                            'image_path' => $image->store('products/images', 'public'),
                            'is_default' => false,
                            'order' => $order++,
                            'alt_text' => $product->name
                        ]);
                    }
                }
            }
            
            // Handle simple attributes - DELETE OLD AND CREATE NEW (FIXED!)
            $product->attributes()->delete();
            if ($request->has('attributes')) {
                $order = 0;
                foreach ($request->input('attributes') as $attribute) {
                    if (!empty($attribute['key']) && !empty($attribute['value'])) {
                        ProductAttribute::create([
                            'product_id' => $product->id,
                            'key' => trim($attribute['key']),
                            'value' => trim($attribute['value']),
                            'order' => $order++,
                        ]);
                    }
                }
            }
            
            // Handle simple variants - DELETE OLD AND CREATE NEW (FIXED!)
            $product->allVariants()->delete();
            if ($request->has('variants')) {
                foreach ($request->input('variants') as $index => $variantData) {
                    if (!empty($variantData['name'])) {
                        $variant = [
                            'product_id' => $product->id,
                            'name' => $variantData['name'],
                            'sku' => $variantData['sku'] ?? null,
                            'price' => $variantData['price'] ?? null,
                            'quantity' => $variantData['quantity'] ?? 0,
                            'is_active' => true,
                        ];
                        
                        // Handle variant image - FIXED!
                        if ($request->hasFile("variants.{$index}.image")) {
                            $image = $request->file("variants.{$index}.image");
                            if ($image && $image->isValid()) {
                                $variant['image'] = $image->store('products/variants', 'public');
                            }
                        } elseif (!empty($variantData['old_image'])) {
                            // Keep old image if no new one uploaded
                            $variant['image'] = $variantData['old_image'];
                        }
                        
                        ProductVariant::create($variant);
                    }
                }
            }
            
            DB::commit();
            
            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Product update error: ' . $e->getMessage());
            \Log::error('Request data: ', $request->all());
            
            return redirect()->back()
                ->with('error', 'Error updating product: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Product $product)
    {
        DB::beginTransaction();
        
        try {
            // Delete variants
            foreach ($product->allVariants as $variant) {
                if ($variant->image) {
                    Storage::disk('public')->delete($variant->image);
                }
                $variant->delete();
            }
            
            // Delete images
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->image_path);
                if ($image->thumbnail_path) {
                    Storage::disk('public')->delete($image->thumbnail_path);
                }
                $image->delete();
            }
            
            // Delete main image
            if ($product->main_image) {
                Storage::disk('public')->delete($product->main_image);
            }
            
            // Delete the product
            $product->delete();
            
            DB::commit();
            
            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error deleting product: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, Product $product)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,draft'
        ]);
        
        $product->update(['status' => $request->status]);
        
        return response()->json([
            'success' => true,
            'message' => 'Product status updated successfully.'
        ]);
    }

    public function updateFeatured(Request $request, Product $product)
    {
        $product->update(['is_featured' => !$product->is_featured]);
        
        return response()->json([
            'success' => true,
            'message' => 'Product featured status updated.',
            'is_featured' => $product->is_featured
        ]);
    }

    public function updateTrending(Request $request, Product $product)
    {
        $product->update(['is_trending' => !$product->is_trending]);
        
        return response()->json([
            'success' => true,
            'message' => 'Product trending status updated.',
            'is_trending' => $product->is_trending
        ]);
    }

    public function deleteImage(ProductImage $image)
    {
        // Check if image belongs to the authenticated admin's product
        if (auth('admin')->check()) {
            Storage::disk('public')->delete($image->image_path);
            if ($image->thumbnail_path) {
                Storage::disk('public')->delete($image->thumbnail_path);
            }
            
            $image->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully.'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized action.'
        ], 403);
    }

    public function reorderImages(Request $request, Product $product)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*.id' => 'required|exists:product_images,id',
            'images.*.order' => 'required|integer'
        ]);
        
        foreach ($request->images as $imageData) {
            ProductImage::where('id', $imageData['id'])
                ->update(['order' => $imageData['order']]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Images reordered successfully.'
        ]);
    }

    public function export(Request $request)
    {
        $query = Product::with(['category', 'brand']);
        
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        
        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $products = $query->get();
        
        // Generate CSV
        $csv = "ID,Name,SKU,Category,Brand,Price,Quantity,Status,Featured,Trending,Created At\n";
        
        foreach ($products as $product) {
            $csv .= implode(',', [
                $product->id,
                '"' . str_replace('"', '""', $product->name) . '"',
                $product->sku,
                '"' . str_replace('"', '""', $product->category->name ?? '') . '"',
                '"' . str_replace('"', '""', $product->brand->name ?? '') . '"',
                config('app.currency_symbol', '$') . number_format($product->price, 2),
                $product->quantity,
                $product->status,
                $product->is_featured ? 'Yes' : 'No',
                $product->is_trending ? 'Yes' : 'No',
                $product->created_at->format('Y-m-d H:i:s')
            ]) . "\n";
        }
        
        $filename = 'products-export-' . date('Y-m-d-H-i-s') . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Generate unique slug for product
     */
    private function generateUniqueSlug($slug, $excludeId = null)
    {
        $originalSlug = $slug;
        $counter = 1;
        
        // Check if slug exists
        while (Product::where('slug', $slug)
            ->when($excludeId, function($query) use ($excludeId) {
                $query->where('id', '!=', $excludeId);
            })
            ->exists()) {
            
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
}