<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Order;
use App\Services\SettingService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index()
    {
        // Get categories with their product counts
        $categories = Category::with(['activeChildren'])
            ->whereNull('parent_id')
            ->active()
            ->orderBy('order')
            ->limit(8)
            ->get()
            ->each(function ($category) {
                // Count products in this category and its subcategories
                $categoryIds = [$category->id];
                if ($category->children) {
                    $categoryIds = array_merge($categoryIds, $category->children->pluck('id')->toArray());
                }
                
                $productCount = Product::whereIn('category_id', $categoryIds)
                    ->visible()
                    ->count();
                    
                $category->products_count = $productCount;
            });
        
        // Nigerian e-commerce and shopping-themed Unsplash images
        $unsplashImages = [
            'https://images.unsplash.com/photo-1581094794329-c8112a89af12?q=80&w=1170&auto=format&fit=crop', // Nigerian market scene
            'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?q=80&w=1170&auto=format&fit=crop', // General e-commerce/shopping
            'https://images.unsplash.com/photo-1556742502-ec7c0e9f34b1?q=80&w=1170&auto=format&fit=crop', // Mobile shopping
            'https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=1170&auto=format&fit=crop', // General shopping scene
            'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?q=80&w=1170&auto=format&fit=crop', // Fashion shopping
        ];
        
        $heroImage = $unsplashImages[array_rand($unsplashImages)];
        
        // Get featured products with images and category
        $featuredProducts = Product::with(['images', 'category'])
            ->featured()
            ->limit(8)
            ->get();
        
        // Get new products
        $newProducts = Product::with(['images', 'category'])
            ->visible()
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        
        // Get discounted products (products with compare_price > price)
        $discountedProducts = Product::with(['images', 'category'])
            ->visible()
            ->whereNotNull('compare_price')
            ->whereColumn('compare_price', '>', 'price')
            ->orderBy('created_at', 'desc')
            ->limit(12)
            ->get();
        
        // Get total products count
        $totalProducts = Product::visible()->count();
        
        // Get total orders count
        $totalOrders = Order::count() ?? 2000; // Fallback if no orders yet
        
        $data = [
            'featuredProducts' => $featuredProducts,
            'trendingProducts' => Product::trending()->limit(8)->get(),
            'newProducts' => $newProducts,
            'discountedProducts' => $discountedProducts, // Add this
            'categories' => $categories,
            'brands' => Brand::active()->orderBy('order')->limit(10)->get(),
            'totalProducts' => $totalProducts, // Add this
            'totalOrders' => $totalOrders, // Add this
            'siteTitle' => $this->settingService->siteTitle(),
            'metaDescription' => $this->settingService->metaDescription(),
            'metaKeywords' => $this->settingService->metaKeywords(),
            'settingService' => $this->settingService,
            'currencySymbol' => $this->settingService->currencySymbol(),
            'heroImage' => $heroImage,
        ];
        
        return view('frontend.home', $data);
    }

    public function about()
    {
        return view('frontend.about', [
            'siteTitle' => 'About Us - ' . $this->settingService->storeName(),
            'storeName' => $this->settingService->storeName(),
            'storeAddress' => $this->settingService->storeAddress(),
            'storePhone' => $this->settingService->storePhone(),
            'storeEmail' => $this->settingService->storeEmail(),
            'settingService' => $this->settingService,
        ]);
    }

    public function contact()
    {
        return view('frontend.contact', [
            'siteTitle' => 'Contact Us - ' . $this->settingService->storeName(),
            'storeName' => $this->settingService->storeName(),
            'storeAddress' => $this->settingService->storeAddress(),
            'storePhone' => $this->settingService->storePhone(),
            'storeEmail' => $this->settingService->storeEmail(),
            'whatsappNumber' => $this->settingService->whatsappNumber(),
            'settingService' => $this->settingService,
        ]);
    }

    public function terms()
    {
        return view('frontend.terms', [
            'siteTitle' => 'Terms & Conditions - ' . $this->settingService->storeName(),
            'storeName' => $this->settingService->storeName(),
            'settingService' => $this->settingService,
        ]);
    }

    public function privacy()
    {
        return view('frontend.privacy', [
            'siteTitle' => 'Privacy Policy - ' . $this->settingService->storeName(),
            'storeName' => $this->settingService->storeName(),
            'settingService' => $this->settingService,
        ]);
    }

    
}