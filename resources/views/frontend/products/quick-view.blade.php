<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <!-- Product Images -->
    <div>
        <div class="mb-4">
            <img src="{{ $product->main_image_url }}" 
                 alt="{{ $product->name }}"
                 class="w-full h-64 object-cover rounded-lg"
                 id="quick-view-main-image">
        </div>
        @if($product->images && $product->images->count() > 0)
            <div class="grid grid-cols-4 gap-2">
                @foreach($product->images->take(4) as $image)
                    <img src="{{ $image->image_url }}" 
                         alt="{{ $product->name }}"
                         class="w-full h-16 object-cover rounded cursor-pointer hover:opacity-75 hover:border-2 hover:border-pink-primary"
                         onclick="document.getElementById('quick-view-main-image').src = this.src">
                @endforeach
            </div>
        @endif
    </div>
    
    <!-- Product Details -->
    <div>
        <h2 class="text-2xl font-bold mb-2">{{ $product->name }}</h2>
        
        <!-- Price -->
        <div class="mb-4">
            <span class="text-3xl font-bold text-pink-primary">
                {{ $settingService->formatPrice($product->price) }}
            </span>
            @if($product->compare_price)
                <span class="text-lg text-gray-500 line-through ml-2">
                    {{ $settingService->formatPrice($product->compare_price) }}
                </span>
                @if($product->discount_percentage)
                    <span class="ml-2 bg-red-100 text-red-800 text-sm font-semibold px-2 py-1 rounded">
                        -{{ $product->discount_percentage }}%
                    </span>
                @endif
            @endif
        </div>
        
        <!-- Stock Status -->
        <div class="mb-4">
            <span class="px-3 py-1 rounded-full text-sm {{ $product->stock_badge_class }}">
                {{ $product->stock_level }}
            </span>
            @if($product->track_quantity && $product->quantity > 0)
                <span class="text-sm text-gray-600 ml-2">
                    {{ $product->quantity }} items available
                </span>
            @endif
        </div>
        
        <!-- Short Description -->
        @if($product->short_description)
            <div class="mb-6">
                <p class="text-gray-600">{{ $product->short_description }}</p>
            </div>
        @endif
        
        <!-- Variants (if any) -->
        @if($product->has_variants && $product->variants && $product->variants->count() > 0)
            <div class="mb-6">
                <h4 class="font-semibold mb-2">Options:</h4>
                <div id="quick-view-variants">
                    @foreach($product->variants as $variant)
                        <div class="mb-2">
                            <label class="inline-flex items-center">
                                <input type="radio" 
                                       name="variant" 
                                       value="{{ $variant->id }}"
                                       data-price="{{ $variant->price }}"
                                       data-sku="{{ $variant->sku }}"
                                       class="form-radio text-pink-primary"
                                       {{ $loop->first ? 'checked' : '' }}
                                       onchange="updateQuickViewVariant(this)">
                                <span class="ml-2">
                                    {{ $variant->name }}
                                    @if($variant->price != $product->price)
                                        <span class="text-pink-primary font-semibold">
                                            (+{{ $settingService->formatPrice($variant->price - $product->price) }})
                                        </span>
                                    @endif
                                    @if($variant->quantity <= 0)
                                        <span class="text-red-500 text-sm ml-2">(Out of Stock)</span>
                                    @endif
                                </span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        
        <!-- Actions -->
        <div class="flex items-center space-x-4 mb-6">
            <!-- Quantity -->
            <div class="flex items-center border rounded-lg">
                <button type="button" 
                        class="px-3 py-2 text-gray-600 hover:text-pink-primary"
                        onclick="decreaseQuickViewQuantity()">
                    <i class="fas fa-minus"></i>
                </button>
                <input type="number" 
                       id="quick-view-quantity" 
                       value="1" 
                       min="1" 
                       max="{{ $product->quantity }}"
                       class="w-16 text-center border-0 focus:ring-0 focus:outline-none">
                <button type="button" 
                        class="px-3 py-2 text-gray-600 hover:text-pink-primary"
                        onclick="increaseQuickViewQuantity()">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            
            <!-- Add to Cart Button -->
            <button onclick="addToCartFromQuickView({{ $product->id }})" 
                    class="btn-pink flex-1 py-3"
                    {{ (!$product->isInStock()) ? 'disabled' : '' }}>
                <i class="fas fa-cart-plus mr-2"></i>
                {{ $product->isInStock() ? 'Add to Cart' : 'Out of Stock' }}
            </button>
        </div>
        
        <!-- View Details Link -->
        <div class="pt-6 border-t">
            <a href="{{ route('products.show', $product->slug) }}" 
               class="text-pink-primary hover:text-pink-dark flex items-center">
                <i class="fas fa-external-link-alt mr-2"></i>
                View Full Product Details
            </a>
        </div>
    </div>
</div>

<script>
// Quick View specific JavaScript
let quickViewSelectedVariantId = null;
let quickViewMaxQuantity = {{ $product->quantity }};

@if($product->has_variants && $product->variants && $product->variants->count() > 0)
    quickViewSelectedVariantId = {{ $product->variants->first()->id }};
    quickViewMaxQuantity = {{ $product->variants->first()->quantity }};
@endif

function updateQuickViewVariant(radio) {
    quickViewSelectedVariantId = radio.value;
    
    // Update max quantity if variant data is available
    const variantData = @json($product->variants->keyBy('id')->toArray())[radio.value];
    if (variantData) {
        quickViewMaxQuantity = variantData.quantity || 0;
    }
    
    // Update max quantity in input
    const quantityInput = document.getElementById('quick-view-quantity');
    quantityInput.max = quickViewMaxQuantity;
    if (parseInt(quantityInput.value) > quickViewMaxQuantity) {
        quantityInput.value = quickViewMaxQuantity;
    }
}

function increaseQuickViewQuantity() {
    const input = document.getElementById('quick-view-quantity');
    const current = parseInt(input.value);
    if (current < quickViewMaxQuantity) {
        input.value = current + 1;
    }
}

function decreaseQuickViewQuantity() {
    const input = document.getElementById('quick-view-quantity');
    const current = parseInt(input.value);
    if (current > 1) {
        input.value = current - 1;
    }
}

function addToCartFromQuickView(productId) {
    const quantity = document.getElementById('quick-view-quantity').value;
    const variantId = quickViewSelectedVariantId;
    
    $.ajax({
        url: '{{ route("cart.add") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            product_id: productId,
            quantity: quantity,
            variant_id: variantId || null
        },
        success: function(response) {
            if (response.success) {
                // Use the notification function from the main layout
                if (typeof showNotification !== 'undefined') {
                    showNotification('Product added to cart!', 'success');
                }
                if (typeof updateCartCount !== 'undefined') {
                    updateCartCount(response.cart_count);
                }
                // Close the quick view modal
                closeQuickView();
            } else {
                if (typeof showNotification !== 'undefined') {
                    showNotification(response.message, 'error');
                }
            }
        },
        error: function() {
            if (typeof showNotification !== 'undefined') {
                showNotification('An error occurred. Please try again.', 'error');
            }
        }
    });
}

// Make sure closeQuickView function is available
function closeQuickView() {
    $('#quickViewModal').removeClass('flex').addClass('hidden');
    $('body').removeClass('overflow-hidden');
}
</script>