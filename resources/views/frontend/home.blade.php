@extends('layouts.app')

@section('title', $siteTitle ?? 'ACE ORBIS - Premium Shopping')

@section('content')
<!-- Hero Banner -->
<section class="bg-gradient-to-r from-pink-500 to-pink-600 text-white py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <div class="animate-fadeIn">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Premium Shopping Experience</h1>
                <p class="text-xl mb-8 text-white/90">Discover amazing products with international shipping and secure payment.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}" 
                       class="bg-white text-pink-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition-all inline-flex items-center">
                        <i class="fas fa-shopping-bag mr-3"></i> Shop Now
                    </a>
                    <a href="#featured" 
                       class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white/10 transition-all">
                        <i class="fas fa-star mr-3"></i> Featured
                    </a>
                </div>
            </div>
            <div class="relative">
                <img src="{{ $heroImage }}" 
                     alt="Premium Shopping"
                     class="rounded-2xl shadow-2xl w-full h-64 md:h-80 object-cover">
                <div class="absolute -bottom-4 -left-4 bg-white text-gray-900 p-4 rounded-lg shadow-lg">
                    <div class="text-sm">Over</div>
                    <div class="text-2xl font-bold">{{ $totalProducts ?? '500+' }}</div>
                    <div class="text-sm">Products</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Grid -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Shop by Categories</h2>
            <p class="text-gray-600">Browse our premium collections</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('products.category', $category->slug) }}" 
               class="bg-gray-50 rounded-xl p-6 hover:bg-pink-50 hover:border-pink-200 border border-gray-200 transition-all group">
                <div class="w-16 h-16 mx-auto mb-4 bg-pink-100 rounded-full flex items-center justify-center group-hover:bg-pink-200">
                    @php
                        $icon = 'shopping-bag';
                        $name = strtolower($category->name);
                        if (str_contains($name, 'fashion') || str_contains($name, 'clothing')) $icon = 'tshirt';
                        if (str_contains($name, 'electronic')) $icon = 'laptop';
                        if (str_contains($name, 'home')) $icon = 'home';
                        if (str_contains($name, 'beauty')) $icon = 'spa';
                        if (str_contains($name, 'accessory')) $icon = 'gem';
                    @endphp
                    <i class="fas fa-{{ $icon }} text-2xl text-pink-600"></i>
                </div>
                <h3 class="font-semibold text-gray-900 text-center mb-2 group-hover:text-pink-600">{{ $category->name }}</h3>
                <p class="text-gray-500 text-sm text-center">{{ $category->products_count ?? 0 }} products</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section id="featured" class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Featured Products</h2>
                <p class="text-gray-600">Handpicked premium selections for you</p>
            </div>
            <a href="{{ route('products.index') }}" 
               class="mt-4 md:mt-0 text-pink-600 font-semibold hover:text-pink-700 inline-flex items-center">
                View All <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        @if($featuredProducts->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
            <div class="bg-white rounded-xl shadow-sm hover:shadow-xl transition-shadow duration-300">
                <div class="relative overflow-hidden rounded-t-xl">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <img src="{{ $product->main_image_url }}" 
                             alt="{{ $product->name }}"
                             class="w-full h-56 object-cover hover:scale-105 transition-transform duration-500">
                    </a>
                    @if($product->is_featured)
                    <div class="absolute top-3 left-3 bg-pink-600 text-white px-3 py-1 rounded text-xs font-semibold">
                        <i class="fas fa-star mr-1"></i> Featured
                    </div>
                    @endif
                    @if($product->hasDiscount())
                    <div class="absolute top-3 right-3 bg-red-600 text-white px-3 py-1 rounded text-xs font-semibold">
                        -{{ $product->discount_percentage }}%
                    </div>
                    @endif
                </div>
                
                <div class="p-5">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <h3 class="font-semibold text-gray-900 hover:text-pink-600 mb-2 line-clamp-2">{{ $product->name }}</h3>
                    </a>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-gray-900">{{ $settingService->formatPrice($product->price) }}</span>
                            @if($product->compare_price)
                            <span class="text-gray-400 line-through text-sm ml-2">{{ $settingService->formatPrice($product->compare_price) }}</span>
                            @endif
                        </div>
                        <span class="text-xs px-2 py-1 rounded {{ $product->stock_status === 'in_stock' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst(str_replace('_', ' ', $product->stock_status)) }}
                        </span>
                    </div>
                    
                    <button onclick="addToCart({{ $product->id }})" 
                            class="w-full bg-pink-600 hover:bg-pink-700 text-white py-3 rounded-lg font-semibold transition-colors">
                        <i class="fas fa-cart-plus mr-2"></i> Add to Cart
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <i class="fas fa-box-open text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-600">No featured products available</p>
        </div>
        @endif
    </div>
</section>

<!-- Flash Sale -->
@if($discountedProducts->count() > 0)
<section class="py-12 bg-gradient-to-r from-orange-500 to-red-500 text-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row items-center justify-between">
            <div class="lg:w-1/2 mb-8 lg:mb-0">
                <div class="inline-flex items-center bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full mb-6">
                    <i class="fas fa-bolt mr-2"></i>
                    <span class="font-semibold">FLASH SALE</span>
                </div>
                <h2 class="text-3xl font-bold mb-4">Limited Time Offers</h2>
                <p class="text-white/90 mb-8">Special discounts on premium products. Don't miss out!</p>
                
                <!-- Countdown -->
                <div class="grid grid-cols-4 gap-4 max-w-md mb-8">
                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold" id="flashDays">00</div>
                        <div class="text-sm opacity-80">Days</div>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold" id="flashHours">00</div>
                        <div class="text-sm opacity-80">Hours</div>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold" id="flashMinutes">00</div>
                        <div class="text-sm opacity-80">Minutes</div>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold" id="flashSeconds">00</div>
                        <div class="text-sm opacity-80">Seconds</div>
                    </div>
                </div>
                
                <a href="{{ route('products.index') }}?sort=discount" 
                   class="inline-flex items-center bg-white text-orange-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100">
                    View All Deals <i class="fas fa-arrow-right ml-3"></i>
                </a>
            </div>
            
            <!-- Featured Discounted Product -->
            @if($discountedProducts->first())
            <div class="lg:w-2/5">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <img src="{{ $discountedProducts->first()->main_image_url }}" 
                         alt="{{ $discountedProducts->first()->name }}"
                         class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h4 class="font-bold text-gray-900 mb-3">{{ $discountedProducts->first()->name }}</h4>
                        <div class="flex items-center mb-4">
                            <span class="text-2xl font-bold text-gray-900">{{ $settingService->formatPrice($discountedProducts->first()->price) }}</span>
                            @if($discountedProducts->first()->compare_price)
                            <span class="text-gray-400 line-through text-sm ml-3">{{ $settingService->formatPrice($discountedProducts->first()->compare_price) }}</span>
                            @endif
                        </div>
                        <button onclick="addToCart({{ $discountedProducts->first()->id }})" 
                                class="w-full bg-orange-600 hover:bg-orange-700 text-white py-3 rounded-lg font-semibold">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif

<!-- New Arrivals -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">New Arrivals</h2>
                <p class="text-gray-600">Freshly added to our collection</p>
            </div>
            <a href="{{ route('products.index') }}?sort=newest" 
               class="mt-4 md:mt-0 text-pink-600 font-semibold hover:text-pink-700 inline-flex items-center">
                View All New <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        @if($newProducts->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($newProducts as $product)
            <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow border border-gray-100">
                <div class="relative overflow-hidden rounded-t-xl">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <img src="{{ $product->main_image_url }}" 
                             alt="{{ $product->name }}"
                             class="w-full h-48 object-cover">
                    </a>
                    <div class="absolute top-3 left-3 bg-blue-600 text-white px-3 py-1 rounded text-xs font-semibold">
                        NEW
                    </div>
                </div>
                
                <div class="p-5">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <h4 class="font-semibold text-gray-900 hover:text-pink-600 mb-3 line-clamp-2">{{ $product->name }}</h4>
                    </a>
                    
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-lg font-bold text-gray-900">{{ $settingService->formatPrice($product->price) }}</span>
                        @if($product->compare_price)
                        <span class="text-gray-400 line-through text-sm">{{ $settingService->formatPrice($product->compare_price) }}</span>
                        @endif
                    </div>
                    
                    <button onclick="addToCart({{ $product->id }})" 
                            class="w-full border border-pink-600 text-pink-600 hover:bg-pink-600 hover:text-white py-2 rounded-lg font-medium transition-colors">
                        Add to Cart
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <i class="fas fa-box text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-600">No new products available</p>
        </div>
        @endif
    </div>
</section>

<!-- Features -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Why Shop With Us</h2>
            <p class="text-gray-600">Premium shopping experience</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center p-6">
                <div class="w-16 h-16 mx-auto mb-4 bg-pink-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-shipping-fast text-2xl text-pink-600"></i>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Worldwide Shipping</h3>
                <p class="text-gray-600 text-sm">We deliver to multiple countries worldwide</p>
            </div>
            
            <div class="text-center p-6">
                <div class="w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-shield-alt text-2xl text-blue-600"></i>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Secure Payment</h3>
                <p class="text-gray-600 text-sm">100% secure transactions with Paystack</p>
            </div>
            
            <div class="text-center p-6">
                <div class="w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fab fa-whatsapp text-2xl text-green-600"></i>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">WhatsApp Support</h3>
                <p class="text-gray-600 text-sm">24/7 customer support via WhatsApp</p>
            </div>
            
            <div class="text-center p-6">
                <div class="w-16 h-16 mx-auto mb-4 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-award text-2xl text-purple-600"></i>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Premium Quality</h3>
                <p class="text-gray-600 text-sm">Curated products with quality assurance</p>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-12 bg-pink-600 text-white">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-4">Stay Updated</h2>
            <p class="text-white/90 mb-8 text-lg">Subscribe to get exclusive offers and updates</p>
            
            <form class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
                <input type="email" 
                       placeholder="Enter your email"
                       class="flex-1 px-6 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-white">
                <button type="submit"
                        class="bg-white text-pink-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition-colors">
                    Subscribe
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-pink-600 mb-2">{{ $totalProducts ?? '500+' }}</div>
                <div class="text-gray-600">Premium Products</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-pink-600 mb-2">{{ $totalOrders ?? '2K+' }}</div>
                <div class="text-gray-600">Happy Customers</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-pink-600 mb-2">24/7</div>
                <div class="text-gray-600">Customer Support</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-pink-600 mb-2">50+</div>
                <div class="text-gray-600">Countries Served</div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .animate-fadeIn {
        animation: fadeIn 0.8s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush

@push('scripts')
<script>
    // Countdown Timer for Flash Sale
    function updateFlashCountdown() {
        const targetDate = new Date();
        targetDate.setDate(targetDate.getDate() + 2); // 2 days from now
        
        const now = new Date().getTime();
        const distance = targetDate - now;
        
        if (distance < 0) {
            document.getElementById('flashDays').innerText = '00';
            document.getElementById('flashHours').innerText = '00';
            document.getElementById('flashMinutes').innerText = '00';
            document.getElementById('flashSeconds').innerText = '00';
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        document.getElementById('flashDays').innerText = days.toString().padStart(2, '0');
        document.getElementById('flashHours').innerText = hours.toString().padStart(2, '0');
        document.getElementById('flashMinutes').innerText = minutes.toString().padStart(2, '0');
        document.getElementById('flashSeconds').innerText = seconds.toString().padStart(2, '0');
    }
    
    setInterval(updateFlashCountdown, 1000);
    updateFlashCountdown();
</script>
@endpush