<aside id="sidebar" class="w-64 bg-white border-r border-gray-200 fixed lg:static inset-y-0 left-0 z-30 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out h-screen overflow-y-auto">
    <!-- Logo -->
    <div class="h-16 flex items-center justify-center px-4" style="background: linear-gradient(135deg, var(--primary-pink) 0%, var(--dark-pink) 100%);">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                <i class="bi bi-shop text-2xl" style="color: var(--primary-pink);"></i>
            </div>
            <span class="text-white font-bold text-xl" style="font-family: 'Montserrat', sans-serif;">ACE ORBIS</span>
        </a>
    </div>
    
    <!-- Navigation -->
    <nav class="flex-1 py-4">
        <ul class="space-y-1 px-3">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 mr-3 text-lg text-gray-500"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>
            
            <!-- Products -->
            <li>
                <a href="{{ route('admin.products.index') }}" 
                   class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam mr-3 text-lg text-gray-500"></i>
                    <span class="font-medium">Products</span>
                </a>
            </li>
            
            <!-- Categories -->
            <li>
                <a href="{{ route('admin.categories.index') }}" 
                   class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags mr-3 text-lg text-gray-500"></i>
                    <span class="font-medium">Categories</span>
                </a>
            </li>
            
            <!-- Brands -->
            <li>
                <a href="{{ route('admin.brands.index') }}" 
                   class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                    <i class="bi bi-award mr-3 text-lg text-gray-500"></i>
                    <span class="font-medium">Brands</span>
                </a>
            </li>
            
            <!-- Orders -->
            <li>
                <a href="{{ route('admin.orders.index') }}" 
                   class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="bi bi-cart-check mr-3 text-lg text-gray-500"></i>
                    <span class="font-medium">Orders</span>
                    @php
                        $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
                    @endphp
                    @if($pendingOrders > 0)
                        <span class="ml-auto text-white text-xs px-2 py-1 rounded-full" style="background-color: var(--primary-pink);">{{ $pendingOrders }}</span>
                    @endif
                </a>
            </li>
            
            <!-- Payments -->
            <li>
                <a href="{{ route('admin.payments.index') }}" 
                   class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card mr-3 text-lg text-gray-500"></i>
                    <span class="font-medium">Payments</span>
                </a>
            </li>
            
            <!-- Settings -->
            <li>
                <a href="{{ route('admin.settings.index') }}" 
                   class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear mr-3 text-lg text-gray-500"></i>
                    <span class="font-medium">Settings</span>
                </a>
            </li>
            
            <!-- Divider -->
            <li class="pt-4">
                <div class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Administration</div>
            </li>
            
            <!-- Admin Users -->
            <li>
                <a href="{{ route('admin.admins.index') }}" 
                   class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                    <i class="bi bi-people mr-3 text-lg text-gray-500"></i>
                    <span class="font-medium">Admins</span>
                </a>
            </li>
            
            <!-- Profile -->
            <li>
                <a href="{{ route('admin.profile') }}" 
                   class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                    <i class="bi bi-person-circle mr-3 text-lg text-gray-500"></i>
                    <span class="font-medium">Profile</span>
                </a>
            </li>
            
            <!-- Logout -->
            <li>
                <form method="POST" action="{{ route('admin.logout') }}" id="logout-form">
                    @csrf
                    <button type="submit" 
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="w-full flex items-center px-4 py-3 text-red-600 rounded-lg hover:bg-red-50 transition-colors duration-200">
                        <i class="bi bi-box-arrow-right mr-3 text-lg"></i>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </nav>
    
    <!-- Sidebar Footer -->
    <div class="border-t border-gray-200 p-4 bg-gray-50">
        <div class="flex items-center">
            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold" style="background: linear-gradient(135deg, var(--primary-pink) 0%, var(--secondary-pink) 100%);">
                {{ strtoupper(substr(Auth::guard('admin')->user()->name, 0, 1)) }}
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-gray-800">{{ Auth::guard('admin')->user()->name }}</p>
                <p class="text-xs text-gray-500 capitalize">{{ Auth::guard('admin')->user()->role }}</p>
            </div>
        </div>
    </div>
</aside>