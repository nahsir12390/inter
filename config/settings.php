<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Settings Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains default values that will be used if settings
    | are not found in the database. After running the seeder, most
    | settings will come from the database via SettingService.
    |
    */
    
    'app' => [
        'name' => env('APP_NAME', 'ACE ORBIS'),
        'url' => env('APP_URL', 'http://localhost'),
        'env' => env('APP_ENV', 'production'),
        'debug' => env('APP_DEBUG', false),
    ],
    
    'paystack' => [
        'base_url' => env('PAYSTACK_BASE_URL', 'https://api.paystack.co'),
        'callback_url' => env('PAYSTACK_CALLBACK_URL', 'http://localhost:8000/payment/callback'),
    ],
    
    'shipping' => [
        'default_country' => env('DEFAULT_COUNTRY', 'US'),
        'available_countries' => [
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
        ],
        'free_shipping_threshold' => env('FREE_SHIPPING_THRESHOLD', 100.00),
    ],
    
    'products' => [
        'featured_limit' => env('FEATURED_PRODUCTS_LIMIT', 12),
        'new_limit' => env('NEW_PRODUCTS_LIMIT', 12),
        'related_limit' => env('RELATED_PRODUCTS_LIMIT', 8),
    ],
    
    'orders' => [
        'prefix' => env('ORDER_PREFIX', 'ORD'),
        'delivery_prefix' => env('DELIVERY_PREFIX', 'DEL'),
        'payment_prefix' => env('PAYMENT_PREFIX', 'PAY'),
        'code_length' => env('ORDER_CODE_LENGTH', 10),
        'delivery_code_length' => env('DELIVERY_CODE_LENGTH', 8),
    ],
    
    'cart' => [
        'expiry_days' => env('CART_EXPIRY_DAYS', 30),
        'max_items' => env('MAX_CART_ITEMS', 50),
        'min_order_amount' => env('MIN_ORDER_AMOUNT', 1.00),
    ],
    
    'images' => [
        'product_width' => env('PRODUCT_IMAGE_WIDTH', 800),
        'product_height' => env('PRODUCT_IMAGE_HEIGHT', 800),
        'thumbnail_width' => env('PRODUCT_THUMBNAIL_WIDTH', 300),
        'thumbnail_height' => env('PRODUCT_THUMBNAIL_HEIGHT', 300),
        'max_upload_size' => env('MAX_UPLOAD_SIZE', 2048), // in KB
        'allowed_types' => env('ALLOWED_IMAGE_TYPES', 'jpg,jpeg,png,gif,webp'),
    ],
    
    'tax' => [
        'included_in_price' => env('TAX_INCLUDED_IN_PRICE', false),
        'default_rate' => env('DEFAULT_TAX_RATE', 0), // 0% default for international
    ],
];