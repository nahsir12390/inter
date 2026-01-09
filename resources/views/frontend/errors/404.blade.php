@extends('frontend.layouts.app')

@section('title', 'Page Not Found - ' . ($settingService->storeName() ?? 'ACE ORBIS'))

@section('content')
<div class="min-h-[60vh] flex items-center justify-center px-4 py-12">
    <div class="text-center max-w-lg mx-auto">
        <div class="mb-8">
            <div class="text-pink-primary text-9xl font-bold mb-4">404</div>
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Page Not Found</h1>
            <p class="text-gray-600 mb-8">
                The page you're looking for doesn't exist or has been moved.
            </p>
        </div>
        
        <div class="space-y-4">
            <a href="{{ route('home') }}" class="btn-pink inline-block">
                <i class="fas fa-home mr-2"></i> Go to Homepage
            </a>
            <a href="{{ route('products.index') }}" class="btn-pink-outline inline-block ml-4">
                <i class="fas fa-shopping-bag mr-2"></i> Continue Shopping
            </a>
        </div>
        
        <div class="mt-12 pt-8 border-t border-gray-200">
            <h3 class="text-lg font-semibold mb-4">Need Help?</h3>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('contact') }}" class="text-pink-primary hover:text-pink-dark">
                    <i class="fas fa-envelope mr-2"></i> Contact Support
                </a>
                <a href="{{ route('track.index') }}" class="text-pink-primary hover:text-pink-dark">
                    <i class="fas fa-truck mr-2"></i> Track Your Order
                </a>
            </div>
        </div>
    </div>
</div>
@endsection