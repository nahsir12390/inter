<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', $siteTitle ?? 'ACE ORBIS - Premium Shopping')</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('meta_description', $metaDescription ?? 'Shop premium products with international shipping')">
    <meta name="keywords" content="@yield('meta_keywords', $metaKeywords ?? 'ecommerce, luxury shopping, international delivery')">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pink-primary': '#ec4899',
                        'pink-light': '#fbcfe8',
                        'pink-dark': '#be185d',
                        'pink-accent': '#f472b6',
                        'pink-pale': '#fdf2f8',
                    },
                    fontFamily: {
                        'sans': ['Poppins', 'system-ui', 'sans-serif'],
                        'serif': ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
        /* Button styles */
        .btn-pink {
            background-color: #ec4899;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            display: inline-block;
            text-align: center;
            border: none;
            cursor: pointer;
        }
        .btn-pink-light {
    background-color: #fbcfe8; /* pink-light color */
    color: #be185d; /* pink-dark color */
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s;
    box-shadow: 0 2px 4px -1px rgba(0, 0, 0, 0.1);
    display: inline-block;
    text-align: center;
    border: none;
    cursor: pointer;
}

.btn-pink-light:hover {
    background-color: #f472b6; /* pink-accent color */
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}
        .btn-pink:hover {
            background-color: #be185d;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .btn-pink-outline {
            border: 2px solid #ec4899;
            color: #ec4899;
            padding: 8px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-block;
            text-align: center;
            background: transparent;
            cursor: pointer;
        }
        
        .btn-pink-outline:hover {
            background-color: #ec4899;
            color: white;
        }
        
        /* Form styles */
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #ec4899;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
        }
        
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    
    @stack('styles')
