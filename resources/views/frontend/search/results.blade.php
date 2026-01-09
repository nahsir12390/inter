@extends('layouts.app')

@section('title', $siteTitle)

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Search Header -->
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold mb-2">
            Search Results for "{{ $query }}"
        </h1>
        <p class="text-gray-600">
            Found {{ $products->total() }} result(s) for your search
        </p>
    </div>

    @if($products->count() > 0)
        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <div class="h-48 overflow-hidden">
                            <img src="{{ $product->main_image_url }}" 
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover hover:scale-105 transition-transform">
                        </div>
                    </a>
                    <div class="p-4">
                        <div class="mb-2">
                            <span class="text-xs text-gray-500">{{ $product->category->name ?? 'Uncategorized' }}</span>
                        </div>
                        <h3 class="font-semibold mb-2">
                            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-pink-primary">
                                {{ $product->name }}
                            </a>
                        </h3>
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-pink-primary">
                                {{ $settingService->formatPrice($product->price) }}
                            </span>
                            @if($product->compare_price)
                                <span class="text-sm text-gray-500 line-through">
                                    {{ $settingService->formatPrice($product->compare_price) }}
                                </span>
                            @endif
                        </div>
                        <button onclick="addToCart({{ $product->id }})" 
                                class="mt-4 w-full btn-pink-outline py-2 text-sm">
                            <i class="fas fa-cart-plus mr-2"></i> Add to Cart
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
        <!-- No Results -->
        <div class="text-center py-12">
            <div class="text-6xl mb-4 text-gray-300">
                <i class="fas fa-search"></i>
            </div>
            <h3 class="text-xl font-semibold mb-2">No products found</h3>
            <p class="text-gray-600 mb-6">
                We couldn't find any products matching "{{ $query }}"
            </p>
            <div class="space-x-4">
                <a href="{{ route('products.index') }}" class="btn-pink">
                    Browse All Products
                </a>
                <a href="{{ route('home') }}" class="btn-pink-outline">
                    Go to Homepage
                </a>
            </div>
            
            <!-- Search Suggestions -->
            @if($categories->count() > 0 || $brands->count() > 0)
                <div class="mt-8 pt-8 border-t border-gray-200">
                    <h4 class="font-semibold mb-4">You might be interested in:</h4>
                    <div class="flex flex-wrap gap-2 justify-center">
                        @foreach($categories as $category)
                            <a href="{{ route('products.category', $category->slug) }}" 
                               class="px-4 py-2 bg-pink-pale rounded-full text-pink-dark hover:bg-pink-light">
                                {{ $category->name }}
                            </a>
                        @endforeach
                        @foreach($brands as $brand)
                            <a href="{{ route('products.brand', $brand->slug) }}" 
                               class="px-4 py-2 bg-gray-100 rounded-full text-gray-700 hover:bg-gray-200">
                                {{ $brand->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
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