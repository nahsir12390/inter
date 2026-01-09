<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add currency-related settings
        $currencySettings = [
            [
                'key' => 'base_currency',
                'value' => 'USD',
                'type' => 'string',
                'group' => 'store',
                'label' => 'Base Currency (Accounting)',
                'description' => 'Currency used for internal accounting and conversions',
                'order' => 8,
                'is_public' => false,
                'is_encrypted' => false,
            ],
            [
                'key' => 'available_currencies',
                'value' => '["USD","NGN","GBP","EUR","CAD","AUD"]',
                'type' => 'json',
                'group' => 'store',
                'label' => 'Available Currencies',
                'description' => 'Currencies customers can select at checkout',
                'order' => 9,
                'is_public' => true,
                'is_encrypted' => false,
            ],
            [
                'key' => 'currency_rates',
                'value' => '{"USD":1.0,"NGN":1500.0,"GBP":0.8,"EUR":0.92,"CAD":1.35,"AUD":1.5}',
                'type' => 'json',
                'group' => 'store',
                'label' => 'Exchange Rates',
                'description' => 'Current exchange rates relative to base currency',
                'order' => 10,
                'is_public' => false,
                'is_encrypted' => false,
            ],
            [
                'key' => 'auto_update_rates',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'store',
                'label' => 'Auto-update Exchange Rates',
                'description' => 'Automatically fetch latest exchange rates daily',
                'order' => 11,
                'is_public' => false,
                'is_encrypted' => false,
            ],
            [
                'key' => 'currency_api_key',
                'value' => '',
                'type' => 'string',
                'group' => 'store',
                'label' => 'Currency API Key',
                'description' => 'API key for exchange rate service (exchangerate-api.com)',
                'order' => 12,
                'is_public' => false,
                'is_encrypted' => true,
            ],
            [
                'key' => 'supported_payment_methods',
                'value' => '["paystack","cash","bank_transfer"]',
                'type' => 'json',
                'group' => 'payment',
                'label' => 'Supported Payment Methods',
                'description' => 'Payment methods available to customers',
                'order' => 9,
                'is_public' => true,
                'is_encrypted' => false,
            ],
            [
                'key' => 'currency_conversion_fee',
                'value' => '2.5',
                'type' => 'decimal',
                'group' => 'payment',
                'label' => 'Currency Conversion Fee (%)',
                'description' => 'Additional fee applied when converting currencies',
                'order' => 10,
                'is_public' => true,
                'is_encrypted' => false,
            ],
            [
                'key' => 'default_checkout_currency',
                'value' => 'USD',
                'type' => 'string',
                'group' => 'store',
                'label' => 'Default Checkout Currency',
                'description' => 'Default currency shown at checkout',
                'order' => 13,
                'is_public' => true,
                'is_encrypted' => false,
            ],
            [
                'key' => 'allow_currency_selection',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'store',
                'label' => 'Allow Currency Selection',
                'description' => 'Let customers choose their preferred currency',
                'order' => 14,
                'is_public' => true,
                'is_encrypted' => false,
            ],
            [
                'key' => 'currency_decimal_places',
                'value' => '2',
                'type' => 'integer',
                'group' => 'store',
                'label' => 'Currency Decimal Places',
                'description' => 'Number of decimal places to show for prices',
                'order' => 15,
                'is_public' => false,
                'is_encrypted' => false,
            ],
            [
                'key' => 'currency_thousands_separator',
                'value' => ',',
                'type' => 'string',
                'group' => 'store',
                'label' => 'Thousands Separator',
                'description' => 'Character used to separate thousands',
                'order' => 16,
                'is_public' => false,
                'is_encrypted' => false,
            ],
            [
                'key' => 'currency_decimal_separator',
                'value' => '.',
                'type' => 'string',
                'group' => 'store',
                'label' => 'Decimal Separator',
                'description' => 'Character used as decimal point',
                'order' => 17,
                'is_public' => false,
                'is_encrypted' => false,
            ],
            [
                'key' => 'paystack_supported_currencies',
                'value' => '["USD","NGN","GHS","KES","ZAR","XOF"]',
                'type' => 'json',
                'group' => 'payment',
                'label' => 'Paystack Supported Currencies',
                'description' => 'Currencies supported by Paystack gateway',
                'order' => 11,
                'is_public' => false,
                'is_encrypted' => false,
            ],
        ];

        foreach ($currencySettings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                $setting
            );
        }
    }

    public function down(): void
    {
        DB::table('settings')
            ->whereIn('key', [
                'base_currency',
                'available_currencies',
                'currency_rates',
                'auto_update_rates',
                'currency_api_key',
                'supported_payment_methods',
                'currency_conversion_fee',
                'default_checkout_currency',
                'allow_currency_selection',
                'currency_decimal_places',
                'currency_thousands_separator',
                'currency_decimal_separator',
                'paystack_supported_currencies'
            ])
            ->delete();
    }
};