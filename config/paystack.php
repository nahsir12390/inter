<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Paystack Configuration
    |--------------------------------------------------------------------------
    |
    | These are static configurations that don't change often.
    | Payment keys (secret, public) come from database settings.
    |
    */

    'base_url' => env('PAYSTACK_BASE_URL', 'https://api.paystack.co'),
    'callback_url' => env('PAYSTACK_CALLBACK_URL', 'http://localhost:8000/payment/callback'),
    
    // Test mode and payment keys now come from database via SettingService
    // 'secret_key' => env('PAYSTACK_SECRET_KEY'),
    // 'public_key' => env('PAYSTACK_PUBLIC_KEY'),
    // 'test_mode' => env('PAYSTACK_TEST_MODE', true),
];