@extends('layouts.app')

@section('title', $siteTitle)

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Order Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold mb-2">Order #{{ $order->order_code }}</h1>
                <div class="flex items-center gap-4 text-sm">
                    <span class="px-3 py-1 rounded-full {{ $order->status_badge_class }}">
                        {{ ucfirst($order->status) }}
                    </span>
                    <span class="px-3 py-1 rounded-full {{ $order->payment_status_badge_class }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                    <span class="text-gray-600">
                        <i class="far fa-calendar mr-1"></i>
                        {{ $order->created_at->format('F j, Y') }}
                    </span>
                </div>
            </div>
            
            @if($order->whatsapp_link)
                <a href="{{ $order->whatsapp_link }}" 
                   target="_blank" 
                   class="mt-4 md:mt-0 btn-pink flex items-center">
                    <i class="fab fa-whatsapp mr-2 text-xl"></i>
                    Contact Delivery Agent
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Timeline -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-6">Order Timeline</h2>
                <div class="space-y-8">
                    @php
                        $timeline = [
                            [
                                'date' => $order->created_at->format('Y-m-d H:i:s'),
                                'title' => 'Order Placed',
                                'description' => 'Your order has been received and is being processed.',
                                'icon' => 'fas fa-shopping-cart',
                                'completed' => true
                            ]
                        ];
                        
                        if($order->payment_status === 'paid') {
                            $timeline[] = [
                                'date' => $order->paid_at ? $order->paid_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s'),
                                'title' => 'Payment Confirmed',
                                'description' => 'Payment has been successfully processed.',
                                'icon' => 'fas fa-check-circle',
                                'completed' => true
                            ];
                        }
                        
                        if($order->status === 'confirmed') {
                            $timeline[] = [
                                'date' => $order->updated_at->format('Y-m-d H:i:s'),
                                'title' => 'Order Confirmed',
                                'description' => 'Your order has been confirmed and is being prepared.',
                                'icon' => 'fas fa-box',
                                'completed' => true
                            ];
                        }
                        
                        if($order->status === 'processing') {
                            $timeline[] = [
                                'date' => $order->updated_at->format('Y-m-d H:i:s'),
                                'title' => 'Processing',
                                'description' => 'Your order is being prepared for delivery.',
                                'icon' => 'fas fa-cog',
                                'completed' => true
                            ];
                        }
                        
                        if($order->status === 'shipped') {
                            $timeline[] = [
                                'date' => $order->updated_at->format('Y-m-d H:i:s'),
                                'title' => 'Shipped',
                                'description' => 'Your order has been shipped.',
                                'icon' => 'fas fa-shipping-fast',
                                'completed' => true
                            ];
                        }
                        
                        if($order->status === 'delivered') {
                            $timeline[] = [
                                'date' => $order->delivered_at ? $order->delivered_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s'),
                                'title' => 'Delivered',
                                'description' => 'Your order has been delivered.',
                                'icon' => 'fas fa-home',
                                'completed' => true
                            ];
                        }
                    @endphp
                    
                    @foreach($timeline as $item)
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full {{ $item['completed'] ? 'bg-pink-primary' : 'bg-gray-200' }} flex items-center justify-center">
                                    <i class="{{ $item['icon'] }} {{ $item['completed'] ? 'text-white' : 'text-gray-400' }}"></i>
                                </div>
                            </div>
                            <div class="ml-4 pb-8 border-l-2 border-gray-200 pl-4 {{ !$loop->last ? 'border-l-2' : '' }}">
                                <div class="text-sm text-gray-500">{{ date('F j, Y g:i A', strtotime($item['date'])) }}</div>
                                <h3 class="font-semibold mt-1">{{ $item['title'] }}</h3>
                                <p class="text-gray-600 mt-1">{{ $item['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                    
                    <!-- Current Status -->
                    @if($order->status !== 'delivered' && $order->status !== 'cancelled')
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full bg-pink-accent flex items-center justify-center animate-pulse">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm text-gray-500">Current Status</div>
                                <h3 class="font-semibold mt-1">
                                    @if($order->status === 'payment_received')
                                        Awaiting Delivery Arrangement
                                    @else
                                        {{ ucfirst($order->status) }}
                                    @endif
                                </h3>
                                <p class="text-gray-600 mt-1">
                                    @if($order->status === 'payment_received')
                                        Please contact the delivery agent via WhatsApp to arrange delivery details.
                                    @else
                                        Your order is currently being processed.
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                <h2 class="text-xl font-semibold mb-6">Order Items</h2>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-3">Product</th>
                                <th class="text-center py-3">Quantity</th>
                                <th class="text-right py-3">Price</th>
                                <th class="text-right py-3">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr class="border-b">
                                    <td class="py-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 w-16 h-16 bg-gray-100 rounded-lg mr-4 overflow-hidden">
                                                @if($item->product)
                                                    <img src="{{ $item->product->main_image_url }}" 
                                                         alt="{{ $item->product_name }}"
                                                         class="w-full h-full object-cover">
                                                @endif
                                            </div>
                                            <div>
                                                <h4 class="font-medium">{{ $item->product_name }}</h4>
                                                @if($item->attributes_text)
                                                    <p class="text-sm text-gray-500">{{ $item->attributes_text }}</p>
                                                @endif
                                                <p class="text-sm text-gray-500">{{ $item->product_sku }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center py-4">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="text-right py-4">
                                        {{ $item->formatted_unit_price }}
                                    </td>
                                    <td class="text-right py-4 font-medium">
                                        {{ $item->formatted_subtotal }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Order Summary & Customer Info -->
        <div class="space-y-6">
            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-6">Order Summary</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-medium">{{ $order->formatted_subtotal }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-medium">{{ $order->formatted_tax }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-medium">{{ $order->formatted_shipping }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Discount</span>
                        <span class="font-medium text-green-600">-{{ $order->formatted_discount }}</span>
                    </div>
                    @endif
                    <div class="border-t pt-3 mt-3">
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span>{{ $order->formatted_total }}</span>
                        </div>
                    </div>
                </div>
                
                @if($order->notes)
                    <div class="mt-6 pt-6 border-t">
                        <h3 class="font-semibold mb-2">Order Notes</h3>
                        <p class="text-gray-600 text-sm">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
            
            <!-- Customer Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-6">Customer Information</h2>
                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Name</h3>
                        <p class="mt-1">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Email</h3>
                        <p class="mt-1">{{ $order->customer_email }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Phone</h3>
                        <p class="mt-1">{{ $order->full_phone }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Shipping Address</h3>
                        <p class="mt-1">
                            {{ $order->customer_address }}<br>
                            {{ $order->customer_city }}, {{ $order->customer_state }}<br>
                            {{ $order->customer_country_name }}
                            @if($order->customer_postal_code)
                                <br>{{ $order->customer_postal_code }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-6">Need Help?</h2>
                <div class="space-y-3">
                    <a href="{{ route('contact') }}" class="btn-pink-outline block text-center">
                        <i class="fas fa-headset mr-2"></i> Contact Support
                    </a>
                    <a href="{{ route('products.index') }}" class="btn-pink block text-center">
                        <i class="fas fa-shopping-bag mr-2"></i> Continue Shopping
                    </a>
                    <a href="{{ route('track.index') }}" class="text-center block text-pink-primary hover:text-pink-dark">
                        <i class="fas fa-search mr-2"></i> Track Another Order
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection