@extends('layouts.admin.app')

@section('title', 'Dashboard')

@section('breadcrumb')
<li class="inline-flex items-center">
    <span class="inline-flex items-center text-sm font-medium text-gray-700">
        <i class="bi bi-chevron-right mx-2"></i>
        Dashboard
    </span>
</li>
@endsection

@section('header-actions')
<div class="flex space-x-2">
    <button id="refreshStats" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
        <i class="bi bi-arrow-clockwise mr-2"></i>
        Refresh
    </button>
    <select id="periodFilter" class="form-input px-4 py-2 border border-gray-300 rounded-lg">
        <option value="today">Today</option>
        <option value="week" selected>This Week</option>
        <option value="month">This Month</option>
        <option value="year">This Year</option>
    </select>
</div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Revenue -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-800 mt-2">
                        {{ config('app.currency_symbol', '$') }}{{ number_format($revenue, 2) }}
                    </p>
                    <div class="flex items-center mt-2">
                        <span class="text-sm {{ $todayRevenue > 0 ? 'text-green-500' : 'text-gray-500' }}">
                            <i class="bi {{ $todayRevenue > 0 ? 'bi-arrow-up' : 'bi-dash' }} mr-1"></i>
                            Today: {{ config('app.currency_symbol', '$') }}{{ number_format($todayRevenue, 2) }}
                        </span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #10B981 0%, #34D399 100%);">
                    <i class="bi bi-cash-stack text-white text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-800 mt-2">{{ $totalOrders }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-gray-500">
                            <i class="bi bi-cart-check mr-1"></i>
                            Avg: {{ config('app.currency_symbol', '$') }}{{ number_format($averageOrderValue, 2) }}
                        </span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #3B82F6 0%, #60A5FA 100%);">
                    <i class="bi bi-cart-check text-white text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Products -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Products</p>
                    <p class="text-2xl font-bold text-gray-800 mt-2">{{ $totalProducts }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-red-500">
                            <i class="bi bi-exclamation-triangle mr-1"></i>
                            Low Stock: {{ $lowStockProducts->count() }}
                        </span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, var(--primary-pink) 0%, var(--secondary-pink) 100%);">
                    <i class="bi bi-box-seam text-white text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Categories & Brands -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Categories & Brands</p>
                    <div class="flex space-x-4 mt-2">
                        <div>
                            <p class="text-lg font-bold text-gray-800">{{ $totalCategories }}</p>
                            <p class="text-xs text-gray-500">Categories</p>
                        </div>
                        <div>
                            <p class="text-lg font-bold text-gray-800">{{ $totalBrands }}</p>
                            <p class="text-xs text-gray-500">Brands</p>
                        </div>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #8B5CF6 0%, #A78BFA 100%);">
                    <i class="bi bi-tags text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Revenue Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Revenue Overview</h3>
                <span class="text-sm text-gray-500">Last 6 Months</span>
            </div>
            <div class="h-64">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Orders Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Orders Overview</h3>
                <span class="text-sm text-gray-500">Last 7 Days</span>
            </div>
            <div class="h-64">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Middle Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Status -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Status</h3>
            <div class="space-y-3">
                @foreach($orderStats as $status => $count)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="w-3 h-3 rounded-full mr-2 {{ $status == 'pending' ? 'bg-yellow-500' : ($status == 'confirmed' ? 'bg-blue-500' : ($status == 'processing' ? 'bg-indigo-500' : ($status == 'shipped' ? 'bg-purple-500' : ($status == 'delivered' ? 'bg-green-500' : 'bg-red-500')))) }}"></span>
                        <span class="text-sm font-medium text-gray-700 capitalize">{{ $status }}</span>
                    </div>
                    <span class="text-sm font-bold text-gray-800">{{ $count }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Payment Status -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment Status</h3>
            <div class="space-y-3">
                @foreach($paymentStats as $status => $count)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="w-3 h-3 rounded-full mr-2 {{ $status == 'paid' ? 'bg-green-500' : ($status == 'pending' ? 'bg-yellow-500' : ($status == 'failed' ? 'bg-red-500' : 'bg-gray-500')) }}"></span>
                        <span class="text-sm font-medium text-gray-700 capitalize">{{ $status }}</span>
                    </div>
                    <span class="text-sm font-bold text-gray-800">{{ $count }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Top Categories -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Top Categories</h3>
                <a href="{{ route('admin.categories.index') }}" class="text-sm text-primary-pink hover:underline">View All</a>
            </div>
            <div class="space-y-3">
                @foreach($topCategories as $category)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-8 h-8 rounded-lg object-cover mr-3">
                        <span class="text-sm font-medium text-gray-700 truncate">{{ $category->name }}</span>
                    </div>
                    <span class="text-sm font-bold text-gray-800">{{ $category->products_count }} products</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Bottom Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Recent Orders</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-primary-pink hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-3 text-xs font-medium text-gray-500 uppercase">Order Code</th>
                            <th class="text-left py-3 text-xs font-medium text-gray-500 uppercase">Customer</th>
                            <th class="text-left py-3 text-xs font-medium text-gray-500 uppercase">Amount</th>
                            <th class="text-left py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-3">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-sm font-medium text-primary-pink hover:underline">
                                    {{ $order->order_code }}
                                </a>
                            </td>
                            <td class="py-3">
                                <div class="text-sm text-gray-700">{{ $order->customer_name }}</div>
                                <div class="text-xs text-gray-500">{{ $order->customer_email }}</div>
                            </td>
                            <td class="py-3 text-sm font-semibold text-gray-800">
                                {{ $order->formatted_total }}
                            </td>
                            <td class="py-3">
                                <span class="px-2 py-1 text-xs rounded-full {{ $order->status_badge_class }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Stock Alerts -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Stock Alerts</h3>
                <a href="{{ route('admin.products.index') }}" class="text-sm text-primary-pink hover:underline">Manage</a>
            </div>
            <div class="space-y-4">
                <!-- Low Stock -->
                <div>
                    <h4 class="text-sm font-medium text-amber-600 mb-2 flex items-center">
                        <i class="bi bi-exclamation-triangle mr-2"></i>
                        Low Stock ({{ $lowStockProducts->count() }})
                    </h4>
                    @if($lowStockProducts->count() > 0)
                        <div class="space-y-2">
                            @foreach($lowStockProducts->take(3) as $product)
                            <div class="flex items-center justify-between p-3 bg-amber-50 rounded-lg">
                                <div class="flex items-center">
                                    <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" class="w-10 h-10 rounded-lg object-cover mr-3">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $product->sku }}</p>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-amber-600">{{ $product->quantity }} left</span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 p-3 bg-gray-50 rounded-lg">No low stock products</p>
                    @endif
                </div>

                <!-- Out of Stock -->
                <div>
                    <h4 class="text-sm font-medium text-red-600 mb-2 flex items-center">
                        <i class="bi bi-x-circle mr-2"></i>
                        Out of Stock ({{ $outOfStockProducts->count() }})
                    </h4>
                    @if($outOfStockProducts->count() > 0)
                        <div class="space-y-2">
                            @foreach($outOfStockProducts->take(3) as $product)
                            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                                <div class="flex items-center">
                                    <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" class="w-10 h-10 rounded-lg object-cover mr-3">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $product->sku }}</p>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-red-600">Out of stock</span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 p-3 bg-gray-50 rounded-lg">No out of stock products</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Payments & Top Products -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Payments -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Recent Payments</h3>
                <a href="{{ route('admin.payments.index') }}" class="text-sm text-primary-pink hover:underline">View All</a>
            </div>
            <div class="space-y-3">
                @foreach($recentPayments as $payment)
                <div class="flex items-center justify-between p-3 border border-gray-100 rounded-lg hover:bg-gray-50">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $payment->short_reference }}</p>
                        <p class="text-xs text-gray-500">
                            Order: {{ $payment->order_code }}
                            @if($payment->order)
                                - {{ $payment->order->customer_name }}
                            @endif
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-800">{{ $payment->formatted_amount }}</p>
                        <span class="text-xs px-2 py-1 rounded-full {{ $payment->status_badge }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Top Selling Products</h3>
                <a href="{{ route('admin.products.index') }}" class="text-sm text-primary-pink hover:underline">View All</a>
            </div>
            <div class="space-y-3">
                @foreach($topProducts as $product)
                <div class="flex items-center justify-between p-3 border border-gray-100 rounded-lg hover:bg-gray-50">
                    <div class="flex items-center">
                        <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" class="w-10 h-10 rounded-lg object-cover mr-3">
                        <div>
                            <p class="text-sm font-medium text-gray-800 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">{{ $product->sku }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-800">{{ $product->total_sold ?? 0 }} sold</p>
                        <p class="text-xs text-gray-500">{{ $product->formatted_price }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<!-- Chart.js CSS (if needed) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.css">
@endpush

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: @json($revenueChartData['months']),
            datasets: [{
                label: 'Revenue',
                data: @json($revenueChartData['revenues']),
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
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
                        drawBorder: false
                    },
                    ticks: {
                        callback: function(value) {
                            return '{{ config('app.currency_symbol', '$') }}' + value.toLocaleString();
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

    // Orders Chart
    const ordersCtx = document.getElementById('ordersChart').getContext('2d');
    const ordersChart = new Chart(ordersCtx, {
        type: 'bar',
        data: {
            labels: @json($ordersChartData['days']),
            datasets: [{
                label: 'Orders',
                data: @json($ordersChartData['orders']),
                backgroundColor: '#3B82F6',
                borderRadius: 6,
                borderSkipped: false,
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
                        drawBorder: false
                    },
                    ticks: {
                        stepSize: 1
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

    // Period Filter
    const periodFilter = document.getElementById('periodFilter');
    const refreshBtn = document.getElementById('refreshStats');
    
    async function updateStats(period) {
        try {
            const response = await fetch('{{ route("admin.dashboard.stats") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ period: period })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Update stats in the UI
                document.querySelectorAll('.stats-card').forEach(card => {
                    // You can update specific stats here based on the response
                    console.log('Updated stats:', data.stats);
                });
                
                // Show notification
                showNotification('Stats updated successfully', 'success');
            }
        } catch (error) {
            console.error('Error updating stats:', error);
            showNotification('Error updating stats', 'error');
        }
    }
    
    periodFilter.addEventListener('change', function() {
        updateStats(this.value);
    });
    
    refreshBtn.addEventListener('click', function() {
        updateStats(periodFilter.value);
    });
    
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-x-0 opacity-100 ${type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'}`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-exclamation-circle'} mr-2"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Auto-refresh stats every 5 minutes
    setInterval(() => {
        updateStats(periodFilter.value);
    }, 300000);
});
</script>
@endpush