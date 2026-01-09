<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ====================
// Frontend Routes
// ====================

// Test route - REMOVE THIS IF IT'S CAUSING ISSUES OR FIX THE SYNTAX
Route::get('/debug-paystack-flow', function() {
    // Simulate the exact flow
    $baseAmountUSD = 149.99;
    $rate = 1600;
    
    // Convert USD to NGN
    $amountNGN = $baseAmountUSD * $rate; // 239984
    
    // What PaystackService does
    $paystackService = app(\App\Services\PaystackService::class);
    $smallestUnit = $paystackService->convertToSmallestUnit($amountNGN, 'NGN');
    
    return response()->json([
        'step_1_base_usd' => $baseAmountUSD,
        'step_2_converted_ngn' => $amountNGN,
        'step_3_paystack_smallest_unit' => $smallestUnit,
        'step_4_calculation' => "{$amountNGN} × 100 = {$smallestUnit}",
        'step_5_what_paystack_shows' => "NGN " . number_format($smallestUnit),
        'step_6_what_it_should_show' => "₦" . number_format($smallestUnit / 100, 2),
        'conclusion' => 'If Paystack shows "NGN 23,998,400", it\'s treating it as Naira not Kobo!',
    ]);
});
// Home & Static Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');

// Product Routes
Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('products.index');
    
    // Specific routes come BEFORE generic routes
    Route::get('/quick-view/{id}', [ProductController::class, 'quickView'])->name('products.quick-view');
    Route::get('/category/{slug}', [ProductController::class, 'category'])->name('products.category');
    Route::get('/brand/{slug}', [ProductController::class, 'brand'])->name('products.brand');
    
    // Generic route comes LAST
    Route::get('/{slug}', [ProductController::class, 'show'])->name('products.show');
});

// Cart Routes
Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/count', [CartController::class, 'getCartCount'])->name('cart.count');
    Route::get('/summary', [CartController::class, 'getCartSummary'])->name('cart.summary');
});

// Checkout Routes
Route::prefix('checkout')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::post('/validate-phone', [CheckoutController::class, 'validatePhone'])->name('checkout.validate-phone');
    Route::get('/success/{orderCode}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/failed/{orderCode}', [CheckoutController::class, 'failed'])->name('checkout.failed');
});

