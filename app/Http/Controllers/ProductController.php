<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Services\SettingService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index(Request $request)
    {
        $query = Product::visible()->with(['category', 'brand', 'images']);
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('short_description', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%");
            });
        }
        
        // Filter by category
        if ($request->filled('category')) {
            $categorySlug = $request->category;
            $category = Category::where('slug', $categorySlug)->first();
            if ($category) {
                $categoryIds = [$category->id];
                if ($category->children) {
                    $categoryIds = array_merge($categoryIds, $category->children->pluck('id')->toArray());
                }
                $query->whereIn('category_id', $categoryIds);
            }
        }
        
        // Filter by brand
        if ($request->filled('brand')) {
            $brandSlug = $request->brand;
            $brand = Brand::where('slug', $brandSlug)->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }
        
        // Filter by price range
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->whereBetween('price', [
                floatval($request->min_price),
                floatval($request->max_price)
            ]);
        }
        
        // Sort options
        $sort = $request->get('sort', 'default');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'popular':
                $query->orderBy('view_count', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        $perPage = $this->settingService->productsPerPage();
        $products = $query->paginate($perPage);
        
        $categories = Category::withCount('products')
            ->whereNull('parent_id')
            ->active()
            ->get();
            
        $brands = Brand::withCount('products')
            ->active()
            ->get();
        
        return view('frontend.products.index', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'settingService' => $this->settingService,
        ]);
    }

    // ADD THIS METHOD - Category page (UPDATED to match your Category model)
    public function category($slug, Request $request)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->with(['children' => function($query) {
                $query->where('is_active', true);
            }])
            ->firstOrFail();
        
        $query = Product::visible()->with(['category', 'brand', 'images']);
        
        // Get all subcategories if this is a parent category
        if ($category->children->count() > 0) {
            $categoryIds = array_merge([$category->id], $category->children->pluck('id')->toArray());
            $query->whereIn('category_id', $categoryIds);
        } else {
            $query->where('category_id', $category->id);
        }
        
        // Filter by brand
        if ($request->filled('brand')) {
            $brandSlug = $request->brand;
            $brand = Brand::where('slug', $brandSlug)->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }
        
        // Filter by price range
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->whereBetween('price', [
                floatval($request->min_price),
                floatval($request->max_price)
            ]);
        }
        
        // Sort options
        $sort = $request->get('sort', 'default');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'popular':
                $query->orderBy('view_count', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        $perPage = $this->settingService->productsPerPage();
        $products = $query->paginate($perPage);
        
        // Get all categories for sidebar
        $categories = Category::withCount('products')
            ->whereNull('parent_id')
            ->active()
            ->get();
            
        $brands = Brand::withCount('products')
            ->active()
            ->get();
        
        // Generate meta description if not available in category
        $metaDescription = $category->description 
            ? substr(strip_tags($category->description), 0, 160)
            : 'Browse ' . $category->name . ' products at ' . $this->settingService->storeName();
        
        return view('frontend.products.category', [
            'category' => $category,
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'settingService' => $this->settingService,
            'siteTitle' => $category->name . ' - ' . $this->settingService->storeName(),
            'metaDescription' => $metaDescription,
        ]);
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'brand', 'images', 'attributes', 'variants'])
            ->where('slug', $slug)
            ->where('is_visible', true)
            ->where('status', 'active')
            ->firstOrFail();
        
        // Increment view count
        $product->increment('view_count');
        
        // Related products (same category)
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->visible()
            ->limit(4)
            ->get();
        
        // Set default selected variant ID
        $selectedVariantId = null;
        if ($product->variants->count() > 0) {
            $selectedVariantId = $product->variants->first()->id;
        }
        
        return view('frontend.products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'siteTitle' => $product->name . ' - ' . $this->settingService->storeName(),
            'metaDescription' => $product->meta_description ?: substr(strip_tags($product->description), 0, 160),
            'metaKeywords' => $product->meta_keywords,
            'settingService' => $this->settingService, 
            'selectedVariantId' => $selectedVariantId,
        ]);
    }

    // UPDATED QUICK VIEW METHOD - RETURNS JSON
    public function quickView($id)
    {
        try {
            // Get product with relationships
            $product = Product::with(['images', 'attributes', 'variants'])
                ->where('id', $id)
                ->where('is_visible', true)
                ->where('status', 'active')
                ->first();
            
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found or not available'
                ], 404);
            }
            
            // Make sure SettingService is available
            if (!isset($this->settingService)) {
                $this->settingService = app(\App\Services\SettingService::class);
            }
            
            // Render the view
            $html = view('frontend.products.quick-view', [
                'product' => $product,
                'settingService' => $this->settingService
            ])->render();
            
            return response()->json([
                'success' => true,
                'html' => $html,
                'debug' => 'Product loaded: ' . $product->name
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Quick View Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error loading product: ' . $e->getMessage()
            ], 500);
        }
    }

    public function brand($slug)
    {
        $brand = Brand::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        
        $products = Product::where('brand_id', $brand->id)
            ->visible()
            ->paginate($this->settingService->productsPerPage());
        
        return view('frontend.products.brand', [
            'brand' => $brand,
            'products' => $products,
            'siteTitle' => $brand->name . ' - ' . $this->settingService->storeName(),
        ]);
    }
}