</head>
<body class="font-sans bg-pink-pale text-gray-800">
    <!-- Header -->
    <header class="sticky top-0 z-50 shadow-md bg-white">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-pink-primary rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-xl">A</span>
                    </div>
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-pink-dark">
                        ACE<span class="text-pink-primary">ORBIS</span>
                    </a>
                </div>

                <!-- Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="hover:text-pink-primary font-medium transition-colors">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="{{ route('products.index') }}" class="hover:text-pink-primary font-medium transition-colors">
                        <i class="fas fa-shopping-bag mr-2"></i>Shop
                    </a>
                    <a href="{{ route('about') }}" class="hover:text-pink-primary font-medium transition-colors">
                        <i class="fas fa-info-circle mr-2"></i>About
                    </a>
                    <a href="{{ route('contact') }}" class="hover:text-pink-primary font-medium transition-colors">
                        <i class="fas fa-envelope mr-2"></i>Contact
                    </a>
                </nav>

                <!-- Right Icons -->
                <div class="flex items-center space-x-6">
                    <!-- Search -->
                    <div class="relative group">
                        <button id="search-toggle" class="hover:text-pink-primary">
                            <i class="fas fa-search text-xl"></i>
                        </button>
                        <div id="search-box" class="hidden absolute right-0 top-full mt-2 w-80 bg-white rounded-lg shadow-xl p-4 border">
                            <form action="{{ route('search') }}" method="GET">
                                <input type="text" name="q" placeholder="Search products..." 
                                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-pink-primary focus:border-pink-primary">
                            </form>
                        </div>
                    </div>

                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative hover:text-pink-primary">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span id="cart-count" class="absolute -top-2 -right-2 bg-pink-primary text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            {{ $cartCount ?? 0 }}
                        </span>
                    </a>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-toggle" class="md:hidden text-2xl">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-white border-t">
            <div class="container mx-auto px-4 py-4 space-y-4">
                <a href="{{ route('home') }}" class="block py-2 hover:text-pink-primary">
                    <i class="fas fa-home mr-3"></i>Home
                </a>
                <a href="{{ route('products.index') }}" class="block py-2 hover:text-pink-primary">
                    <i class="fas fa-shopping-bag mr-3"></i>Shop
                </a>
                <a href="{{ route('about') }}" class="block py-2 hover:text-pink-primary">
                    <i class="fas fa-info-circle mr-3"></i>About
                </a>
                <a href="{{ route('contact') }}" class="block py-2 hover:text-pink-primary">
                    <i class="fas fa-envelope mr-3"></i>Contact
                </a>
                <a href="{{ route('track.index') }}" class="block py-2 hover:text-pink-primary">
                    <i class="fas fa-truck mr-3"></i>Track Order
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-20">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-pink-primary rounded-full flex items-center justify-center">
                            <span class="text-white font-bold">A</span>
                        </div>
                        <span class="text-xl font-bold">ACE<span class="text-pink-primary">ORBIS</span></span>
                    </div>
                    <p class="text-gray-300 mb-4">Premium international shopping experience with worldwide delivery.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-pink-primary">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-pink-primary">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-pink-primary">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-pink-primary">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-pink-light">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-pink-primary">Home</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-gray-300 hover:text-pink-primary">Shop</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-pink-primary">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-pink-primary">Contact</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-pink-light">Customer Service</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('track.index') }}" class="text-gray-300 hover:text-pink-primary">Track Order</a></li>
                        <li><a href="{{ route('terms') }}" class="text-gray-300 hover:text-pink-primary">Terms & Conditions</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-gray-300 hover:text-pink-primary">Privacy Policy</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-pink-primary">Help Center</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-pink-light">Contact Us</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-pink-primary mr-3"></i>
                            <span class="text-gray-300">{{ $settingService->storeEmail() }}</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone text-pink-primary mr-3"></i>
                            <span class="text-gray-300">{{ $settingService->storePhone() }}</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fab fa-whatsapp text-pink-primary mr-3"></i>
                            <span class="text-gray-300">{{ $settingService->whatsappNumber() }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} ACE ORBIS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
       <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        // Mobile Menu Toggle
        $('#mobile-menu-toggle').click(function() {
            $('#mobile-menu').slideToggle();
        });

        // Search Box Toggle
        $('#search-toggle').click(function() {
            $('#search-box').toggle();
        });

        // Update cart count dynamically
        function updateCartCount(count) {
            $('#cart-count').text(count);
        }

        // Quick Search
        $('#search-input').on('input', function() {
            const query = $(this).val();
            if (query.length > 1) {
                $.ajax({
                    url: '{{ route("search.quick") }}',
                    data: { q: query },
                    success: function(data) {
                        // Handle quick search results
                    }
                });
            }
        });

        // Add to cart
        function addToCart(productId, quantity = 1) {
            $.ajax({
                url: '{{ route("cart.add") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId,
                    quantity: quantity
                },
                success: function(response) {
                    if (response.success) {
                        updateCartCount(response.cart_count);
                        showNotification('Product added to cart!', 'success');
                    } else {
                        showNotification(response.message, 'error');
                    }
                }
            });
        }

        // Notification function
        function showNotification(message, type = 'success') {
            const alertClass = type === 'success' 
                ? 'bg-green-100 border-green-400 text-green-700' 
                : 'bg-red-100 border-red-400 text-red-700';
            
            const alert = `
                <div class="fixed top-4 right-4 z-50 border-l-4 ${alertClass} px-6 py-4 rounded shadow-lg max-w-sm animate-fade-in" 
                     id="notification">
                    <div class="flex items-center">
                        <span class="mr-3">${type === 'success' ? '✓' : '✗'}</span>
                        <span>${message}</span>
                    </div>
                </div>
            `;
            
            // Remove existing notification
            $('#notification').remove();
            
            // Add new notification
            $('body').append(alert);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                $('#notification').fadeOut(300, function() {
                    $(this).remove();
                });
            }, 1000);
        }

        // Cart count update function
        function updateCartCount(count) {
            $('#cart-count').text(count);
        }

        // Add CSS animation
        if (!$('#notification-styles').length) {
            $('head').append(`
                <style id="notification-styles">
                    @keyframes fadeIn {
                        from { opacity: 0; transform: translateY(-20px); }
                        to { opacity: 1; transform: translateY(0); }
                    }
                    .animate-fade-in {
                        animation: fadeIn 0.3s ease-out;
                    }
                </style>
            `);
        }

        // ========== NEW CODE ==========
        // Load cart count on every page
        $(document).ready(function() {
            // Get current cart count from server
            $.ajax({
                url: '{{ route("cart.count") }}',
                method: 'GET',
                success: function(response) {
                    if (response.count !== undefined) {
                        updateCartCount(response.count);
                    }
                },
                error: function(xhr) {
                    console.error('Failed to load cart count');
                }
            });
        });
        // ========== END NEW CODE ==========
        
    </script>


    @stack('scripts')
</body>
</html>