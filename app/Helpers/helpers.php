<?php

if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $currency = null, $locale = null)
    {
        $currency = $currency ?: config('app.currency', 'USD');
        $symbol = config('app.currency_symbol', '$');
        
        return $symbol . number_format($amount, 2);
    }
}

if (!function_exists('getCountryName')) {
    function getCountryName($countryCode)
    {
        $countries = config('app.shipping.available_countries', []);
        return $countries[$countryCode] ?? $countryCode;
    }
}

if (!function_exists('getPhoneCode')) {
    function getPhoneCode($countryCode)
    {
        $phoneCodes = [
            'US' => '1', 'GB' => '44', 'CA' => '1', 'AU' => '61',
            'DE' => '49', 'FR' => '33', 'IT' => '39', 'ES' => '34',
            'JP' => '81', 'CN' => '86', 'IN' => '91', 'BR' => '55',
            'MX' => '52', 'NG' => '234', 'ZA' => '27', 'AE' => '971',
        ];
        
        return $phoneCodes[$countryCode] ?? '1';
    }
}

if (!function_exists('calculateShippingCost')) {
    function calculateShippingCost($country, $subtotal, $method = 'standard')
    {
        $baseRates = [
            'US' => ['standard' => 5.00, 'express' => 15.00, 'priority' => 25.00],
            'CA' => ['standard' => 8.00, 'express' => 20.00, 'priority' => 35.00],
            'GB' => ['standard' => 10.00, 'express' => 25.00, 'priority' => 45.00],
            'AU' => ['standard' => 15.00, 'express' => 30.00, 'priority' => 55.00],
            'EU' => ['standard' => 12.00, 'express' => 28.00, 'priority' => 50.00],
            'default' => ['standard' => 20.00, 'express' => 40.00, 'priority' => 70.00],
        ];
        
        if (isset($baseRates[$country])) {
            $rates = $baseRates[$country];
        } elseif (in_array($country, ['DE', 'FR', 'IT', 'ES', 'NL', 'BE', 'PT', 'IE', 'AT', 'CH'])) {
            $rates = $baseRates['EU'];
        } else {
            $rates = $baseRates['default'];
        }
        
        $shipping = $rates[$method] ?? $rates['standard'];
        
        $freeShippingThreshold = config('app.shipping.free_shipping_threshold', 100.00);
        
        if ($subtotal >= $freeShippingThreshold && $method === 'standard') {
            $shipping = 0;
        }
        
        return $shipping;
    }
}

if (!function_exists('calculateTaxAmount')) {
    function calculateTaxAmount($subtotal, $country)
    {
        $taxRates = [
            'US' => 0.00,
            'CA' => 0.05,
            'GB' => 0.20,
            'AU' => 0.10,
            'EU' => 0.21,
            'default' => 0.00,
        ];
        
        $euCountries = ['DE', 'FR', 'IT', 'ES', 'NL', 'BE', 'PT', 'IE', 'AT', 'CH'];
        if (in_array($country, $euCountries)) {
            $taxRate = $taxRates['EU'];
        } else {
            $taxRate = $taxRates[$country] ?? $taxRates['default'];
        }
        
        return $subtotal * $taxRate;
    }
}

if (!function_exists('generateOrderCode')) {
    function generateOrderCode()
    {
        return 'ORD' . date('YmdHis') . strtoupper(Str::random(6));
    }
}

if (!function_exists('generateDeliveryCode')) {
    function generateDeliveryCode()
    {
        return 'DEL' . strtoupper(Str::random(8));
    }
}