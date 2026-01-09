@extends('layouts.admin.app')

@section('title', 'Order Details - ' . $order->order_code)

@section('breadcrumb')
<li class="inline-flex items-center">
    <span class="inline-flex items-center text-sm font-medium text-gray-700">
        <i class="bi bi-chevron-right mx-2"></i>
        <a href="{{ route('admin.orders.index') }}" class="text-gray-700 hover:text-primary-pink">Orders</a>
        <i class="bi bi-chevron-right mx-2"></i>
        Order Details
    </span>
</li>
@endsection

@section('header-actions')
<div class="flex space-x-2">
    <a href="{{ route('admin.orders.print-invoice', $order) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-purple-500 text-white rounded-lg hover:opacity-90 transition">
        <i class="bi bi-printer mr-2"></i>
        Print Invoice
    </a>
    <a href="{{ route('admin.orders.edit', $order) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:opacity-90 transition">
        <i class="bi bi-pencil-square mr-2"></i>
        Edit Order
    </a>
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
        <i class="bi bi-arrow-left mr-2"></i>
        Back to Orders
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Order Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Order Information</h3>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 text-sm rounded-full {{ $order->status_badge_class }}">
                        {{ ucfirst($order->status) }}
                    </span>
                    <span class="px-3 py-1 text-sm rounded-full {{ $order->payment_status_badge_class }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Order Details -->
                <div class="space-y-4">
                    <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Order Details</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Order Code:</span>
                            <span class="font-medium">{{ $order->order_code }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Delivery Code:</span>
                            <span class="font-medium">{{ $order->delivery_code }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Order Date:</span>
                            <span>{{ $order->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                        @if($order->paid_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Paid Date:</span>
                            <span>{{ $order->paid_at->format('M d, Y h:i A') }}</span>
                        </div>
                        @endif
                        @if($order->delivered_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Delivered Date:</span>
                            <span>{{ $order->delivered_at->format('M d, Y h:i A') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Payment Details -->
                <div class="space-y-4">
                    <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Payment Details</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Payment Method:</span>
                            <span class="capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Payment Reference:</span>
                            <span class="font-mono text-sm">{{ $order->payment_reference ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Currency:</span>
                            <span>{{ $order->currency }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Currency Rate:</span>
                            <span>{{ $order->currency_rate }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Notes -->
            @if($order->notes || $order->admin_notes)
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-3">Notes</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($order->notes)
                    <div>
                        <h5 class="text-xs font-medium text-gray-500 mb-1">Customer Notes</h5>
                        <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg">{{ $order->notes }}</p>
                    </div>
                    @endif
                    @if($order->admin_notes)
                    <div>
                        <h5 class="text-xs font-medium text-gray-500 mb-1">Admin Notes</h5>
                        <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg">{{ $order->admin_notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
        
        <!-- Customer Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Full Name</label>
                        <p class="text-gray-800">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                        <p class="text-gray-800">{{ $order->customer_email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Phone</label>
                        <p class="text-gray-800">{{ $order->full_phone }}</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Address</label>
                        <p class="text-gray-800">{{ $order->customer_address ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">City</label>
                            <p class="text-gray-800">{{ $order->customer_city ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">State</label>
                            <p class="text-gray-800">{{ $order->customer_state ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Country</label>
                            <p class="text-gray-800">{{ $order->customer_country ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Postal Code</label>
                            <p class="text-gray-800">{{ $order->customer_postal_code ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- WhatsApp Link -->
            @if($order->whatsapp_link)
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ $order->whatsapp_link }}" target="_blank" 
                   class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:opacity-90 transition">
                    <i class="bi bi-whatsapp mr-2"></i>
                    Contact Customer via WhatsApp
                </a>
            </div>
            @endif
        </div>
        
        <!-- Order Items -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Items</h3>
            <div class="overflow-x-auto">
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
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    @if($item->product && $item->product->main_image_url)
                                    <img src="{{ $item->product->main_image_url }}" 
                                         alt="{{ $item->product_name }}"
                                         class="w-10 h-10 rounded-lg object-cover mr-3">
                                    @endif
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $item->product_name }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            SKU: {{ $item->product_sku }}
                                        </div>
                                        @if($item->attributes_text)
                                        <div class="text-xs text-gray-500">
                                            {{ $item->attributes_text }}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-900">
                                @php
                                    $currencySymbol = config('app.currency_symbol', '$');
                                @endphp
                                {{ $currencySymbol }}{{ number_format($item->unit_price, 2) }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-900">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-4 py-4 text-sm font-semibold text-gray-900">
                                @php
                                    $currencySymbol = config('app.currency_symbol', '$');
                                @endphp
                                {{ $currencySymbol }}{{ number_format($item->subtotal, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Right Column: Summary & Actions -->
    <div class="space-y-6">
        <!-- Order Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h3>
            <div class="space-y-3">
                @php
                    $currencySymbol = config('app.currency_symbol', '$');
                @endphp
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal:</span>
                    <span class="font-medium">{{ $currencySymbol }}{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Shipping:</span>
                    <span class="font-medium">{{ $currencySymbol }}{{ number_format($order->shipping_amount, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tax:</span>
                    <span class="font-medium">{{ $currencySymbol }}{{ number_format($order->tax_amount, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Discount:</span>
                    <span class="font-medium text-red-500">-{{ $currencySymbol }}{{ number_format($order->discount_amount, 2) }}</span>
                </div>
                <div class="pt-3 border-t border-gray-200">
                    <div class="flex justify-between">
                        <span class="text-lg font-semibold text-gray-800">Total:</span>
                        <span class="text-lg font-bold text-gray-800">{{ $currencySymbol }}{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
            <div class="space-y-3">
                <!-- Status Update -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Update Status</label>
                    <select id="statusSelect" class="form-input w-full rounded-lg">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button onclick="updateStatus()" class="mt-2 w-full px-4 py-2 bg-primary-pink text-white rounded-lg hover:opacity-90 transition">
                        Update Status
                    </button>
                </div>
                
                <!-- Payment Status Update -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Update Payment Status</label>
                    <select id="paymentStatusSelect" class="form-input w-full rounded-lg">
                        <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                    <button onclick="updatePaymentStatus()" class="mt-2 w-full px-4 py-2 bg-blue-500 text-white rounded-lg hover:opacity-90 transition">
                        Update Payment
                    </button>
                </div>
                
                <!-- WhatsApp Notification -->
                @if($order->whatsapp_link)
                <a href="{{ $order->whatsapp_link }}" target="_blank" 
                   class="flex items-center justify-center w-full px-4 py-2 bg-green-500 text-white rounded-lg hover:opacity-90 transition">
                    <i class="bi bi-whatsapp mr-2"></i>
                    Send WhatsApp Update
                </a>
                @endif
                
                <!-- Delete Order -->
                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="flex items-center justify-center w-full px-4 py-2 bg-red-500 text-white rounded-lg hover:opacity-90 transition">
                        <i class="bi bi-trash mr-2"></i>
                        Delete Order
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Timeline -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Timeline</h3>
            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="w-2 h-2 bg-green-500 rounded-full mt-1 mr-3"></div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Order Created</p>
                        <p class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
                
                @if($order->paid_at)
                <div class="flex items-start">
                    <div class="w-2 h-2 bg-blue-500 rounded-full mt-1 mr-3"></div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Payment Received</p>
                        <p class="text-xs text-gray-500">{{ $order->paid_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
                @endif
                
                @if($order->delivered_at)
                <div class="flex items-start">
                    <div class="w-2 h-2 bg-purple-500 rounded-full mt-1 mr-3"></div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Order Delivered</p>
                        <p class="text-xs text-gray-500">{{ $order->delivered_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
                @endif
                
                <div class="flex items-start">
                    <div class="w-2 h-2 {{ $order->status == 'cancelled' ? 'bg-red-500' : 'bg-gray-300' }} rounded-full mt-1 mr-3"></div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Current Status: {{ ucfirst($order->status) }}</p>
                        <p class="text-xs text-gray-500">Updated: {{ $order->updated_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateStatus() {
    const status = document.getElementById('statusSelect').value;
    
    fetch('{{ route("admin.orders.update-status", $order) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Order status updated successfully', 'success');
            setTimeout(() => location.reload(), 1000);
        }
    });
}

function updatePaymentStatus() {
    const status = document.getElementById('paymentStatusSelect').value;
    
    fetch('{{ route("admin.orders.update-payment-status", $order) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ payment_status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Payment status updated successfully', 'success');
            setTimeout(() => location.reload(), 1000);
        }
    });
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-x-0 opacity-100 ${
        type === 'success' ? 'bg-green-500 text-white' : 
        type === 'error' ? 'bg-red-500 text-white' : 
        'bg-blue-500 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="bi ${
                type === 'success' ? 'bi-check-circle' : 
                type === 'error' ? 'bi-exclamation-circle' : 
                'bi-info-circle'
            } mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>
@endpush