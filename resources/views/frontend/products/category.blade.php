@extends('layouts.app')

@section('title', $siteTitle)
@section('meta_description', $category->description ?? 'Browse ' . $category->name . ' products at ' . $settingService->storeName())

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Category Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <nav class="flex mb-4" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('home') }}" class="text-gray-700 hover:text-pink-primary">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-pink-primary">
                                    Shop
                                </a>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                <span class="text-pink-primary font-medium">{{ $category->name }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">{{ $category->name }}</h1>
                @if($category->description)
                    <p class="text-gray-600 mt-2">{{ $category->description }}</p>
                @endif
            </div>
            
            @if($category->image)
                <div class="hidden md:block w-32 h-32 rounded-lg overflow-hidden">
                    <img src="{{ $category->image_url }}" 
                         alt="{{ $category->name }}" 
                         class="w-full h-full object-cover">
                </div>
            @endif
        </div>
        
        <!-- Product Count -->
        <div class="bg-pink-pale rounded-lg p-4">
            <p class="text-gray-700">
                Showing {{ $products->total() }} product(s) in {{ $category->name }}
            </p>
        </div>
    </div>
    
    <!-- Subcategories (if any) -->
    @if($category->activeChildren->count() > 0)
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4">Subcategories</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($category->activeChildren as $subcategory)
                    <a href="{{ route('products.category', $subcategory->slug) }}" 
                       class="bg-white rounded-lg shadow-sm p-4 hover:shadow-md transition-shadow border border-gray-100">
                        <div class="flex items-center">
                            @if($subcategory->image)
                                <div class="w-12 h-12 rounded-md overflow-hidden mr-3">
                                    <img src="{{ $subcategory->image_url }}" 
                                         alt="{{ $subcategory->name }}" 
                                         class="w-full h-full object-cover">
                                </div>
                            @endif
                            <div>
                                <h3 class="font-medium text-gray-900">{{ $subcategory->name }}</h3>
                                @if($subcategory->description)
                                    <p class="text-sm text-gray-500 truncate">{{ Str::limit($subcategory->description, 40) }}</p>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
    
    <!-- Products Grid -->
    @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ $product->main_image_url }}" 
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover hover:scale-105 transition-transform">
                            
                            @if($product->is_featured)
                                <span class="absolute top-2 left-2 bg-pink-primary text-white text-xs px-2 py-1 rounded">
                                    Featured
                                </span>
                            @endif
                            
                            @if($product->discount_percentage)
                                <span class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded">
                                    -{{ $product->discount_percentage }}%
                                </span>
                            @endif
                        </div>
                    </a>
                    <div class="p-4">
                        <div class="mb-2">
                            <span class="text-xs text-gray-500">{{ $product->category->name ?? 'Uncategorized' }}</span>
                        </div>
                        <h3 class="font-semibold mb-2">
                            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-pink-primary line-clamp-1">
                                {{ $product->name }}
                            </a>
                        </h3>
                        
                        <!-- Stock Status -->
                        <div class="mb-3">
                            <span class="text-xs px-2 py-1 rounded-full {{ $product->stock_badge_class }}">
                                {{ $product->stock_level }}
                            </span>
                        </div>
                        
                        <!-- Price -->
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-lg font-bold text-pink-primary">
                                {{ $settingService->formatPrice($product->price) }}
                            </span>
                            @if($product->compare_price)
                                <span class="text-sm text-gray-500 line-through">
                                    {{ $settingService->formatPrice($product->compare_price) }}
                                </span>
                            @endif
                        </div>
                        
                        <!-- Add to Cart Button -->
                        <button onclick="addToCart({{ $product->id }})" 
                                class="w-full btn-pink-outline py-2 text-sm"
                                {{ !$product->isInStock() ? 'disabled' : '' }}>
                            <i class="fas fa-cart-plus mr-2"></i> 
                            {{ $product->isInStock() ? 'Add to Cart' : 'Out of Stock' }}
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($products->hasPages())
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    @else
        <!-- No Products -->
        <div class="text-center py-12">
            <div class="text-6xl mb-4 text-gray-300">
                <i class="fas fa-box-open"></i>
            </div>
            <h3 class="text-xl font-semibold mb-2">No products found</h3>
            <p class="text-gray-600 mb-6">
                No products are currently available in this category.
            </p>
            <div class="space-x-4">
                <a href="{{ route('products.index') }}" class="btn-pink">
                    Browse All Products
                </a>
                @if($category->parent)
                    <a href="{{ route('products.category', $category->parent->slug) }}" class="btn-pink-outline">
                        Go Back to {{ $category->parent->name }}
                    </a>
                @endif
            </div>
        </div>
    @endif
    
    <!-- Related Categories -->
    @if($category->parent && $category->parent->activeChildren->count() > 0)
        <div class="mt-12 pt-8 border-t border-gray-200">
            <h2 class="text-xl font-semibold mb-6">Related Categories</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($category->parent->activeChildren as $siblingCategory)
                    @if($siblingCategory->id !== $category->id)
                        <a href="{{ route('products.category', $siblingCategory->slug) }}" 
                           class="bg-gray-50 hover:bg-white rounded-lg p-4 border border-gray-200 hover:border-pink-primary transition-colors">
                            <h3 class="font-medium text-gray-900">{{ $siblingCategory->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">Browse products</p>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
function addToCart(productId) {
    $.ajax({
        url: '{{ route("cart.add") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            product_id: productId,
            quantity: 1
        },
        success: function(response) {
            if (response.success) {
                updateCartCount(response.cart_count);
                showNotification('Product added to cart!', 'success');
            } else {
                showNotification(response.message, 'error');
            }
        }
    });
}
</script>
@endpush
@endsection