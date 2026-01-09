@extends('layouts.app')

@section('title', 'Shop - ' . $settingService->storeName())

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Shop Premium Products</h1>
        <p class="text-gray-600">Discover our curated collection of premium products</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <div class="lg:w-1/4">
            <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                <!-- Categories -->
                <div class="mb-8">
                    <h3 class="font-bold text-lg mb-4 text-pink-dark border-b pb-2">Categories</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('products.index') }}" 
                               class="flex justify-between items-center hover:text-pink-primary {{ !request('category') ? 'text-pink-primary font-medium' : 'text-gray-700' }}">
                                <span>All Categories</span>
                                <span class="bg-pink-light text-pink-dark text-xs px-2 py-1 rounded-full">
                                    {{ \App\Models\Product::visible()->count() }}
                                </span>
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li>
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                               class="flex justify-between items-center hover:text-pink-primary {{ request('category') == $category->slug ? 'text-pink-primary font-medium' : 'text-gray-700' }}">
                                <span>{{ $category->name }}</span>
                                <span class="bg-pink-light text-pink-dark text-xs px-2 py-1 rounded-full">
                                    {{ $category->products_count }}
                                </span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Brands -->
                @if($brands->count() > 0)
                <div class="mb-8">
                    <h3 class="font-bold text-lg mb-4 text-pink-dark border-b pb-2">Brands</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('products.index') }}" 
                               class="flex justify-between items-center hover:text-pink-primary {{ !request('brand') ? 'text-pink-primary font-medium' : 'text-gray-700' }}">
                                <span>All Brands</span>
                            </a>
                        </li>
                        @foreach($brands as $brand)
                        <li>
                            <a href="{{ route('products.index', ['brand' => $brand->slug]) }}" 
                               class="flex justify-between items-center hover:text-pink-primary {{ request('brand') == $brand->slug ? 'text-pink-primary font-medium' : 'text-gray-700' }}">
                                <span>{{ $brand->name }}</span>
                                <span class="bg-pink-light text-pink-dark text-xs px-2 py-1 rounded-full">
                                    {{ $brand->products_count }}
                                </span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Sort -->
                <div class="mb-8">
                    <h3 class="font-bold text-lg mb-4 text-pink-dark border-b pb-2">Sort By</h3>
                    <select id="sort-select" class="w-full border rounded-lg p-3 bg-white focus:ring-2 focus:ring-pink-primary focus:border-pink-primary">
                        <option value="">Default</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                    </select>
                </div>

                <!-- Active Filters -->
                @if(request()->has('category') || request()->has('brand') || request()->has('sort'))
                <div class="mb-8">
                    <h3 class="font-bold text-lg mb-4 text-pink-dark border-b pb-2">Active Filters</h3>
                    <div class="flex flex-wrap gap-2">
                        @if(request('category'))
                        <span class="bg-pink-light text-pink-dark px-3 py-1 rounded-full text-sm flex items-center">
                            Category: {{ $categories->firstWhere('slug', request('category'))?->name }}
                            <a href="{{ route('products.index', request()->except('category')) }}" class="ml-2 hover:text-pink-dark">
                                <i class="fas fa-times"></i>
                            </a>
                        </span>
                        @endif
                        @if(request('brand'))
                        <span class="bg-pink-light text-pink-dark px-3 py-1 rounded-full text-sm flex items-center">
                            Brand: {{ $brands->firstWhere('slug', request('brand'))?->name }}
                            <a href="{{ route('products.index', request()->except('brand')) }}" class="ml-2 hover:text-pink-dark">
                                <i class="fas fa-times"></i>
                            </a>
                        </span>
                        @endif
                        @if(request('sort'))
                        <span class="bg-pink-light text-pink-dark px-3 py-1 rounded-full text-sm flex items-center">
                            Sort: {{ ucfirst(str_replace('_', ' ', request('sort'))) }}
                            <a href="{{ route('products.index', request()->except('sort')) }}" class="ml-2 hover:text-pink-dark">
                                <i class="fas fa-times"></i>
                            </a>
                        </span>
                        @endif
                        @if(request()->has('category') || request()->has('brand') || request()->has('sort'))
                        <a href="{{ route('products.index') }}" class="text-pink-primary hover:text-pink-dark text-sm font-medium">
                            Clear All Filters
                        </a>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Products Grid -->
        <div class="lg:w-3/4">
            <!-- Products Header -->
            <div class="flex justify-between items-center mb-8">
                <p class="text-gray-600">
                    Showing {{ $products->firstItem() }} - {{ $products->lastItem() }} of {{ $products->total() }} products
                </p>
                <div class="flex items-center space-x-4">
                    <div class="hidden md:flex items-center space-x-2">
                        <span class="text-gray-600">View:</span>
                        <button id="grid-view" class="p-2 rounded-lg bg-pink-light text-pink-primary">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button id="list-view" class="p-2 rounded-lg hover:bg-pink-light hover:text-pink-primary">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div id="products-container" class="grid-view">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($products as $product)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover border border-gray-100">
                        <div class="relative overflow-hidden group">
                            <a href="{{ route('products.show', $product->slug) }}">
                                <img src="{{ $product->main_image_url }}" 
                                     alt="{{ $product->name }}"
                                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                            </a>
                            @if($product->is_featured)
                            <div class="absolute top-4 left-4 bg-pink-primary text-white px-3 py-1 rounded-full text-xs font-semibold">
                                Featured
                            </div>
                            @endif
                            @if($product->hasDiscount())
                            <div class="absolute top-4 right-4 bg-pink-accent text-white px-3 py-1 rounded-full text-xs font-semibold">
                                -{{ $product->discount_percentage }}%
                            </div>
                            @endif
                            <div class="absolute top-16 right-4 opacity-0 group-hover:opacity-100 transition-opacity space-y-2">
                                <button onclick="addToCart({{ $product->id }})" 
                                        class="bg-white text-pink-primary p-2 rounded-full shadow-lg hover:bg-pink-primary hover:text-white transition-colors">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <button onclick="loadQuickView({{ $product->id }})" 
                                        class="bg-white text-pink-primary p-2 rounded-full shadow-lg hover:bg-pink-primary hover:text-white transition-colors quick-view-btn"
                                        data-product-id="{{ $product->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="p-6">
                            <a href="{{ route('products.show', $product->slug) }}" class="block">
                                <h3 class="font-semibold text-lg mb-2 hover:text-pink-primary transition-colors line-clamp-2">
                                    {{ $product->name }}
                                </h3>
                            </a>
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <span class="text-xl font-bold text-pink-dark">
                                        {{ $settingService->formatPrice($product->price) }}
                                    </span>
                                    @if($product->compare_price)
                                    <span class="text-gray-400 line-through text-sm ml-2">
                                        {{ $settingService->formatPrice($product->compare_price) }}
                                    </span>
                                    @endif
                                </div>
                                <span class="text-sm {{ $product->stock_status === 'in_stock' ? 'text-green-600' : ($product->stock_status === 'low_stock' ? 'text-yellow-600' : 'text-red-600') }}">
                                    <i class="fas fa-box mr-1"></i>
                                    {{ ucfirst(str_replace('_', ' ', $product->stock_status)) }}
                                </span>
                            </div>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                {{ $product->short_description }}
                            </p>
                            <button onclick="addToCart({{ $product->id }})" 
                                    class="w-full btn-pink-light">
                                <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-3 text-center py-16">
                        <div class="w-24 h-24 mx-auto mb-6 bg-pink-light rounded-full flex items-center justify-center">
                            <i class="fas fa-search text-3xl text-pink-primary"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-700 mb-3">No Products Found</h3>
                        <p class="text-gray-600 mb-6">Try adjusting your search or filter to find what you're looking for.</p>
                        <a href="{{ route('products.index') }}" class="btn-pink">
                            Browse All Products
                        </a>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($products->hasPages())
                <div class="mt-12">
                    {{ $products->links('vendor.pagination.tailwind') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick View Modal -->
<div id="quickViewModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-start mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Quick View</h3>
                <button onclick="closeQuickView()" class="text-gray-400 hover:text-gray-600 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="quickViewContent">
                <!-- Content loaded via AJAX -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.grid-view .product-card {
    display: block;
}

.list-view .product-card {
    display: flex;
    flex-direction: row;
}

.list-view .product-card img {
    width: 200px;
    height: 200px;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Sort select change
    $('#sort-select').change(function() {
        const sort = $(this).val();
        if (sort) {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', sort);
            window.location.href = url.toString();
        }
    });

    // View toggle
    $('#grid-view').click(function() {
        $(this).addClass('bg-pink-light text-pink-primary');
        $('#list-view').removeClass('bg-pink-light text-pink-primary');
        $('#products-container').removeClass('list-view').addClass('grid-view');
        $('.product-card').removeClass('flex-row').addClass('block');
    });

    $('#list-view').click(function() {
        $(this).addClass('bg-pink-light text-pink-primary');
        $('#grid-view').removeClass('bg-pink-light text-pink-primary');
        $('#products-container').removeClass('grid-view').addClass('list-view');
        $('.product-card').removeClass('block').addClass('flex-row');
    });

    // Quick View button event
    $(document).on('click', '.quick-view-btn', function(e) {
        e.preventDefault();
        const productId = $(this).data('product-id');
        loadQuickView(productId);
    });
});

// Function to load quick view
function loadQuickView(productId) {
    $.ajax({
        url: '/products/quick-view/' + productId,
        method: 'GET',
        beforeSend: function() {
            $('#quickViewContent').html(`
                <div class="text-center py-12">
                    <div class="w-12 h-12 mx-auto border-4 border-pink-primary border-t-transparent rounded-full animate-spin"></div>
                    <p class="mt-4 text-gray-600">Loading product details...</p>
                </div>
            `);
            // Show modal with loading state
            $('#quickViewModal').removeClass('hidden').addClass('flex');
            // Prevent body scrolling when modal is open
            $('body').addClass('overflow-hidden');
        },
        success: function(response) {
            if (response.success) {
                $('#quickViewContent').html(response.html);
            } else {
                $('#quickViewContent').html(`
                    <div class="text-center py-12">
                        <i class="fas fa-exclamation-circle text-4xl text-red-500 mb-4"></i>
                        <p class="text-gray-600">${response.message || 'Failed to load product details'}</p>
                    </div>
                `);
            }
        },
        error: function(xhr, status, error) {
            console.log('Quick View Error:', error);
            console.log('Response:', xhr.responseText);
            $('#quickViewContent').html(`
                <div class="text-center py-12">
                    <i class="fas fa-exclamation-circle text-4xl text-red-500 mb-4"></i>
                    <p class="text-gray-600">Failed to load product details. Please try again.</p>
                    <p class="text-sm text-gray-500 mt-2">Error: ${error}</p>
                </div>
            `);
        }
    });
}
// Function to close quick view
function closeQuickView() {
    $('#quickViewModal').removeClass('flex').addClass('hidden');
    $('body').removeClass('overflow-hidden');
}

// Close modal when clicking outside
$(document).on('click', '#quickViewModal', function(e) {
    if (e.target.id === 'quickViewModal' || $(e.target).hasClass('modal-backdrop')) {
        closeQuickView();
    }
});

// Close modal with Escape key
$(document).keyup(function(e) {
    if (e.key === "Escape" && $('#quickViewModal').is(':visible')) {
        closeQuickView();
    }
});

// Add to cart function (for regular product cards)
function addToCart(productId, quantity = 1) {
    $.ajax({
        url: '{{ route("cart.add") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            product_id: productId,
            quantity: quantity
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