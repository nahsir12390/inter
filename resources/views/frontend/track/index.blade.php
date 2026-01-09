@extends('layouts.app')

@section('title', 'Track Your Order - ' . $settingService->storeName())

@section('content')
<div class="container mx-auto px-4 py-16">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="w-20 h-20 mx-auto mb-6 bg-pink-light rounded-full flex items-center justify-center">
                <i class="fas fa-truck text-3xl text-pink-primary"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Track Your Order</h1>
            <p class="text-xl text-gray-600">Enter your order details to check the current status</p>
        </div>

        <!-- Track Form -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <form action="{{ route('track.order') }}" method="POST">
                @csrf
                
                <div class="space-y-6">
                    <!-- Order Code -->
                    <div>
                        <label for="order_code" class="form-label">Order Code *</label>
                        <input type="text" 
                               id="order_code" 
                               name="order_code" 
                               required
                               class="form-input"
                               placeholder="e.g., ORD20231215001"
                               value="{{ old('order_code') }}">
                        <p class="text-sm text-gray-500 mt-2">
                            You can find your order code in your confirmation email
                        </p>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="customer_email" class="form-label">Email Address *</label>
                        <input type="email" 
                               id="customer_email" 
                               name="customer_email" 
                               required
                               class="form-input"
                               placeholder="john@example.com"
                               value="{{ old('customer_email') }}">
                        <p class="text-sm text-gray-500 mt-2">
                            The email address used when placing the order
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full btn-pink py-4 text-lg">
                        <i class="fas fa-search mr-2"></i>Track Order
                    </button>
                </div>
            </form>

            <!-- Help Tips -->
            <div class="mt-8 pt-8 border-t">
                <h3 class="font-semibold text-gray-900 mb-4">Can't find your order?</h3>
                <div class="space-y-3">
                    <div class="flex items-start">
                        <i class="fas fa-envelope text-pink-primary mt-1 mr-3"></i>
                        <div>
                            <p class="font-medium">Check your email</p>
                            <p class="text-sm text-gray-600">Look for the confirmation email we sent after your order</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-spam text-pink-primary mt-1 mr-3"></i>
                        <div>
                            <p class="font-medium">Check spam folder</p>
                            <p class="text-sm text-gray-600">Sometimes emails end up in spam or promotions folder</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-headset text-pink-primary mt-1 mr-3"></i>
                        <div>
                            <p class="font-medium">Contact support</p>
                            <p class="text-sm text-gray-600">
                                <a href="{{ route('contact') }}" class="text-pink-primary hover:underline">Contact us</a> 
                                if you still can't find your order
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Status Guide -->
        <div class="bg-pink-pale rounded-2xl p-8">
            <h3 class="font-semibold text-gray-900 mb-6 text-center">Order Status Guide</h3>
            <div class="space-y-6">
                <!-- Timeline -->
                <div class="relative">
                    <!-- Line -->
                    <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-pink-primary"></div>
                    
                    <!-- Steps -->
                    <div class="space-y-10 relative">
                        <!-- Pending -->
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-pink-primary flex items-center justify-center flex-shrink-0 relative z-10">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div class="ml-6">
                                <h4 class="font-semibold text-gray-900">Pending</h4>
                                <p class="text-gray-600 mt-1">Order received, awaiting payment confirmation</p>
                            </div>
                        </div>

                        <!-- Payment Received -->
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-pink-accent flex items-center justify-center flex-shrink-0 relative z-10">
                                <i class="fas fa-money-bill-wave text-white"></i>
                            </div>
                            <div class="ml-6">
                                <h4 class="font-semibold text-gray-900">Payment Received</h4>
                                <p class="text-gray-600 mt-1">Payment confirmed, contact delivery agent via WhatsApp</p>
                            </div>
                        </div>

                        <!-- Processing -->
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-pink-light flex items-center justify-center flex-shrink-0 relative z-10">
                                <i class="fas fa-cog text-pink-dark"></i>
                            </div>
                            <div class="ml-6">
                                <h4 class="font-semibold text-gray-900">Processing</h4>
                                <p class="text-gray-600 mt-1">Order being prepared for delivery</p>
                            </div>
                        </div>

                        <!-- Shipped -->
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-pink-light flex items-center justify-center flex-shrink-0 relative z-10">
                                <i class="fas fa-shipping-fast text-pink-dark"></i>
                            </div>
                            <div class="ml-6">
                                <h4 class="font-semibold text-gray-900">Shipped</h4>
                                <p class="text-gray-600 mt-1">Order picked up by delivery agent</p>
                            </div>
                        </div>

                        <!-- Delivered -->
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0 relative z-10">
                                <i class="fas fa-check-circle text-green-600"></i>
                            </div>
                            <div class="ml-6">
                                <h4 class="font-semibold text-gray-900">Delivered</h4>
                                <p class="text-gray-600 mt-1">Order delivered successfully</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="mt-8 text-center">
            <p class="text-gray-600">Need immediate assistance?</p>
            <a href="{{ route('contact') }}" class="text-pink-primary hover:text-pink-dark font-medium inline-flex items-center mt-2">
                <i class="fas fa-headset mr-2"></i>
                Contact Customer Support
            </a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.form-input {
    @apply w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-primary focus:border-pink-primary transition-colors;
}

.form-label {
    @apply block text-sm font-medium text-gray-700 mb-2;
}
</style>
@endpush