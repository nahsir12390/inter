@extends('layouts.admin.app')

@section('title', 'Edit Order - ' . $order->order_code)

@section('breadcrumb')
<li class="inline-flex items-center">
    <span class="inline-flex items-center text-sm font-medium text-gray-700">
        <i class="bi bi-chevron-right mx-2"></i>
        <a href="{{ route('admin.orders.index') }}" class="text-gray-700 hover:text-primary-pink">Orders</a>
        <i class="bi bi-chevron-right mx-2"></i>
        <a href="{{ route('admin.orders.show', $order) }}" class="text-gray-700 hover:text-primary-pink">{{ $order->order_code }}</a>
        <i class="bi bi-chevron-right mx-2"></i>
        Edit
    </span>
</li>
@endsection

@section('header-actions')
<div class="flex space-x-2">
    <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:opacity-90 transition">
        <i class="bi bi-eye mr-2"></i>
        View Order
    </a>
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
        <i class="bi bi-arrow-left mr-2"></i>
        Back to Orders
    </a>
</div>
@endsection

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800">Edit Order: {{ $order->order_code }}</h2>
        <div class="flex items-center space-x-2">
            <span class="px-3 py-1 text-sm rounded-full {{ $order->status_badge_class }}">
                {{ ucfirst($order->status) }}
            </span>
            <span class="px-3 py-1 text-sm rounded-full {{ $order->payment_status_badge_class }}">
                {{ ucfirst($order->payment_status) }}
            </span>
        </div>
    </div>
    
    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-6">
                <!-- Order Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1 required">
                        Order Status
                    </label>
                    <select id="status" name="status" class="form-input w-full rounded-lg" required>
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" {{ old('status', $order->status) == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Payment Status -->
                <div>
                    <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-1 required">
                        Payment Status
                    </label>
                    <select id="payment_status" name="payment_status" class="form-input w-full rounded-lg" required>
                        @foreach($paymentStatuses as $value => $label)
                            <option value="{{ $value }}" {{ old('payment_status', $order->payment_status) == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Customer Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800">Customer Information</h3>
                    
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-1 required">
                            Full Name
                        </label>
                        <input type="text" id="customer_name" name="customer_name" 
                               value="{{ old('customer_name', $order->customer_name) }}" 
                               class="form-input w-full rounded-lg" required>
                    </div>
                    
                    <div>
                        <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-1 required">
                            Phone Number
                        </label>
                        <input type="text" id="customer_phone" name="customer_phone" 
                               value="{{ old('customer_phone', $order->customer_phone) }}" 
                               class="form-input w-full rounded-lg" required>
                    </div>
                    
                    <div>
                        <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email Address
                        </label>
                        <input type="email" id="customer_email" name="customer_email" 
                               value="{{ old('customer_email', $order->customer_email) }}" 
                               class="form-input w-full rounded-lg">
                    </div>
                    
                    <div>
                        <label for="customer_address" class="block text-sm font-medium text-gray-700 mb-1">
                            Address
                        </label>
                        <textarea id="customer_address" name="customer_address" rows="3"
                                  class="form-input w-full rounded-lg">{{ old('customer_address', $order->customer_address) }}</textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="customer_city" class="block text-sm font-medium text-gray-700 mb-1">
                                City
                            </label>
                            <input type="text" id="customer_city" name="customer_city" 
                                   value="{{ old('customer_city', $order->customer_city) }}" 
                                   class="form-input w-full rounded-lg">
                        </div>
                        <div>
                            <label for="customer_state" class="block text-sm font-medium text-gray-700 mb-1">
                                State/Province
                            </label>
                            <input type="text" id="customer_state" name="customer_state" 
                                   value="{{ old('customer_state', $order->customer_state) }}" 
                                   class="form-input w-full rounded-lg">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Amounts -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800">Amounts</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Subtotal
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">{{ config('app.currency_symbol', '$') }}</span>
                            </div>
                            <input type="text" value="{{ $order->formatted_subtotal }}" 
                                   class="form-input pl-8 w-full rounded-lg bg-gray-50" readonly>
                        </div>
                    </div>
                    
                    <div>
                        <label for="shipping_amount" class="block text-sm font-medium text-gray-700 mb-1">
                            Shipping Amount
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">{{ config('app.currency_symbol', '$') }}</span>
                            </div>
                            <input type="number" id="shipping_amount" name="shipping_amount" step="0.01" min="0"
                                   value="{{ old('shipping_amount', $order->shipping_amount) }}" 
                                   class="form-input pl-8 w-full rounded-lg">
                        </div>
                    </div>
                    
                    <div>
                        <label for="tax_amount" class="block text-sm font-medium text-gray-700 mb-1">
                            Tax Amount
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">{{ config('app.currency_symbol', '$') }}</span>
                            </div>
                            <input type="number" id="tax_amount" name="tax_amount" step="0.01" min="0"
                                   value="{{ old('tax_amount', $order->tax_amount) }}" 
                                   class="form-input pl-8 w-full rounded-lg">
                        </div>
                    </div>
                    
                    <div>
                        <label for="discount_amount" class="block text-sm font-medium text-gray-700 mb-1">
                            Discount Amount
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">{{ config('app.currency_symbol', '$') }}</span>
                            </div>
                            <input type="number" id="discount_amount" name="discount_amount" step="0.01" min="0"
                                   value="{{ old('discount_amount', $order->discount_amount) }}" 
                                   class="form-input pl-8 w-full rounded-lg">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Total Amount
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">{{ config('app.currency_symbol', '$') }}</span>
                            </div>
                            <input type="text" value="{{ $order->formatted_total }}" 
                                   class="form-input pl-8 w-full rounded-lg bg-gray-50" readonly>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Recalculated automatically when amounts change</p>
                    </div>
                </div>
                
                <!-- Notes -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800">Notes</h3>
                    
                    <div>
                        <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-1">
                            Admin Notes
                        </label>
                        <textarea id="admin_notes" name="admin_notes" rows="4"
                                  class="form-input w-full rounded-lg">{{ old('admin_notes', $order->admin_notes) }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Internal notes visible only to admins</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Order Items Preview -->
        <div class="mt-8 pt-8 border-t border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Items</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-600">
                    <i class="bi bi-info-circle mr-2"></i>
                    Order items cannot be edited here. To modify items, please cancel this order and create a new one.
                </p>
            </div>
            
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($order->items as $item)
                        <tr>
                            <td class="px-4 py-4 text-sm text-gray-900">
                                {{ $item->product_name }}
                                @if($item->attributes_text)
                                <div class="text-xs text-gray-500">{{ $item->attributes_text }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-900">{{ $item->formatted_unit_price }}</td>
                            <td class="px-4 py-4 text-sm text-gray-900">{{ $item->quantity }}</td>
                            <td class="px-4 py-4 text-sm font-semibold text-gray-900">{{ $item->formatted_subtotal }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.orders.show', $order) }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-primary-pink text-white rounded-lg hover:opacity-90 transition">
                Update Order
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-calculate total when amounts change
    const shippingInput = document.getElementById('shipping_amount');
    const taxInput = document.getElementById('tax_amount');
    const discountInput = document.getElementById('discount_amount');
    const subtotal = {{ $order->subtotal }};
    
    function calculateTotal() {
        const shipping = parseFloat(shippingInput.value) || 0;
        const tax = parseFloat(taxInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;
        const total = subtotal + shipping + tax - discount;
        
        // Update total display (this is read-only)
        const totalInput = document.querySelector('input[value*="{{ config('app.currency_symbol', '$') }}"]');
        if (totalInput) {
            totalInput.value = '{{ config('app.currency_symbol', '$') }}' + total.toFixed(2);
        }
    }
    
    shippingInput.addEventListener('input', calculateTotal);
    taxInput.addEventListener('input', calculateTotal);
    discountInput.addEventListener('input', calculateTotal);
});
</script>
@endpush