@extends('layouts.app')

@section('title', 'Order Confirmation - ' . $settingService->storeName())

@section('content')
<div class="container mx-auto px-4 py-16">
    <div class="max-w-2xl mx-auto text-center">
        <!-- Success Icon -->
        <div class="w-24 h-24 mx-auto mb-8 bg-green-100 rounded-full flex items-center justify-center">
            <i class="fas fa-check text-4xl text-green-600"></i>
        </div>

        <!-- Success Message -->
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Order Confirmed!</h1>
        <p class="text-xl text-gray-600 mb-8">
            Thank you for your order. We've sent a confirmation to <span class="font-semibold">{{ $order->customer_email }}</span>
        </p>

        <!-- Order Details -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Order Information</h3>
                    <div class="space-y-2">
                        <p><span class="text-gray-600">Order ID:</span> <span class="font-mono font-bold">{{ $order->order_code }}</span></p>
                        <p><span class="text-gray-600">Date:</span> {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
                        <p><span class="text-gray-600">Payment:</span> 
                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                                {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">Delivery Information</h3>
                    <div class="space-y-2">
                        <p><span class="text-gray-600">Name:</span> {{ $order->customer_name }}</p>
                        <p><span class="text-gray-600">Phone:</span> {{ $order->full_phone }}</p>
                        <p><span class="text-gray-600">Address:</span> {{ $order->customer_address }}</p>
                        <p><span class="text-gray-600">City:</span> {{ $order->customer_city }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="mt-8 pt-8 border-t">
                <h3 class="font-semibold text-gray-900 mb-4">Order Summary</h3>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <span class="text-gray-900">{{ $item->product_name }}</span>
                            <span class="text-gray-500 text-sm ml-2">× {{ $item->quantity }}</span>
                        </div>
                        <span class="font-semibold">{{ $settingService->formatPrice($item->subtotal) }}</span>
                    </div>
                    @endforeach
                    
                    <div class="pt-3 border-t">
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span class="text-pink-dark text-2xl">{{ $order->formatted_total }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- WhatsApp Button -->
        @if($order->whatsapp_link)
        <div class="mb-8">
            <div class="bg-green-50 border border-green-200 rounded-2xl p-6 mb-6">
                <div class="flex items-center justify-center mb-4">
                    <i class="fab fa-whatsapp text-3xl text-green-600 mr-3"></i>
                    <h3 class="text-xl font-semibold text-gray-900">Next Step: Arrange Delivery</h3>
                </div>
                <p class="text-gray-600 mb-6 text-center">
                    Contact our delivery agent via WhatsApp to negotiate the delivery fee and schedule.
                    The agent will coordinate pickup and delivery with you directly.
                </p>
                <a href="{{ $order->whatsapp_link }}" 
                   target="_blank"
                   class="block w-full bg-green-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-green-700 transition-colors flex items-center justify-center">
                    <i class="fab fa-whatsapp text-2xl mr-3"></i>
                    Open WhatsApp to Arrange Delivery
                </a>
                <p class="text-sm text-gray-500 text-center mt-4">
                    <i class="fas fa-info-circle mr-1"></i>
                    Please save this WhatsApp conversation for future reference
                </p>
            </div>
        </div>
        @endif

        <!-- Next Steps -->
        <div class="bg-pink-pale rounded-2xl p-8 mb-8">
            <h3 class="font-semibold text-gray-900 mb-6 text-center">What happens next?</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="w-12 h-12 mx-auto mb-4 bg-pink-light rounded-full flex items-center justify-center">
                        <i class="fas fa-comments text-xl text-pink-primary"></i>
                    </div>
                    <h4 class="font-medium text-gray-900 mb-2">1. WhatsApp Chat</h4>
                    <p class="text-sm text-gray-600">Negotiate delivery fee and schedule with agent</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 mx-auto mb-4 bg-pink-light rounded-full flex items-center justify-center">
                        <i class="fas fa-truck text-xl text-pink-primary"></i>
                    </div>
                    <h4 class="font-medium text-gray-900 mb-2">2. Delivery Arranged</h4>
                    <p class="text-sm text-gray-600">Agent confirms pickup and delivery details</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 mx-auto mb-4 bg-pink-light rounded-full flex items-center justify-center">
                        <i class="fas fa-box-open text-xl text-pink-primary"></i>
                    </div>
                    <h4 class="font-medium text-gray-900 mb-2">3. Receive Order</h4>
                    <p class="text-sm text-gray-600">Pay cash (if COD) and receive your items</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('track.order', ['order_code' => $order->order_code]) }}" 
               class="btn-pink-outline flex items-center justify-center">
                <i class="fas fa-truck mr-2"></i>
                Track Your Order
            </a>
            <a href="{{ route('home') }}" 
               class="btn-pink flex items-center justify-center">
                <i class="fas fa-shopping-bag mr-2"></i>
                Continue Shopping
            </a>
        </div>

        <!-- Help Section -->
        <div class="mt-12 pt-8 border-t">
            <h3 class="font-semibold text-gray-900 mb-4">Need help?</h3>
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="{{ route('contact') }}" 
                   class="text-pink-primary hover:text-pink-dark font-medium">
                    <i class="fas fa-headset mr-2"></i>Contact Support
                </a>
                <a href="{{ route('track.index') }}" 
                   class="text-pink-primary hover:text-pink-dark font-medium">
                    <i class="fas fa-question-circle mr-2"></i>FAQ
                </a>
                <a href="{{ route('terms') }}" 
                   class="text-pink-primary hover:text-pink-dark font-medium">
                    <i class="fas fa-file-alt mr-2"></i>Terms & Conditions
                </a>
            </div>
        </div>
    </div>
</div>
@endsection