// Payment Routes - UPDATED WITH NEW ROUTES
Route::prefix('payment')->group(function () {
    Route::get('/callback', [PaymentController::class, 'callback'])->name('payment.callback');
    Route::post('/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');
    Route::get('/status/{orderCode}', [PaymentController::class, 'checkPaymentStatus'])->name('payment.status');
    Route::post('/manual-verify', [PaymentController::class, 'manualVerify'])->name('payment.manual-verify');
    Route::get('/success', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/failed', [PaymentController::class, 'failed'])->name('payment.failed');
    Route::get('/pending', [PaymentController::class, 'pending'])->name('payment.pending');
});

// Track Order Routes
Route::prefix('track')->group(function () {
    Route::get('/', [TrackController::class, 'index'])->name('track.index');
    Route::post('/', [TrackController::class, 'track'])->name('track.order');
    Route::get('/{orderCode}/details', [TrackController::class, 'getOrderDetails'])->name('order.details');
});

// Search Routes
Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/search/quick', [SearchController::class, 'quickSearch'])->name('search.quick');

// ====================
// Admin Routes
// ====================

Route::prefix('admin')->name('admin.')->group(function () {
    
    // Authentication Routes
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    
    // Protected Admin Routes
    Route::middleware(['admin'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
        Route::post('/dashboard/stats', [DashboardController::class, 'getDashboardStats'])->name('dashboard.stats.post');
        
        // Settings Management
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
            Route::get('/group/{group}', [SettingController::class, 'group'])->name('group');
            Route::put('/', [SettingController::class, 'update'])->name('update');
            Route::post('/clear-cache', [SettingController::class, 'clearCache'])->name('clear-cache');
            Route::get('/{key}', [SettingController::class, 'show'])->name('show');
            Route::put('/group/{group}/update', [SettingController::class, 'updateGroup'])->name('group.update');
        });
        
        // Category Management
        Route::resource('categories', CategoryController::class);
        Route::post('categories/update-order', [CategoryController::class, 'updateOrder'])->name('categories.update-order');
        
        // Brand Management
        Route::resource('brands', BrandController::class);
        
        // Product Management
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [AdminProductController::class, 'index'])->name('index');
            Route::get('/create', [AdminProductController::class, 'create'])->name('create');
            Route::post('/', [AdminProductController::class, 'store'])->name('store');
            Route::get('/{product}', [AdminProductController::class, 'show'])->name('show');
            Route::get('/{product}/edit', [AdminProductController::class, 'edit'])->name('edit');
            Route::put('/{product}', [AdminProductController::class, 'update'])->name('update');
            Route::delete('/{product}', [AdminProductController::class, 'destroy'])->name('destroy');
            Route::post('/{product}/status', [AdminProductController::class, 'updateStatus'])->name('update-status');
            Route::post('/{product}/featured', [AdminProductController::class, 'updateFeatured'])->name('update-featured');
            Route::get('/export', [AdminProductController::class, 'export'])->name('export');
            Route::delete('/images/{image}', [AdminProductController::class, 'deleteImage'])->name('images.delete');
            Route::post('/{product}/reorder-images', [AdminProductController::class, 'reorderImages'])->name('reorder-images');
        });
        
        // Order Management
        Route::resource('orders', AdminOrderController::class);
        Route::post('orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::post('orders/{order}/update-payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
        Route::get('orders/{order}/print-invoice', [AdminOrderController::class, 'printInvoice'])->name('orders.print-invoice');
        Route::post('orders/export', [AdminOrderController::class, 'exportOrders'])->name('orders.export');
        Route::post('orders/{order}/resend-whatsapp', [AdminOrderController::class, 'resendWhatsAppLink'])->name('orders.resend-whatsapp');
        
        // Payment Management
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/', [AdminPaymentController::class, 'index'])->name('index');
            Route::get('/{payment}', [AdminPaymentController::class, 'show'])->name('show');
            Route::post('/{payment}/verify', [AdminPaymentController::class, 'verifyPayment'])->name('verify');
            Route::post('/{payment}/refund', [AdminPaymentController::class, 'refundPayment'])->name('refund');
            Route::post('/stats', [AdminPaymentController::class, 'getStats'])->name('stats');
        });
        
        // Admin User Management
        Route::resource('admins', AdminController::class)->except(['show']);
        Route::post('admins/{admin}/update-status', [AdminController::class, 'updateStatus'])->name('admins.update-status');
        Route::get('profile', [AdminController::class, 'profile'])->name('profile');
        Route::put('profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    });
});

// ====================
// API Routes for AJAX calls
// ====================

Route::prefix('api')->name('api.')->group(function () {
    // Get countries list
    Route::get('/countries', function () {
        $countries = [
            'US' => 'United States',
            'GB' => 'United Kingdom',
            'CA' => 'Canada',
            'AU' => 'Australia',
            'DE' => 'Germany',
            'FR' => 'France',
            'IT' => 'Italy',
            'ES' => 'Spain',
            'JP' => 'Japan',
            'CN' => 'China',
            'IN' => 'India',
            'BR' => 'Brazil',
            'MX' => 'Mexico',
            'NG' => 'Nigeria',
            'ZA' => 'South Africa',
            'AE' => 'United Arab Emirates',
            'GH' => 'Ghana',
            'KE' => 'Kenya',
            'TZ' => 'Tanzania',
            'RW' => 'Rwanda',
            'UG' => 'Uganda',
            'ET' => 'Ethiopia',
            'SD' => 'Sudan',
            'EG' => 'Egypt',
        ];
        
        return response()->json([
            'success' => true,
            'countries' => $countries
        ]);
    })->name('countries');
    
    // Get phone code for country
    Route::get('/phone-codes/{country}', function ($country) {
        $phoneCodes = [
            'US' => '1', 'GB' => '44', 'CA' => '1', 'AU' => '61',
            'DE' => '49', 'FR' => '33', 'IT' => '39', 'ES' => '34',
            'JP' => '81', 'CN' => '86', 'IN' => '91', 'BR' => '55',
            'MX' => '52', 'NG' => '234', 'ZA' => '27', 'AE' => '971',
            'GH' => '233', 'KE' => '254', 'TZ' => '255', 'RW' => '250',
            'UG' => '256', 'ET' => '251', 'SD' => '249', 'EG' => '20',
        ];
        
        return response()->json([
            'success' => true,
            'phone_code' => $phoneCodes[$country] ?? '1'
        ]);
    })->name('phone-codes');
    
    // Get currency info
    Route::get('/currency', function () {
        $settingService = app(\App\Services\SettingService::class);
        
        return response()->json([
            'success' => true,
            'currency' => $settingService->currency(),
            'symbol' => $settingService->currencySymbol(),
            'position' => $settingService->currencyPosition()
        ]);
    })->name('currency');
});

