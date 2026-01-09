@extends('layouts.app')

@section('title', 'Shopping Cart - ' . $settingService->storeName())

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Shopping Cart</h1>
    <p class="text-gray-600 mb-8">Review your items and proceed to checkout</p>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            @if(count($cartItems) > 0)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <!-- Cart Header -->
                <div class="hidden md:grid grid-cols-12 gap-4 p-6 bg-gray-50 border-b text-sm font-semibold text-gray-700">
                    <div class="col-span-6">Product</div>
                    <div class="col-span-2 text-center">Price</div>
                    <div class="col-span-2 text-center">Quantity</div>
                    <div class="col-span-2 text-center">Total</div>
                </div>

                <!-- Cart Items -->
                @foreach($cartItems as $item)
                <div class="p-6 border-b last:border-b-0">
                    <div class="flex flex-col md:flex-row md:items-center gap-6">
                        <!-- Product Image & Info -->
                        <div class="flex items-start space-x-4 md:w-1/2">
                            <a href="{{ route('products.show', $item['product_slug']) }}" 
                               class="flex-shrink-0">
                                <img src="{{ $item['image'] }}" 
                                     alt="{{ $item['product_name'] }}"
                                     class="w-24 h-24 object-cover rounded-lg border border-gray-200">
                            </a>
                            <div class="flex-1">
                                <a href="{{ route('products.show', $item['product_slug']) }}" 
                                   class="font-semibold hover:text-pink-primary transition-colors">
                                    {{ $item['product_name'] }}
                                </a>
                                @if($item['variant_id'])
                                <p class="text-sm text-gray-500 mt-1">
                                    Variant: {{ \App\Models\ProductVariant::find($item['variant_id'])->name ?? 'N/A' }}
                                </p>
                                @endif
                                @if($item['attributes'] && count($item['attributes']) > 0)
                                <div class="mt-2">
                                    @foreach($item['attributes'] as $key => $value)
                                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded mr-2">
                                        {{ $key }}: {{ $value }}
                                    </span>
                                    @endforeach
                                </div>
                                @endif
                                <div class="mt-4 md:hidden">
                                    <button onclick="showRemoveModal('{{ $item['key'] }}')" 
                                            class="text-red-500 hover:text-red-700 text-sm">
                                        <i class="fas fa-trash mr-1"></i>Remove
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="md:w-1/6 text-center">
                            <div class="md:hidden text-sm text-gray-500 mb-1">Price</div>
                            <span class="font-semibold text-pink-dark">
                                {{ $settingService->formatPrice($item['price']) }}
                            </span>
                        </div>

                        <!-- Quantity -->
                        <div class="md:w-1/6">
                            <div class="md:hidden text-sm text-gray-500 mb-2">Quantity</div>
                            <div class="flex items-center justify-center">
                                <button onclick="updateQuantity('{{ $item['key'] }}', -1)" 
                                        class="w-8 h-8 border rounded-l-lg text-gray-600 hover:bg-gray-100 flex items-center justify-center">
                                    <i class="fas fa-minus text-sm"></i>
                                </button>
                                <input type="number" 
                                       id="quantity-{{ $item['key'] }}"
                                       value="{{ $item['quantity'] }}" 
                                       min="1"
                                       class="w-12 h-8 border-t border-b text-center focus:outline-none focus:ring-2 focus:ring-pink-primary focus:border-transparent"
                                       onchange="updateQuantityInput('{{ $item['key'] }}', this.value)">
                                <button onclick="updateQuantity('{{ $item['key'] }}', 1)" 
                                        class="w-8 h-8 border rounded-r-lg text-gray-600 hover:bg-gray-100 flex items-center justify-center">
                                    <i class="fas fa-plus text-sm"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Total -->
                        <div class="md:w-1/6 text-center">
                            <div class="md:hidden text-sm text-gray-500 mb-1">Total</div>
                            <span class="font-bold text-lg text-pink-dark" id="total-{{ $item['key'] }}">
                                {{ $settingService->formatPrice($item['price'] * $item['quantity']) }}
                            </span>
                        </div>

                        <!-- Remove Button (Desktop) -->
                        <div class="md:w-1/12 text-center hidden md:block">
                            <button onclick="showRemoveModal('{{ $item['key'] }}')" 
                                    class="text-red-500 hover:text-red-700">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- Cart Actions -->
                <div class="p-6 bg-gray-50">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                        <a href="{{ route('products.index') }}" 
                           class="btn-pink-outline">
                            <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
                        </a>
                        <button onclick="clearCart()" 
                                class="text-red-600 hover:text-red-800 font-medium">
                            <i class="fas fa-trash-alt mr-2"></i>Clear Cart
                        </button>
                    </div>
                </div>
            </div>
            @else
            <!-- Empty Cart -->
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <div class="w-24 h-24 mx-auto mb-6 bg-pink-light rounded-full flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-3xl text-pink-primary"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Your Cart is Empty</h3>
                <p class="text-gray-600 mb-8">Looks like you haven't added any items to your cart yet.</p>
                <a href="{{ route('products.index') }}" class="btn-pink">
                    <i class="fas fa-bag-shopping mr-2"></i>Start Shopping
                </a>
            </div>
            @endif
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            @if(count($cartItems) > 0)
            <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h3>
                
                <!-- Summary Details -->
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">{{ $settingService->formatPrice($subtotal) }}</span>
                    </div>
                    
                    @if($taxAmount > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax ({{ $taxRate }}%)</span>
                        <span class="font-semibold">{{ $settingService->formatPrice($taxAmount) }}</span>
                    </div>
                    @endif
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-semibold text-green-600">
                            {{ $shippingAmount == 0 ? 'Free' : $settingService->formatPrice($shippingAmount) }}
                        </span>
                    </div>
                    
                    <div class="border-t pt-4">
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span class="text-pink-dark text-2xl">{{ $settingService->formatPrice($total) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Checkout Button -->
                <a href="{{ route('checkout.index') }}" 
                   class="block w-full btn-pink text-center py-4 text-lg">
                    <i class="fas fa-lock mr-2"></i>Proceed to Checkout
                </a>

                <!-- Additional Info -->
                <div class="mt-8 space-y-4 text-sm text-gray-600">
                    <div class="flex items-start">
                        <i class="fas fa-shield-alt text-pink-primary mt-1 mr-3"></i>
                        <span>Secure checkout powered by Paystack</span>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-truck text-pink-primary mt-1 mr-3"></i>
                        <span>Delivery fee will be negotiated via WhatsApp after payment</span>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-headset text-pink-primary mt-1 mr-3"></i>
                        <span>Need help? <a href="{{ route('contact') }}" class="text-pink-primary hover:underline">Contact us</a></span>
                    </div>
                </div>
            </div>
            @endif

            <!-- Continue Shopping -->
            <div class="mt-6 bg-pink-pale rounded-2xl p-6">
                <h4 class="font-semibold text-gray-900 mb-4">Continue Shopping</h4>
                <div class="space-y-4">
                    <a href="{{ route('products.index') }}" 
                       class="flex items-center text-gray-700 hover:text-pink-primary transition-colors">
                        <i class="fas fa-bag-shopping mr-3"></i>
                        <span>Browse All Products</span>
                    </a>
                    <a href="{{ route('products.index', ['sort' => 'newest']) }}" 
                       class="flex items-center text-gray-700 hover:text-pink-primary transition-colors">
                        <i class="fas fa-star mr-3"></i>
                        <span>New Arrivals</span>
                    </a>
                    <a href="{{ route('products.index', ['is_featured' => true]) }}" 
                       class="flex items-center text-gray-700 hover:text-pink-primary transition-colors">
                        <i class="fas fa-fire mr-3"></i>
                        <span>Featured Products</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Remove Confirmation Modal -->
<div id="removeModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6">
        <div class="text-center">
            <div class="w-16 h-16 mx-auto mb-6 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-trash text-2xl text-red-600"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Remove Item</h3>
            <p class="text-gray-600 mb-6">Are you sure you want to remove this item from your cart?</p>
            <div class="flex gap-4">
                <button onclick="confirmRemove()" 
                        class="flex-1 bg-red-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-red-700 transition-colors">
                    Yes, Remove
                </button>
                <button onclick="closeRemoveModal()" 
                        class="flex-1 border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let itemToRemove = null;

function updateQuantity(key, change) {
    // Get current quantity from the input field
    const input = document.getElementById('quantity-' + key);
    if (!input) return;
    
    let currentQuantity = parseInt(input.value);
    if (isNaN(currentQuantity)) currentQuantity = 1;
    
    const newQuantity = currentQuantity + change;
    
    if (newQuantity < 1) {
        showRemoveModal(key);
        return;
    }
    
    // Update input value immediately for better UX
    input.value = newQuantity;
    
    sendUpdateRequest(key, newQuantity);
}

function updateQuantityInput(key, quantity) {
    quantity = parseInt(quantity);
    if (isNaN(quantity) || quantity < 1) {
        quantity = 1;
    }
    
    // Update input value
    const input = document.getElementById('quantity-' + key);
    if (input) {
        input.value = quantity;
    }
    
    sendUpdateRequest(key, quantity);
}

function sendUpdateRequest(key, quantity) {
    $.ajax({
        url: '{{ route("cart.update") }}',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        data: {
            key: key,
            quantity: quantity
        },
        success: function(response) {
            if (response.success) {
                // Update the cart count if response contains it
                if (response.cart_count !== undefined && typeof updateCartCount === 'function') {
                    updateCartCount(response.cart_count);
                }
                
                // Update the item total if provided
                if (response.item_total) {
                    const totalElement = document.getElementById('total-' + key);
                    if (totalElement) {
                        totalElement.textContent = response.item_total;
                    }
                }
                
                // Show success message
                if (typeof showNotification === 'function') {
                    showNotification('Quantity updated successfully!', 'success');
                } else {
                    // Fallback alert
                    alert('Quantity updated successfully!');
                }
                
                // Reload page after a short delay to update all totals
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                if (typeof showNotification === 'function') {
                    showNotification(response.message || 'Error updating quantity', 'error');
                } else {
                    alert(response.message || 'Error updating quantity');
                }
                // Reload to restore original state
                location.reload();
            }
        },
        error: function(xhr, status, error) {
            console.error('Cart update error:', error);
            if (typeof showNotification === 'function') {
                showNotification('Error updating quantity. Please try again.', 'error');
            } else {
                alert('Error updating quantity. Please try again.');
            }
            // Reload to restore original state
            location.reload();
        }
    });
}

function showRemoveModal(key) {
    itemToRemove = key;
    $('#removeModal').removeClass('hidden').addClass('flex');
    $('body').addClass('overflow-hidden');
}

function closeRemoveModal() {
    itemToRemove = null;
    $('#removeModal').removeClass('flex').addClass('hidden');
    $('body').removeClass('overflow-hidden');
}

function confirmRemove() {
    if (itemToRemove) {
        removeItem(itemToRemove);
    }
    closeRemoveModal();
}

function removeItem(key) {
    $.ajax({
        url: '{{ route("cart.remove") }}',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        data: {
            key: key
        },
        success: function(response) {
            if (response.success) {
                // Update cart count
                if (response.cart_count !== undefined && typeof updateCartCount === 'function') {
                    updateCartCount(response.cart_count);
                }
                
                // Show success message
                if (typeof showNotification === 'function') {
                    showNotification('Item removed from cart!', 'success');
                } else {
                    alert('Item removed from cart!');
                }
                
                // Reload page after a short delay
                setTimeout(() => {
                    location.reload();
                }, 1000);
            }
        },
        error: function(xhr) {
            if (typeof showNotification === 'function') {
                showNotification('Error removing item', 'error');
            } else {
                alert('Error removing item');
            }
        }
    });
}

function clearCart() {
    if (confirm('Are you sure you want to clear your cart? All items will be removed.')) {
        $.ajax({
            url: '{{ route("cart.clear") }}',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update cart count
                    if (response.cart_count !== undefined && typeof updateCartCount === 'function') {
                        updateCartCount(response.cart_count);
                    }
                    
                    // Show success message
                    if (typeof showNotification === 'function') {
                        showNotification('Cart cleared successfully!', 'success');
                    } else {
                        alert('Cart cleared successfully!');
                    }
                    
                    // Reload page
                    location.reload();
                }
            },
            error: function(xhr) {
                if (typeof showNotification === 'function') {
                    showNotification('Error clearing cart', 'error');
                } else {
                    alert('Error clearing cart');
                }
            }
        });
    }
}

// Close modal when clicking outside
$(document).on('click', '#removeModal', function(e) {
    if (e.target.id === 'removeModal') {
        closeRemoveModal();
    }
});

// Close modal with Escape key
$(document).keyup(function(e) {
    if (e.key === "Escape" && $('#removeModal').is(':visible')) {
        closeRemoveModal();
    }
});
</script>
@endpush