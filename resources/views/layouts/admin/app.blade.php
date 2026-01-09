<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Dashboard') - ACE ORBIS Admin</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    
    <!-- Custom styles -->
    <style>
        :root {
            --primary-pink: #FF4081;
            --secondary-pink: #F48FB1;
            --dark-pink: #C2185B;
            --light-pink: #FFF0F5;
            --teal: #26A69A;
            --gold: #FFB300;
            --purple: #7B1FA2;
            --blue: #2979FF;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fafb;
            -webkit-tap-highlight-color: transparent;
        }
        
        /* Fix for mobile touch */
        * {
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            -khtml-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        
        input, textarea, select {
            -webkit-user-select: text;
            -khtml-user-select: text;
            -moz-user-select: text;
            -ms-user-select: text;
            user-select: text;
        }
        
        /* Sidebar overlay fix */
        #sidebar-overlay {
            z-index: 40;
            transition: opacity 0.3s ease;
        }
        
        #sidebar-overlay.hidden {
            display: none !important;
        }
        
        #sidebar-overlay:not(.hidden) {
            display: block !important;
            opacity: 1;
        }
        
        /* Sidebar mobile fix */
        #sidebar {
            z-index: 50;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        /* Better mobile scrolling */
        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
        }
        
        /* Prevent horizontal scroll */
        html, body {
            overflow-x: hidden;
            max-width: 100%;
        }
        
        /* Better form inputs on mobile */
        input, select, textarea, button {
            font-size: 16px !important; /* Prevents iOS zoom */
            min-height: 44px; /* Minimum touch target */
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary-pink);
            border-radius: 4px;
        }
        
        /* Custom color classes */
        .bg-primary-pink { background-color: var(--primary-pink); }
        .text-primary-pink { color: var(--primary-pink); }
        .border-primary-pink { border-color: var(--primary-pink); }
        .hover\:bg-dark-pink:hover { background-color: var(--dark-pink); }
        
        .focus\:ring-primary-pink:focus { --tw-ring-color: var(--primary-pink); }
        .focus\:border-primary-pink:focus { border-color: var(--primary-pink); }
        .hover\:text-primary-pink:hover { color: var(--primary-pink); }
        
        /* Sidebar active link */
        .sidebar-link.active {
            background: linear-gradient(135deg, var(--primary-pink) 0%, var(--secondary-pink) 100%);
            color: white !important;
        }
        
        .sidebar-link.active i {
            color: white !important;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
        
        /* Mobile optimizations */
        @media (max-width: 640px) {
            .container {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            
            /* Better touch targets */
            button, a {
                min-height: 44px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            /* Improve spacing on mobile */
            .space-y-3 > * + * {
                margin-top: 0.75rem;
            }
            
            .space-y-4 > * + * {
                margin-top: 1rem;
            }
            
            /* Reduce font sizes for mobile */
            h1 {
                font-size: 1.5rem !important;
            }
            
            h2 {
                font-size: 1.25rem !important;
            }
            
            h3 {
                font-size: 1.125rem !important;
            }
        }
        
        /* Extra small screens */
        @media (max-width: 400px) {
            .text-sm {
                font-size: 0.8125rem !important;
            }
            
            .text-xs {
                font-size: 0.75rem !important;
            }
            
            .px-3 {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            
            .py-2 {
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }
        }
        
        /* Preloader */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        
        .spinner {
            width: 4rem;
            height: 4rem;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary-pink);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Preloader -->
    <div id="preloader">
        <div class="flex flex-col items-center">
            <div class="spinner"></div>
            <div class="mt-4 text-xl font-bold" style="color: var(--primary-pink);">ACE ORBIS Admin</div>
        </div>
    </div>

    <div class="flex min-h-screen">
        <!-- Mobile Sidebar Overlay - Fixed to handle clicks properly -->
        <div id="sidebar-overlay" 
             class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"
             onclick="hideSidebar()">
        </div>

        <!-- Sidebar -->
        @include('layouts.admin.sidebar')

        <div class="flex-1 flex flex-col w-full lg:w-auto">
            <!-- Header -->
            @include('layouts.admin.header')

            <!-- Main Content -->
            <main class="flex-1 p-3 sm:p-4 md:p-6 animate-fade-in">
                <!-- Page Header -->
                <div class="mb-4 sm:mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <div class="mb-3 md:mb-0">
                            <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800">@yield('title', 'Dashboard')</h1>
                            <nav class="flex mt-2" aria-label="Breadcrumb">
                                <ol class="flex items-center flex-wrap space-x-1 text-xs sm:text-sm">
                                    <li class="inline-flex items-center">
                                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-gray-700 hover:text-primary-pink">
                                            <i class="bi bi-house-door mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                                            Home
                                        </a>
                                    </li>
                                    @yield('breadcrumb')
                                </ol>
                            </nav>
                        </div>
                        <div class="mt-2 md:mt-0">
                            @yield('header-actions')
                        </div>
                    </div>
                </div>

                <!-- Alerts -->
                @if(session('success'))
                    <div class="mb-4 sm:mb-6 bg-green-100 border-l-4 border-green-500 rounded-r-lg p-3 sm:p-4">
                        <div class="flex items-center">
                            <i class="bi bi-check-circle-fill text-green-500 text-lg sm:text-xl mr-2 sm:mr-3"></i>
                            <div class="flex-1">
                                <p class="text-gray-800 text-sm sm:text-base">{{ session('success') }}</p>
                            </div>
                            <button type="button" onclick="this.parentElement.parentElement.remove()" class="ml-2 text-gray-500 hover:text-gray-700">
                                <i class="bi bi-x-lg text-sm sm:text-base"></i>
                            </button>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 sm:mb-6 bg-red-100 border-l-4 border-red-500 rounded-r-lg p-3 sm:p-4">
                        <div class="flex items-center">
                            <i class="bi bi-exclamation-circle-fill text-red-500 text-lg sm:text-xl mr-2 sm:mr-3"></i>
                            <div class="flex-1">
                                <p class="text-gray-800 text-sm sm:text-base">{{ session('error') }}</p>
                            </div>
                            <button type="button" onclick="this.parentElement.parentElement.remove()" class="ml-2 text-gray-500 hover:text-gray-700">
                                <i class="bi bi-x-lg text-sm sm:text-base"></i>
                            </button>
                        </div>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="mb-4 sm:mb-6 bg-amber-100 border-l-4 border-amber-500 rounded-r-lg p-3 sm:p-4">
                        <div class="flex items-center">
                            <i class="bi bi-exclamation-triangle-fill text-amber-500 text-lg sm:text-xl mr-2 sm:mr-3"></i>
                            <div class="flex-1">
                                <p class="text-gray-800 text-sm sm:text-base">{{ session('warning') }}</p>
                            </div>
                            <button type="button" onclick="this.parentElement.parentElement.remove()" class="ml-2 text-gray-500 hover:text-gray-700">
                                <i class="bi bi-x-lg text-sm sm:text-base"></i>
                            </button>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 sm:mb-6 bg-red-100 border-l-4 border-red-500 rounded-r-lg p-3 sm:p-4">
                        <div class="flex">
                            <i class="bi bi-exclamation-circle-fill text-red-500 text-lg sm:text-xl mr-2 sm:mr-3 mt-1"></i>
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-800 mb-2 text-sm sm:text-base">Please fix the following errors:</h3>
                                <ul class="list-disc pl-4 sm:pl-5 text-gray-700 text-xs sm:text-sm">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" onclick="this.parentElement.parentElement.remove()" class="ml-2 text-gray-500 hover:text-gray-700">
                                <i class="bi bi-x-lg text-sm sm:text-base"></i>
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Page Content -->
                <div>
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 py-3 px-4 sm:px-6">
                <div class="flex flex-col sm:flex-row justify-between items-center">
                    <div class="text-gray-600 mb-2 sm:mb-0 text-center sm:text-left text-xs sm:text-sm">
                        <strong class="text-gray-800">ACE ORBIS</strong> &copy; {{ date('Y') }}
                    </div>
                    <div class="text-gray-500 text-xs sm:text-sm">
                        Admin Panel v1.0
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Function to show sidebar
        function showSidebar() {
            $('#sidebar').removeClass('-translate-x-full');
            $('#sidebar-overlay').removeClass('hidden');
        }
        
        // Function to hide sidebar
        function hideSidebar() {
            $('#sidebar').addClass('-translate-x-full');
            $('#sidebar-overlay').addClass('hidden');
        }
        
        $(document).ready(function() {
            // Remove preloader
            setTimeout(() => {
                $('#preloader').fadeOut('slow');
            }, 500);
            
            // Mobile sidebar toggle
            $('#sidebar-toggle').click(function(e) {
                e.stopPropagation();
                showSidebar();
            });
            
            // Close sidebar when clicking on a link (for mobile)
            $(document).on('click', '.sidebar-link', function(e) {
                if (window.innerWidth < 1024) { // On mobile
                    setTimeout(hideSidebar, 300);
                }
            });
            
            // Close sidebar when clicking logout button
            $(document).on('click', '#logout-form button', function(e) {
                if (window.innerWidth < 1024) {
                    hideSidebar();
                }
            });
            
            // Add active class to current page
            const currentUrl = window.location.pathname;
            $('.sidebar-link').each(function() {
                const linkUrl = $(this).attr('href');
                if (linkUrl && currentUrl.startsWith(linkUrl)) {
                    $(this).addClass('active');
                }
            });
            
            // Notifications dropdown toggle
            $('#notifications-btn').click(function(e) {
                e.stopPropagation();
                $('#notifications-dropdown').toggleClass('hidden');
                $('#user-dropdown').addClass('hidden');
                $('#user-menu-arrow').removeClass('rotate-180');
            });
            
            // User dropdown toggle
            $('#user-menu-btn').click(function(e) {
                e.stopPropagation();
                $('#user-dropdown').toggleClass('hidden');
                $('#notifications-dropdown').addClass('hidden');
                $('#user-menu-arrow').toggleClass('rotate-180');
            });
            
            // Close dropdowns when clicking outside
            $(document).click(function() {
                $('#notifications-dropdown').addClass('hidden');
                $('#user-dropdown').addClass('hidden');
                $('#user-menu-arrow').removeClass('rotate-180');
            });
            
            // Prevent dropdowns from closing when clicking inside them
            $('#notifications-dropdown, #user-dropdown').click(function(e) {
                e.stopPropagation();
            });
            
            // Mobile search button
            $('.mobile-search-btn').click(function() {
                $('.mobile-search').toggleClass('hidden');
            });
            
            // Handle window resize
            $(window).resize(function() {
                if (window.innerWidth >= 1024) {
                    // On desktop, ensure sidebar is visible
                    $('#sidebar').removeClass('-translate-x-full');
                    $('#sidebar-overlay').addClass('hidden');
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>