@extends('layouts.app')

@section('title', 'About Us - ' . $settingService->storeName())

@section('content')
<div class="container mx-auto px-4 py-16">
    <!-- Hero Section -->
    <div class="text-center mb-16">
        <h1 class="text-5xl font-bold text-gray-900 mb-6">About ACE ORBIS</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Redefining premium shopping with curated collections and worldwide delivery.
        </p>
    </div>

    <!-- Mission & Vision -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
        <div class="bg-pink-pale rounded-2xl p-8">
            <div class="w-16 h-16 bg-pink-primary rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-bullseye text-2xl text-white"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h3>
            <p class="text-gray-600">
                To provide customers worldwide with access to premium products through 
                a seamless shopping experience, combining luxury with convenience.
            </p>
        </div>
        
        <div class="bg-pink-pale rounded-2xl p-8">
            <div class="w-16 h-16 bg-pink-primary rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-eye text-2xl text-white"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Vision</h3>
            <p class="text-gray-600">
                To become the leading global marketplace for premium products, 
                connecting discerning customers with exceptional quality worldwide.
            </p>
        </div>
    </div>

    <!-- Story -->
    <div class="mb-16">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Our Story</h2>
        <div class="max-w-4xl mx-auto">
            <div class="prose prose-lg max-w-none">
                <p class="text-gray-600 mb-6">
                    Founded with a passion for excellence, ACE ORBIS emerged from a simple idea: 
                    to make premium shopping accessible to everyone, everywhere. 
                </p>
                <p class="text-gray-600 mb-6">
                    We believe that luxury shouldn't be limited by geography. Our platform 
                    bridges the gap between premium brands and international customers, 
                    offering a curated selection of products that meet the highest standards 
                    of quality and craftsmanship.
                </p>
                <p class="text-gray-600">
                    What sets us apart is our commitment to personalized service. 
                    Unlike traditional e-commerce platforms, we facilitate direct communication 
                    between customers and delivery agents through WhatsApp, ensuring a 
                    tailored delivery experience that meets individual needs.
                </p>
            </div>
        </div>
    </div>

    <!-- Values -->
    <div class="mb-16">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Our Values</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-pink-light rounded-full flex items-center justify-center">
                    <i class="fas fa-star text-2xl text-pink-primary"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Quality First</h3>
                <p class="text-gray-600">We meticulously curate every product to ensure exceptional quality.</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-pink-light rounded-full flex items-center justify-center">
                    <i class="fas fa-globe text-2xl text-pink-primary"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Global Access</h3>
                <p class="text-gray-600">Breaking geographical barriers to bring premium products worldwide.</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-pink-light rounded-full flex items-center justify-center">
                    <i class="fas fa-headset text-2xl text-pink-primary"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Personalized Service</h3>
                <p class="text-gray-600">Direct communication for tailored delivery and support.</p>
            </div>
        </div>
    </div>

    <!-- Contact Info -->
    <div class="bg-pink-pale rounded-2xl p-8">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-8">Get in Touch</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <i class="fas fa-envelope text-3xl text-pink-primary mb-4"></i>
                <h3 class="font-bold text-gray-900 mb-2">Email</h3>
                <p class="text-gray-600">{{ $storeEmail }}</p>
            </div>
            
            <div class="text-center">
                <i class="fas fa-phone text-3xl text-pink-primary mb-4"></i>
                <h3 class="font-bold text-gray-900 mb-2">Phone</h3>
                <p class="text-gray-600">{{ $storePhone }}</p>
            </div>
            
            <div class="text-center">
                <i class="fab fa-whatsapp text-3xl text-pink-primary mb-4"></i>
                <h3 class="font-bold text-gray-900 mb-2">WhatsApp</h3>
             {{-- Replace line 114 in your about.blade.php --}}
<p class="text-gray-600">{{ $settingService->whatsappNumber() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection