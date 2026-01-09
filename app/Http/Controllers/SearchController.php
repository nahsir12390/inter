<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Services\SettingService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2|max:100',
        ]);

        $query = $request->q;
        
        $products = Product::visible()
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%")
                  ->orWhere('short_description', 'LIKE', "%{$query}%")
                  ->orWhere('sku', 'LIKE', "%{$query}%")
                  ->orWhere('tags', 'LIKE', "%{$query}%");
            })
            ->paginate($this->settingService->productsPerPage());
        
        $categories = Category::where('name', 'LIKE', "%{$query}%")
            ->active()
            ->limit(5)
            ->get();
        
        $brands = Brand::where('name', 'LIKE', "%{$query}%")
            ->active()
            ->limit(5)
            ->get();
        
        return view('frontend.search.results', [
            'query' => $query,
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'siteTitle' => 'Search: ' . $query . ' - ' . $this->settingService->storeName(),
            'metaDescription' => 'Search results for ' . $query,
        ]);
    }

    public function quickSearch(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([
                'success' => true,
                'results' => []
            ]);
        }
        
        $products = Product::visible()
            ->where('name', 'LIKE', "%{$query}%")
            ->orWhere('sku', 'LIKE', "%{$query}%")
            ->limit(8)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => $this->settingService->formatPrice($product->price),
                    'image' => $product->main_image_url,
                    'url' => route('products.show', $product->slug),
                ];
            });
        
        $categories = Category::where('name', 'LIKE', "%{$query}%")
            ->active()
            ->limit(3)
            ->get()
            ->map(function($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'url' => route('products.category', $category->slug),
                    'type' => 'category',
                ];
            });
        
        $results = [
            'products' => $products,
            'categories' => $categories,
            'query' => $query,
        ];
        
        return response()->json([
            'success' => true,
            'results' => $results
        ]);
    }
}