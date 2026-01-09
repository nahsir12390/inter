@extends('layouts.admin.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="inline-flex items-center">
        <span class="text-gray-600">Dashboard</span>
    </li>
@endsection

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Orders Card -->
        <div class="stats-card stats-card-orders rounded-2xl shadow-lg p-6 text-white">
            <div class="content">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm opacity-90">Total Orders</p>
                        <h3 class="text-3xl font-bold mt-2">{{ isset($totalOrders) ? $totalOrders : 0 }}</h3>
                        <p class="text-sm opacity-90 mt-2">+12% from last month</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-cart-check text-5xl opacity-30"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Revenue Card -->
        <div class="stats-card stats-card-revenue rounded-2xl shadow-lg p-6 text-white">
            <div class="content">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm opacity-90">Revenue</p>
                        <h3 class="text-3xl font-bold mt-2">${{ isset($revenue) ? number_format($revenue, 2) : '0.00' }}</h3>
                        <p class="text-sm opacity-90 mt-2">+18% from last month</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-currency-dollar text-5xl opacity-30"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Products Card -->
        <div class="stats-card stats-card-products rounded-2xl shadow-lg p-6 text-white">
            <div class="content">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm opacity-90">Total Products</p>
                        <h3 class="text-3xl font-bold mt-2">{{ isset($totalProducts) ? $totalProducts : 0 }}</h3>
                        <p class="text-sm opacity-90 mt-2">{{ isset($outOfStockProducts) ? $outOfStockProducts->count() : 0 }} out of stock</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-box-seam text-5xl opacity-30"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Categories Card -->
        <div class="stats-card stats-card-customers rounded-2xl shadow-lg p-6 text-white">
            <div class="content">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm opacity-90">Total Categories</p>
                        <h3 class="text-3xl font-bold mt-2">{{ isset($totalCategories) ? $totalCategories : 0 }}</h3>
                        <p class="text-sm opacity-90 mt-2">Active categories</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-tags text-5xl opacity-30"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts and Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Order Status -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Order Status</h3>
                    <select class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-pink">
                        <option>Last 7 days</option>
                        <option>Last 30 days</option>
                        <option>Last 90 days</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                    @if(isset($orderStats) && !empty($orderStats))
                        @foreach($orderStats as $status => $count)
                            <div class="text-center p-4 bg-gray-50 rounded-xl hover:shadow-md transition-shadow">
                                <div class="text-2xl font-bold text-primary-pink">{{ $count }}</div>
                                <div class="text-sm text-gray-600 mt-1 capitalize">{{ $status }}</div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-span-6 text-center py-8 text-gray-500">
                            No order statistics available
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Revenue Chart -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-6">Revenue Trend</h3>
                <canvas id="revenueChart" height="200"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Recent Orders & Low Stock -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Recent Orders</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @if(isset($recentOrders) && $recentOrders->count() > 0)
                            @foreach($recentOrders as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-primary-pink hover:underline">
                                            #{{ $order->id }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $order->customer_name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        ${{ number_format($order->total_amount, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium 
                                            @if($order->status == 'delivered') bg-green-100 text-green-800
                                            @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                                            @elseif($order->status == 'cancelled') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    No recent orders found
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200">
                <a href="{{ route('admin.orders.index') }}" class="text-primary-pink hover:underline flex items-center">
                    View all orders
                    <i class="bi bi-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
        
        <!-- Low Stock Products -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Low Stock Products</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @if(isset($lowStockProducts) && $lowStockProducts->count() > 0)
                            @foreach($lowStockProducts as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            @if($product->images && $product->images->first())
                                                <img src="{{ Storage::url($product->images->first()->image_path) }}" 
                                                     alt="{{ $product->name }}" 
                                                     class="w-10 h-10 rounded-lg object-cover mr-3">
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-gray-200 flex items-center justify-center mr-3">
                                                    <i class="bi bi-image text-gray-400"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-medium text-gray-900">{{ Str::limit($product->name, 25) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $product->sku ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-24 bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-amber-500 h-2 rounded-full" 
                                                     style="width: {{ min(100, ($product->quantity / max(1, $product->low_stock_threshold)) * 100) }}%"></div>
                                            </div>
                                            <span class="text-sm">{{ $product->quantity }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                            Low Stock
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                        
                        @if(isset($outOfStockProducts) && $outOfStockProducts->count() > 0)
                            @foreach($outOfStockProducts->take(5) as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            @if($product->images && $product->images->first())
                                                <img src="{{ Storage::url($product->images->first()->image_path) }}" 
                                                     alt="{{ $product->name }}" 
                                                     class="w-10 h-10 rounded-lg object-cover mr-3">
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-gray-200 flex items-center justify-center mr-3">
                                                    <i class="bi bi-image text-gray-400"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-medium text-gray-900">{{ Str::limit($product->name, 25) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $product->sku ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-red-600 font-medium">0</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Out of Stock
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                        
                        @if((!isset($lowStockProducts) || $lowStockProducts->count() == 0) && (!isset($outOfStockProducts) || $outOfStockProducts->count() == 0))
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    No low stock or out of stock products found
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200">
                <a href="{{ route('admin.products.index') }}" class="text-primary-pink hover:underline flex items-center">
                    Manage Products
                    <i class="bi bi-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        const revenueChart = new Chart(revenueCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: @json(isset($revenueChartData['months']) ? $revenueChartData['months'] : []),
                datasets: [{
                    label: 'Revenue',
                    data: @json(isset($revenueChartData['revenues']) ? $revenueChartData['revenues'] : []),
                    borderColor: '#FF4081',
                    backgroundColor: 'rgba(255, 64, 129, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return '$' + value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
</script>
@endsection