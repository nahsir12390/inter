<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\PaymentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // Total counts
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalBrands = Brand::count();
        
        // Revenue calculations
        $revenue = Order::where('payment_status', 'paid')->sum('total_amount');
        $thisMonthRevenue = Order::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');
            
        $todayRevenue = Order::where('payment_status', 'paid')
            ->whereDate('created_at', today())
            ->sum('total_amount');
            
        $averageOrderValue = $totalOrders > 0 ? $revenue / $totalOrders : 0;

        // Recent orders
        $recentOrders = Order::with('items')
            ->latest()
            ->take(10)
            ->get();
            
        // Low stock products
        $lowStockProducts = Product::where('track_quantity', true)
            ->whereColumn('quantity', '<=', 'low_stock_threshold')
            ->where('quantity', '>', 0)
            ->latest()
            ->take(10)
            ->get();
            
        // Out of stock products
        $outOfStockProducts = Product::where('track_quantity', true)
            ->where('quantity', '<=', 0)
            ->latest()
            ->take(10)
            ->get();
            
        // Order statistics
        $orderStats = [
            'pending' => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];
        
        // Payment statistics
        $paymentStats = [
            'paid' => Order::where('payment_status', 'paid')->count(),
            'pending' => Order::where('payment_status', 'pending')->count(),
            'failed' => Order::where('payment_status', 'failed')->count(),
            'refunded' => Order::where('payment_status', 'refunded')->count(),
        ];
        
        // Top selling products
     $topProducts = Product::select('products.*')
            ->addSelect([
                'total_sold' => OrderItem::selectRaw('COALESCE(SUM(quantity), 0)')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->where('orders.payment_status', 'paid')
                    ->whereColumn('order_items.product_id', 'products.id')
            ])
            ->orderBy('total_sold', 'desc')
            ->take(10)
            ->get();
            
        // Top categories
        $topCategories = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(10)
            ->get();
            
        // Recent payments
        $recentPayments = PaymentLog::with('order')
            ->latest()
            ->take(10)
            ->get();
        
        // Revenue chart data
        $revenueChartData = $this->getRevenueChartData();
        
        // Orders chart data
        $ordersChartData = $this->getOrdersChartData();
        
        // Create data array
        $data = [
            'totalOrders' => $totalOrders,
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'totalBrands' => $totalBrands,
            'revenue' => $revenue,
            'thisMonthRevenue' => $thisMonthRevenue,
            'todayRevenue' => $todayRevenue,
            'averageOrderValue' => $averageOrderValue,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
            'outOfStockProducts' => $outOfStockProducts,
            'orderStats' => $orderStats,
            'paymentStats' => $paymentStats,
            'topProducts' => $topProducts,
            'topCategories' => $topCategories,
            'recentPayments' => $recentPayments,
            'revenueChartData' => $revenueChartData,
            'ordersChartData' => $ordersChartData
        ];
        
        // Pass data to view
        return view('admin.dashboard.index', $data);
    }

    private function getRevenueChartData()
    {
        $months = [];
        $revenues = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $months[] = $month->format('M Y');
            
            $revenue = Order::where('payment_status', 'paid')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount');
                
            $revenues[] = $revenue;
        }

        return [
            'months' => $months,
            'revenues' => $revenues
        ];
    }

    private function getOrdersChartData()
    {
        $days = [];
        $orders = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $days[] = $day->format('D');
            
            $orderCount = Order::whereDate('created_at', $day->toDateString())
                ->count();
                
            $orders[] = $orderCount;
        }

        return [
            'days' => $days,
            'orders' => $orders
        ];
    }

    public function getDashboardStats(Request $request)
    {
        $request->validate([
            'period' => 'required|in:today,week,month,year'
        ]);

        $period = $request->period;
        
        switch ($period) {
            case 'today':
                $startDate = today();
                $endDate = today();
                break;
            case 'week':
                $startDate = now()->startOfWeek();
                $endDate = now()->endOfWeek();
                break;
            case 'month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                break;
        }

        $stats = [
            'orders' => Order::whereBetween('created_at', [$startDate, $endDate])->count(),
            'revenue' => Order::where('payment_status', 'paid')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('total_amount'),
            'products_sold' => DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.payment_status', 'paid')
                ->whereBetween('orders.created_at', [$startDate, $endDate])
                ->sum('order_items.quantity'),
            'new_customers' => Order::whereBetween('created_at', [$startDate, $endDate])
                ->distinct('customer_email')
                ->count('customer_email')
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'period' => $period
        ]);
    }
}