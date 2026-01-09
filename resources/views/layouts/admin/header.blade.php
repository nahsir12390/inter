<header class="bg-white shadow-sm border-b border-gray-200">
    <div class="flex items-center justify-between px-4 py-3 md:px-6">
        <!-- Mobile Menu Button -->
        <div class="lg:hidden">
            <button id="sidebar-toggle" class="text-gray-600 hover:text-primary-pink focus:outline-none">
                <i class="bi bi-list text-2xl"></i>
            </button>
        </div>
        
        <!-- Search (Hidden on mobile) -->
        <div class="hidden md:flex flex-1 max-w-xl mx-4">
            <div class="relative w-full">
                <input type="text" 
                       placeholder="Search orders, products..." 
                       class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent form-input">
                <i class="bi bi-search absolute left-3 top-3 text-gray-400"></i>
            </div>
        </div>
        
        <!-- Right Side -->
        <div class="flex items-center space-x-4">
            <!-- Mobile Search Button -->
            <button class="md:hidden text-gray-600 hover:text-primary-pink">
                <i class="bi bi-search text-xl"></i>
            </button>
            
            <!-- Notifications -->
            <div class="relative">
                <button class="relative text-gray-600 hover:text-primary-pink focus:outline-none" id="notifications-btn">
                    <i class="bi bi-bell text-xl"></i>
                    <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                        3
                    </span>
                </button>
                
                <!-- Notifications Dropdown -->
                <div id="notifications-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg py-2 z-50 border border-gray-200 hidden">
                    <div class="px-4 py-2 border-b border-gray-100">
                        <h3 class="font-semibold text-gray-800">Notifications</h3>
                    </div>
                    <div class="max-h-64 overflow-y-auto">
                        <a href="#" class="flex items-center px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                            <div class="w-8 h-8 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center mr-3">
                                <i class="bi bi-cart-check"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800">New order received</p>
                                <p class="text-xs text-gray-500">Order #12345 from John Doe</p>
                            </div>
                            <span class="text-xs text-gray-400">2 min ago</span>
                        </a>
                        <a href="#" class="flex items-center px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
                                <i class="bi bi-credit-card"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800">Payment successful</p>
                                <p class="text-xs text-gray-500">Order #12344 payment completed</p>
                            </div>
                            <span class="text-xs text-gray-400">1 hour ago</span>
                        </a>
                        <a href="#" class="flex items-center px-4 py-3 hover:bg-gray-50">
                            <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center mr-3">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800">Low stock alert</p>
                                <p class="text-xs text-gray-500">5 products are low in stock</p>
                            </div>
                            <span class="text-xs text-gray-400">3 hours ago</span>
                        </a>
                    </div>
                    <div class="px-4 py-2 border-t border-gray-100">
                        <a href="#" class="text-sm text-primary-pink font-medium hover:underline">View all notifications</a>
                    </div>
                </div>
            </div>
            
            <!-- User Menu -->
            <div class="relative">
                <button class="flex items-center space-x-2 focus:outline-none" id="user-menu-btn">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-semibold" style="background: linear-gradient(135deg, var(--primary-pink) 0%, var(--secondary-pink) 100%);">
                        {{ strtoupper(substr(Auth::guard('admin')->user()->name, 0, 1)) }}
                    </div>
                    <span class="hidden md:inline text-gray-700 font-medium">
                        {{ Auth::guard('admin')->user()->name }}
                    </span>
                    <i class="bi bi-chevron-down text-gray-500 transition-transform duration-200" id="user-menu-arrow"></i>
                </button>
                
                <!-- User Dropdown -->
                <div id="user-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50 border border-gray-200 hidden">
                    <div class="px-4 py-2 border-b border-gray-100">
                        <p class="text-sm font-medium text-gray-800">{{ Auth::guard('admin')->user()->name }}</p>
                        <p class="text-xs text-gray-500 capitalize">{{ Auth::guard('admin')->user()->role }}</p>
                    </div>
                    <a href="{{ route('admin.profile') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50">
                        <i class="bi bi-person mr-3 text-gray-500"></i> Profile
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50">
                        <i class="bi bi-gear mr-3 text-gray-500"></i> Settings
                    </a>
                    <div class="border-t border-gray-200 my-1"></div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-2 text-red-600 hover:bg-red-50">
                            <i class="bi bi-box-arrow-right mr-3"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>