// ====================
// Additional Frontend Routes
// ====================

// Quick Add to Cart (AJAX)
Route::post('/quick-add-to-cart', [CartController::class, 'add'])->name('quick-add-to-cart');

// Get Shipping Estimate (if needed later)
Route::post('/get-shipping-estimate', function () {
    // This can be implemented later for shipping calculations
    return response()->json([
        'success' => true,
        'shipping_amount' => 0,
        'message' => 'Shipping fee will be negotiated via WhatsApp'
    ]);
})->name('get-shipping-estimate');

// Test Paystack Configuration
Route::get('/test-paystack', function() {
    $paystack = app(\App\Services\PaystackService::class);
    
    return response()->json([
        'configured' => $paystack->isConfigured(),
        'test_mode' => $paystack->paymentTestMode(),
        'callback_url' => $paystack->getCallbackUrl(),
        'connection_test' => $paystack->testConnection(),
        'reference' => $paystack->generateReference(),
        'simple_reference' => $paystack->generateSimpleReference(),
        'amount_conversion_100_usd' => $paystack->convertToSmallestUnit(100, 'USD'),
        'amount_conversion_100_ngn' => $paystack->convertToSmallestUnit(100, 'NGN'),
        'currency_for_ng' => $paystack->getCurrencyCode('NG'),
        'currency_for_us' => $paystack->getCurrencyCode('US'),
        'frontend_config' => $paystack->getFrontendConfig(),
    ]);
})->name('test.paystack');

// Test simple checkout
Route::get('/test-simple-checkout', function() {
    try {
        // Manually create an order without cart
        $order = \App\Models\Order::create([
            'order_code' => 'TEST' . time(),
            'delivery_code' => 'DEL' . strtoupper(uniqid()),
            'customer_name' => 'Test Customer',
            'customer_phone' => '1234567890',
            'customer_phone_country_code' => '234',
            'customer_email' => 'test@example.com',
            'customer_address' => 'Test Address',
            'customer_city' => 'Test City',
            'customer_state' => 'Test State',
            'customer_country' => 'NG',
            'customer_country_code' => 'NG',
            'subtotal' => 100,
            'tax_amount' => 0,
            'shipping_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 100,
            'currency' => 'NGN',
            'currency_rate' => 1,
            'payment_method' => 'cash',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
        
        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'order_code' => $order->order_code,
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
    }
})->name('test.simple-checkout');

// Test cart
Route::get('/test-cart', function() {
    $cart = new \App\Models\Cart();
    
    return response()->json([
        'cart_exists' => class_exists(\App\Models\Cart::class),
        'cart_methods' => get_class_methods($cart),
        'session_cart' => session()->get('cart', []),
        'cart_items' => $cart->items(),
        'cart_total' => $cart->total(),
    ]);
})->name('test.cart');

// Test order model
Route::get('/test-order', function() {
    return response()->json([
        'order_exists' => class_exists(\App\Models\Order::class),
        'order_table' => \Schema::hasTable('orders'),
        'order_columns' => \Schema::getColumnListing('orders'),
    ]);
})->name('test.order');

// ====================
// Utility Routes
// ====================

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toDateTimeString(),
        'environment' => app()->environment(),
        'version' => app()->version()
    ]);
});

// Clear cache (for development only - remove in production)
Route::get('/clear-cache', function () {
    if (app()->environment('local')) {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
        Artisan::call('route:clear');
        
        return response()->json([
            'success' => true,
            'message' => 'Cache cleared successfully'
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => 'Cache clear only available in local environment'
    ], 403);
})->name('clear-cache');

// ====================
// Image/Asset Routes
// ====================

// Serve storage files (for product images)
Route::get('/storage/{path}', function ($path) {
    $path = storage_path('app/public/' . $path);
    
    if (!file_exists($path)) {
        abort(404);
    }
    
    return response()->file($path);
})->where('path', '.*');

// ====================
// Fallback Route
// ====================

Route::fallback(function () {
    if (request()->is('admin/*')) {
        return redirect()->route('admin.login');
    }
    
    // Return 404 page
    return response()->view('frontend.errors.404', [], 404);
});

// ====================
// Development Routes (Only for local)
// ====================

  
