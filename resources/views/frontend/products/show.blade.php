@extends('layouts.app')

@php
    // Add this PHP block at the very top
    if (!isset($selectedVariantId)) {
        $selectedVariantId = null;
        if ($product->variants->count() > 0) {
            $selectedVariantId = $product->variants->first()->id;
        }
    }
@endphp

@section('title', $product->name . ' - ' . $settingService->storeName())
@section('meta_description', $product->meta_description ?: $product->short_description)

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-8 text-sm text-gray-600">
        <a href="{{ route('home') }}" class="hover:text-pink-primary">Home</a>
        <span class="mx-2">/</span>
        @if($product->category)
        <a href="{{ route('products.category', $product->category->slug) }}" class="hover:text-pink-primary">
            {{ $product->category->name }}
        </a>
        <span class="mx-2">/</span>
        @endif
        <span class="text-gray-900 font-medium">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Product Images -->
        <div>
            <!-- Main Image -->
            <div class="mb-4">
                <img id="main-image" 
                     src="{{ $product->main_image_url }}" 
                     alt="{{ $product->name }}"
                     class="w-full rounded-2xl shadow-lg border border-gray-200">
            </div>

            <!-- Thumbnails -->
            @if($product->images->count() > 0)
            <div class="grid grid-cols-4 gap-4">
                <button onclick="changeMainImage('{{ $product->main_image_url }}')"
                        class="border-2 border-pink-primary rounded-lg overflow-hidden focus:outline-none">
                    <img src="{{ $product->main_image_url }}" 
                         alt="Main"
                         class="w-full h-24 object-cover">
                </button>
                @foreach($product->images as $image)
                <button onclick="changeMainImage('{{ $image->image_url }}')"
                        class="border border-gray-200 rounded-lg overflow-hidden hover:border-pink-primary transition-colors focus:outline-none">
                    <img src="{{ $image->thumbnail_url }}" 
                         alt="Thumbnail"
                         class="w-full h-24 object-cover">
                </button>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Product Info -->
        <div>
            <!-- Product Header -->
            <div class="mb-6">
                @if($product->brand)
                <div class="flex items-center mb-3">
                    <span class="text-sm text-gray-500">Brand:</span>
                    <a href="{{ route('products.brand', $product->brand->slug) }}" 
                       class="ml-2 text-pink-primary hover:text-pink-dark font-medium">
                        {{ $product->brand->name }}
                    </a>
                </div>
                @endif
                
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">
                    {{ $product->name }}
                </h1>
                
                <div class="flex items-center mb-4">
                    <!-- SKU -->
                    <span class="text-sm text-gray-500 mr-4">
                        SKU: <span class="font-medium">{{ $product->sku }}</span>
                    </span>
                    
                    <!-- Stock Status -->
                    <span class="px-3 py-1 rounded-full text-sm font-medium 
                        {{ $product->stock_status === 'in_stock' ? 'bg-green-100 text-green-800' : 
                           ($product->stock_status === 'low_stock' ? 'bg-yellow-100 text-yellow-800' : 
                           'bg-red-100 text-red-800') }}">
                        <i class="fas fa-box mr-1"></i>
                        {{ ucfirst(str_replace('_', ' ', $product->stock_status)) }}
                    </span>
                </div>
                
                <!-- Price -->
                <div class="flex items-center mb-6">
                    <span class="text-3xl font-bold text-pink-dark">
                        {{ $settingService->formatPrice($product->price) }}
                    </span>
                    @if($product->compare_price)
                    <span class="ml-4 text-xl text-gray-400 line-through">
                        {{ $settingService->formatPrice($product->compare_price) }}
                    </span>
                    @if($product->discount_percentage)
                    <span class="ml-4 bg-pink-accent text-white px-3 py-1 rounded-full text-sm font-semibold">
                        Save {{ $product->discount_percentage }}%
                    </span>
                    @endif
                    @endif
                </div>
            </div>

            <!-- Product Attributes -->
            @if($product->attributes->count() > 0)
            <div class="mb-8">
                <h3 class="font-semibold text-lg mb-3 text-gray-900">Specifications</h3>
                <div class="space-y-2">
                    @foreach($product->attributes as $attribute)
                    <div class="flex">
                        <span class="w-1/3 text-gray-600">{{ $attribute->key }}:</span>
                        <span class="w-2/3">{{ $attribute->value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Variants -->
            @if($product->variants->count() > 0)
            <div class="mb-8">
                <h3 class="font-semibold text-lg mb-3 text-gray-900">Available Variants</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($product->variants as $variant)
                    <div class="border rounded-lg p-3 hover:border-pink-primary transition-colors cursor-pointer
                        {{ (isset($selectedVariantId) && $selectedVariantId == $variant->id) ? 'border-pink-primary bg-pink-pale' : '' }}"
                        onclick="selectVariant({{ $variant->id }}, '{{ $settingService->formatPrice($variant->price) }}', {{ $variant->quantity }})">
                        <div class="font-medium">{{ $variant->name }}</div>
                        <div class="text-pink-dark font-semibold">{{ $settingService->formatPrice($variant->price) }}</div>
                        <div class="text-sm text-gray-500">
                            Stock: {{ $variant->quantity }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Add to Cart -->
            <div class="mb-8">
                <div class="flex items-center mb-6">
                    <span class="font-medium mr-4">Quantity:</span>
                    <div class="flex items-center border rounded-lg">
                        <button onclick="updateQuantity(-1)" 
                                class="px-4 py-2 text-gray-600 hover:text-pink-primary">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" 
                               id="quantity" 
                               value="1" 
                               min="1"
                               class="w-16 text-center border-x py-2 focus:outline-none">
                        <button onclick="updateQuantity(1)" 
                                class="px-4 py-2 text-gray-600 hover:text-pink-primary">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <span id="max-quantity" class="ml-4 text-sm text-gray-500">
                        Max: {{ $product->has_variants ? 'Select variant' : $product->quantity }}
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="addToCartWithOptions()" 
                            class="btn-pink flex-1 py-4 text-lg">
                        <i class="fas fa-cart-plus mr-2"></i>
                        Add to Cart
                    </button>
                    <button onclick="buyNow()" 
                            class="btn-pink-outline flex-1 py-4 text-lg">
                        <i class="fas fa-bolt mr-2"></i>
                        Buy Now
                    </button>
                </div>
            </div>

            <!-- Product Description -->
            <div class="mb-8">
                <h3 class="font-semibold text-lg mb-3 text-gray-900">Description</h3>
                <div class="prose max-w-none text-gray-600">
                    {!! $product->description !!}
                </div>
            </div>

            <!-- Product Features -->
            @if($product->short_description)
            <div class="bg-pink-pale rounded-xl p-6 mb-8">
                <h3 class="font-semibold text-lg mb-3 text-gray-900">Key Features</h3>
                <p class="text-gray-600">{{ $product->short_description }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-16 pt-12 border-t">
        <h2 class="text-2xl font-bold mb-8 text-gray-900">Related Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <a href="{{ route('products.show', $related->slug) }}" 
               class="bg-white rounded-xl overflow-hidden shadow-lg card-hover border border-gray-100">
                <div class="relative overflow-hidden">
                    <img src="{{ $related->main_image_url }}" 
                         alt="{{ $related->name }}"
                         class="w-full h-48 object-cover hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-4">
                    <h3 class="font-semibold hover:text-pink-primary transition-colors line-clamp-2">
                        {{ $related->name }}
                    </h3>
                    <div class="mt-3">
                        <span class="text-lg font-bold text-pink-dark">
                            {{ $settingService->formatPrice($related->price) }}
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-8">
        <div class="text-center">
            <div class="w-20 h-20 mx-auto mb-6 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-3xl text-green-600"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Added to Cart!</h3>
            <p class="text-gray-600 mb-6">Product has been added to your shopping cart.</p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('cart.index') }}" 
                   class="btn-pink">
                    View Cart
                </a>
                <button onclick="closeSuccessModal()" 
                        class="btn-pink-outline">
                    Continue Shopping
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedVariantId = {{ $product->variants->count() > 0 ? $product->variants->first()->id : 'null' }};
let selectedPrice = {{ $product->price }};
let maxQuantity = {{ $product->quantity }};

function changeMainImage(src) {
    $('#main-image').attr('src', src);
}

function selectVariant(variantId, price, quantity) {
    selectedVariantId = variantId;
    selectedPrice = parseFloat(price.replace(/[^0-9.]/g, ''));
    maxQuantity = quantity;
    $('#max-quantity').text('Max: ' + quantity);
    
    // Update selected style
    $('.variant-option').removeClass('border-pink-primary bg-pink-pale');
    $(`.variant-option[data-variant="${variantId}"]`).addClass('border-pink-primary bg-pink-pale');
}

function updateQuantity(change) {
    const quantityInput = $('#quantity');
    let quantity = parseInt(quantityInput.val());
    quantity = Math.max(1, quantity + change);
    
    if (maxQuantity > 0 && quantity > maxQuantity) {
        quantity = maxQuantity;
        showNotification('Maximum quantity reached', 'warning');
    }
    
    quantityInput.val(quantity);
}

function addToCartWithOptions() {
    const quantity = parseInt($('#quantity').val());
    
    if (quantity < 1) {
        showNotification('Please select a valid quantity', 'error');
        return;
    }
    
    if (selectedVariantId) {
        // Check variant stock
        if (maxQuantity > 0 && quantity > maxQuantity) {
            showNotification('Only ' + maxQuantity + ' items available', 'error');
            return;
        }
    } else if ({{ $product->track_quantity ? 'true' : 'false' }}) {
        // Check main product stock
        if ({{ $product->quantity }} > 0 && quantity > {{ $product->quantity }}) {
            showNotification('Only {{ $product->quantity }} items available', 'error');
            return;
        }
    }
    
    $.ajax({
        url: '{{ route("cart.add") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            product_id: {{ $product->id }},
            quantity: quantity,
            variant_id: selectedVariantId
        },
        success: function(response) {
            if (response.success) {
                updateCartCount(response.cart_count);
                $('#successModal').removeClass('hidden').addClass('flex');
            } else {
                showNotification(response.message, 'error');
            }
        },
        error: function(xhr) {
            showNotification('Error adding to cart', 'error');
        }
    });
}

function buyNow() {
    addToCartWithOptions();
    setTimeout(() => {
        window.location.href = '{{ route("cart.index") }}';
    }, 500);
}

function closeSuccessModal() {
    $('#successModal').removeClass('flex').addClass('hidden');
}

$(document).ready(function() {
    // Set initial max quantity
    @if($product->has_variants)
        $('#max-quantity').text('Select variant to see quantity');
    @else
        $('#max-quantity').text('Max: {{ $product->quantity }}');
    @endif
});
</script>
@endpush