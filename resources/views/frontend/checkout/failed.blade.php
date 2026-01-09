@extends('layouts.app')

@section('title', $siteTitle)

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto text-center">
        <!-- Failed Icon -->
        <div class="mb-8">
            <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto">
                <i class="fas fa-times-circle text-red-500 text-5xl"></i>
            </div>
        </div>
        
        <!-- Failed Message -->
        <h1 class="text-3xl font-bold mb-4">Payment Failed</h1>
        <p class="text-gray-600 mb-8">
            We're sorry, but your payment for Order #{{ $order->order_code }} could not be processed.
            Please try again or contact support for assistance.
        </p>
        
        <!-- Order Details -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="grid grid-cols-2 gap-4 text-left">
                <div>
                    <p class="text-sm text-gray-500">Order Number</p>
                    <p class="font-semibold">{{ $order->order_code }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Date</p>
                    <p class="font-semibold">{{ $order->created_at->format('F j, Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Amount</p>
                    <p class="font-semibold text-red-600">{{ $order->formatted_total }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Payment Status</p>
                    <p class="font-semibold text-red-600">{{ ucfirst($order->payment_status) }}</p>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="space-y-4">
            <a href="{{ route('checkout.index') }}" class="btn-pink inline-block w-full sm:w-auto">
                <i class="fas fa-redo mr-2"></i> Try Payment Again
            </a>
            
            <a href="{{ route('cart.index') }}" class="btn-pink-outline inline-block w-full sm:w-auto ml-0 sm:ml-4">
                <i class="fas fa-shopping-cart mr-2"></i> Return to Cart
            </a>
            
            <div class="pt-8 mt-8 border-t">
                <h3 class="text-lg font-semibold mb-4">Need Help?</h3>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('contact') }}" class="text-pink-primary hover:text-pink-dark">
                        <i class="fas fa-headset mr-2"></i> Contact Support
                    </a>
                    <a href="tel:{{ $settingService->storePhone() }}" class="text-pink-primary hover:text-pink-dark">
                        <i class="fas fa-phone mr-2"></i> Call Us
                    </a>
                    <a href="https://wa.me/{{ $settingService->whatsappNumber() }}" 
                       target="_blank" 
                       class="text-pink-primary hover:text-pink-dark">
                        <i class="fab fa-whatsapp mr-2"></i> WhatsApp
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Troubleshooting Tips -->
        <div class="mt-12 pt-8 border-t">
            <h3 class="text-lg font-semibold mb-4">Troubleshooting Tips:</h3>
            <ul class="text-left max-w-md mx-auto space-y-2 text-gray-600">
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Check if your card has sufficient funds</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Verify your card details are correct</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Try using a different payment method</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Contact your bank for authorization</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection