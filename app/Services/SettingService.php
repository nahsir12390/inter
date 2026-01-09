<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SettingService
{
    protected $cacheDuration = 3600; // 1 hour

    public function get($key, $default = null)
    {
        return Cache::remember("setting.{$key}", $this->cacheDuration, function () use ($key, $default) {
            $value = Setting::getByKey($key, $default);
            
            // If value is an array (from JSON type), return it as is
            if (is_array($value)) {
                return $value;
            }
            
            // Check if it's a JSON string that should be decoded
            $setting = Setting::where('key', $key)->first();
            if ($setting && $setting->type === 'json' && is_string($value) && !empty($value)) {
                try {
                    $decoded = json_decode($value, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        return $decoded;
                    }
                } catch (\Exception $e) {
                    // If JSON decode fails, return as string
                }
            }
            
            return $value;
        });
    }

    public function set($key, $value): bool
    {
        Cache::forget("setting.{$key}");
        Setting::clearCache(); // Clear model caches too
        return Setting::setByKey($key, $value);
    }

    public function getGroup($group): array
    {
        return Cache::remember("settings.{$group}", $this->cacheDuration, function () use ($group) {
            return Setting::getGroup($group);
        });
    }

    public function getAll(): array
    {
        return Cache::remember('settings.all', $this->cacheDuration, function () {
            return Setting::getAllSettings();
        });
    }

    public function getPublic(): array
    {
        return Cache::remember('settings.public', $this->cacheDuration, function () {
            return Setting::getPublicSettings();
        });
    }

    // ========== E-COMMERCE SETTINGS ==========
    
    // General Settings
    public function storeName(): string
    {
        $value = $this->get('store_name', env('APP_NAME', 'ACE ORBIS'));
        return is_string($value) ? $value : (string) $value;
    }

    public function storeEmail(): string
    {
        $value = $this->get('store_email', 'contact@aceorbis.com');
        return is_string($value) ? $value : (string) $value;
    }

    public function storePhone(): string
    {
        $value = $this->get('store_phone', '+2348000000000');
        return is_string($value) ? $value : (string) $value;
    }

    public function storeAddress(): string
    {
        $value = $this->get('store_address', '123 E-commerce Street, Lagos, Nigeria');
        return is_string($value) ? $value : (string) $value;
    }

    // Currency Settings - DYNAMIC
    public function currency(): string
    {
        return $this->defaultCheckoutCurrency();
    }

    public function baseCurrency(): string
    {
        $value = $this->get('base_currency', 'USD');
        return is_string($value) ? $value : (string) $value;
    }

    public function availableCurrencies(): array
    {
        $currencies = $this->get('available_currencies', ['USD', 'NGN']);
        
        if (is_string($currencies)) {
            try {
                $decoded = json_decode($currencies, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            } catch (\Exception $e) {
                // Fall through
            }
        }
        
        return is_array($currencies) ? $currencies : ['USD'];
    }

    public function currencyRates(): array
    {
        $rates = $this->get('currency_rates', ['USD' => 1.0, 'NGN' => 1500.0]);
        
        if (is_string($rates)) {
            try {
                $decoded = json_decode($rates, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            } catch (\Exception $e) {
                // Fall through
            }
        }
        
        return is_array($rates) ? $rates : ['USD' => 1.0];
    }

    public function defaultCheckoutCurrency(): string
    {
        $value = $this->get('default_checkout_currency', 'USD');
        return is_string($value) ? $value : (string) $value;
    }

    public function allowCurrencySelection(): bool
    {
        return (bool) $this->get('allow_currency_selection', true);
    }

    public function currencySymbol(): string
    {
        $value = $this->get('currency_symbol', '$');
        return is_string($value) ? $value : (string) $value;
    }

    public function currencyPosition(): string
    {
        $value = $this->get('currency_position', 'left');
        return is_string($value) ? $value : (string) $value;
    }

    public function currencyDecimalPlaces(): int
    {
        return (int) $this->get('currency_decimal_places', 2);
    }

    public function currencyThousandsSeparator(): string
    {
        $value = $this->get('currency_thousands_separator', ',');
        return is_string($value) ? $value : (string) $value;
    }

    public function currencyDecimalSeparator(): string
    {
        $value = $this->get('currency_decimal_separator', '.');
        return is_string($value) ? $value : (string) $value;
    }

    public function supportedPaymentMethods(): array
    {
        $methods = $this->get('supported_payment_methods', ['paystack', 'cash']);
        
        if (is_string($methods)) {
            try {
                $decoded = json_decode($methods, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            } catch (\Exception $e) {
                // Fall through
            }
        }
        
        return is_array($methods) ? $methods : ['paystack', 'cash'];
    }

    public function currencyConversionFee(): float
    {
        return (float) $this->get('currency_conversion_fee', 2.5);
    }

    public function autoUpdateRates(): bool
    {
        return (bool) $this->get('auto_update_rates', false);
    }

    public function currencyApiKey(): string
    {
        $value = $this->get('currency_api_key', '');
        return is_string($value) ? $value : (string) $value;
    }

    public function paystackSupportedCurrencies(): array
    {
        $currencies = $this->get('paystack_supported_currencies', ['USD', 'NGN']);
        
        if (is_string($currencies)) {
            try {
                $decoded = json_decode($currencies, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            } catch (\Exception $e) {
                // Fall through
            }
        }
        
        return is_array($currencies) ? $currencies : ['USD', 'NGN'];
    }

    // Price Formatting Methods
    public function formatPrice($amount): string
    {
        return $this->formatPriceForCurrency($amount, $this->defaultCheckoutCurrency());
    }

    public function formatPriceForCurrency($amount, $currency = null): string
    {
        if ($currency === null) {
            $currency = $this->defaultCheckoutCurrency();
        }
        
        $symbols = [
            'USD' => '$',
            'NGN' => '₦', 
            'GBP' => '£',
            'EUR' => '€',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'JPY' => '¥',
            'CNY' => '¥',
            'GHS' => 'GH₵',
            'KES' => 'KSh',
            'ZAR' => 'R',
            'XOF' => 'CFA'
        ];
        
        $symbol = $symbols[$currency] ?? $currency . ' ';
        $position = $this->currencyPosition();
        $decimalPlaces = $this->currencyDecimalPlaces();
        $thousandsSeparator = $this->currencyThousandsSeparator();
        $decimalSeparator = $this->currencyDecimalSeparator();
        
        $formatted = number_format(
            (float) $amount, 
            $decimalPlaces, 
            $decimalSeparator, 
            $thousandsSeparator
        );
        
        return match($position) {
            'left' => $symbol . $formatted,
            'right' => $formatted . $symbol,
            'left_space' => $symbol . ' ' . $formatted,
            'right_space' => $formatted . ' ' . $symbol,
            default => $symbol . $formatted
        };
    }

    // Currency Conversion Methods
   public function convertAmount($amount, $fromCurrency, $toCurrency = null): float
{
    if ($toCurrency === null) {
        $toCurrency = $this->defaultCheckoutCurrency();
    }
    
    if ($fromCurrency === $toCurrency) {
        return (float) $amount;
    }
    
    $rates = $this->currencyRates();
    
    // If rates aren't set properly, return the amount
    if (!isset($rates[$fromCurrency]) || !isset($rates[$toCurrency])) {
        Log::warning('Currency rates missing', [
            'from_currency' => $fromCurrency,
            'to_currency' => $toCurrency,
            'available_rates' => array_keys($rates)
        ]);
        return (float) $amount;
    }
    
    // IMPORTANT: Simple conversion WITHOUT FEE
    // Formula: amount * (target_rate / source_rate)
    $converted = $amount * ($rates[$toCurrency] / $rates[$fromCurrency]);
    
    return round((float) $converted, $this->currencyDecimalPlaces());
}


public function convertAmountWithFee($amount, $fromCurrency, $toCurrency = null): float
{
    if ($toCurrency === null) {
        $toCurrency = $this->defaultCheckoutCurrency();
    }
    
    // First convert without fee
    $converted = $this->convertAmount($amount, $fromCurrency, $toCurrency);
    
    // Add conversion fee if currencies are different
    if ($fromCurrency !== $toCurrency && $this->currencyConversionFee() > 0) {
        $feeAmount = $converted * ($this->currencyConversionFee() / 100);
        $converted = $converted + $feeAmount;
        
        Log::debug('Added conversion fee', [
            'original' => $amount,
            'converted_without_fee' => $converted - $feeAmount,
            'fee_percent' => $this->currencyConversionFee(),
            'fee_amount' => $feeAmount,
            'final_with_fee' => $converted
        ]);
    }
    
    return round((float) $converted, $this->currencyDecimalPlaces());
}



  public function getExchangeRate($fromCurrency, $toCurrency): float
{
    if ($fromCurrency === $toCurrency) {
        return 1.0;
    }
    
    $rates = $this->currencyRates();
    
    if (!isset($rates[$fromCurrency]) || !isset($rates[$toCurrency])) {
        return 1.0;
    }
    
    return round($rates[$toCurrency] / $rates[$fromCurrency], 6);
}



public function formatAmountForPaystack($amount, $currency): float
{
    // Paystack expects amounts in the smallest unit (kobo for NGN, cents for USD)
    // But we'll handle the conversion in PaystackService
    
    return round((float) $amount, $this->currencyDecimalPlaces());
}
    public function updateExchangeRates(): bool
    {
        if (!$this->autoUpdateRates()) {
            return false;
        }
        
        $apiKey = $this->currencyApiKey();
        if (empty($apiKey)) {
            Log::warning('Currency API key is empty, cannot update exchange rates');
            return false;
        }
        
        try {
            $baseCurrency = $this->baseCurrency();
            $url = "https://v6.exchangerate-api.com/v6/{$apiKey}/latest/{$baseCurrency}";
            
            $response = Http::timeout(10)->get($url);
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['conversion_rates'])) {
                    $this->set('currency_rates', json_encode($data['conversion_rates']));
                    Log::info('Exchange rates updated successfully from API');
                    return true;
                }
            }
            
            Log::warning('Failed to update exchange rates: API response unsuccessful');
            return false;
            
        } catch (\Exception $e) {
            Log::error('Failed to update exchange rates: ' . $e->getMessage());
            return false;
        }
    }

    // Determine if a currency is supported by Paystack
    public function isCurrencySupportedByPaystack($currency): bool
    {
        return in_array(strtoupper($currency), $this->paystackSupportedCurrencies());
    }

    // Get the best Paystack currency for a given currency
    public function getBestPaystackCurrency($selectedCurrency): string
    {
        // If selected currency is directly supported by Paystack, use it
        if ($this->isCurrencySupportedByPaystack($selectedCurrency)) {
            return $selectedCurrency;
        }
        
        // Otherwise, check available currencies and find the best match
        $available = $this->availableCurrencies();
        $paystackSupported = $this->paystackSupportedCurrencies();
        
        // Look for a Paystack-supported currency that's also in available currencies
        foreach ($paystackSupported as $paystackCurrency) {
            if (in_array($paystackCurrency, $available)) {
                return $paystackCurrency;
            }
        }
        
        // Default to USD
        return 'USD';
    }

    // Tax Settings
    public function taxRate(): float
    {
        return (float) $this->get('tax_rate', 0);
    }

    // Delivery Agent Phone
    public function deliveryAgentPhone(): string
    {
        $value = $this->get('delivery_agent_phone', '+2348100000000');
        return is_string($value) ? $value : (string) $value;
    }
    
    // WhatsApp Number
    public function whatsappNumber(): string
    {
        $value = $this->get('whatsapp_number', '+2348000000000');
        return is_string($value) ? $value : (string) $value;
    }

    // Stock Settings
    public function lowStockThreshold(): int
    {
        return (int) $this->get('low_stock_threshold', 5);
    }

    // Display Settings
    public function productsPerPage(): int
    {
        return (int) $this->get('products_per_page', 12);
    }

    // ========== PAYMENT SETTINGS ==========
    
    // Paystack Settings
    public function paystackPublicKey(): string
    {
        $value = $this->get('paystack_public_key', env('PAYSTACK_PUBLIC_KEY', ''));
        return is_string($value) ? $value : (string) $value;
    }

    public function paystackSecretKey(): string
    {
        $value = $this->get('paystack_secret_key', env('PAYSTACK_SECRET_KEY', ''));
        return is_string($value) ? $value : (string) $value;
    }

    public function paymentTestMode(): bool
    {
        return (bool) $this->get('payment_test_mode', env('PAYSTACK_TEST_MODE', true));
    }

    public function paystackCallbackUrl(): string
    {
        $value = $this->get('paystack_callback_url', config('paystack.callback_url', route('payment.callback')));
        return is_string($value) ? $value : (string) $value;
    }

    // ========== SHIPPING SETTINGS ==========
    
    public function shippingEnabled(): bool
    {
        return (bool) $this->get('shipping_enabled', true);
    }

    public function defaultShippingRate(): float
    {
        return (float) $this->get('default_shipping_rate', 10.00);
    }

    public function freeShippingThreshold(): float
    {
        return (float) $this->get('free_shipping_threshold', 100.00);
    }

    public function shippingCountries(): array
    {
        $countries = $this->get('shipping_countries', '[]');
        
        if (is_string($countries)) {
            try {
                $decoded = json_decode($countries, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return $decoded;
                }
            } catch (\Exception $e) {
                // Fall through to default
            }
        }
        
        if (is_array($countries)) {
            return $countries;
        }
        
        return config('settings.shipping.available_countries', []);
    }

    public function updateCurrencyRateManually($currency, $newRate)
{
    try {
        $rates = $this->currencyRates();
        
        // Validate currency exists in available currencies
        if (!in_array($currency, $this->availableCurrencies())) {
            throw new \Exception("Currency {$currency} is not in available currencies list");
        }
        
        // Update the specific currency rate
        $rates[$currency] = floatval($newRate);
        
        // Save back to settings
        $this->set('currency_rates', json_encode($rates));
        
        Log::info("Manually updated {$currency} rate to {$newRate}");
        return true;
        
    } catch (\Exception $e) {
        Log::error("Failed to manually update currency rate: " . $e->getMessage());
        return false;
    }
}

public function getCurrencyRate($currency)
{
    $rates = $this->currencyRates();
    return $rates[$currency] ?? null;
}

    // ========== EMAIL SETTINGS ==========
    
    public function mailFromAddress(): string
    {
        $value = $this->get('mail_from_address', config('mail.from.address', 'noreply@aceorbis.com'));
        return is_string($value) ? $value : (string) $value;
    }

    public function mailFromName(): string
    {
        $value = $this->get('mail_from_name', $this->storeName());
        return is_string($value) ? $value : (string) $value;
    }

    public function orderConfirmationEnabled(): bool
    {
        return (bool) $this->get('order_confirmation_enabled', true);
    }

    public function adminNotificationEmail(): string
    {
        $value = $this->get('admin_notification_email', 'admin@aceorbis.com');
        return is_string($value) ? $value : (string) $value;
    }

    // ========== SEO SETTINGS ==========
    
    public function siteTitle(): string
    {
        $value = $this->get('site_title', $this->storeName() . ' - Stylish International E-commerce');
        return is_string($value) ? $value : (string) $value;
    }

    public function metaDescription(): string
    {
        $value = $this->get('meta_description', 'Shop the best products online at ' . $this->storeName());
        return is_string($value) ? $value : (string) $value;
    }

    public function metaKeywords(): string
    {
        $value = $this->get('meta_keywords', 'ecommerce, online shopping, fashion, electronics, home goods, international shipping');
        return is_string($value) ? $value : (string) $value;
    }

    public function googleAnalyticsId(): string
    {
        $value = $this->get('google_analytics_id', '');
        return is_string($value) ? $value : (string) $value;
    }

    // ========== SOCIAL MEDIA SETTINGS ==========
    
    public function facebookUrl(): string
    {
        $value = $this->get('facebook_url', 'https://facebook.com/aceorbis');
        return is_string($value) ? $value : (string) $value;
    }

    public function instagramUrl(): string
    {
        $value = $this->get('instagram_url', 'https://instagram.com/aceorbis');
        return is_string($value) ? $value : (string) $value;
    }

    public function twitterUrl(): string
    {
        $value = $this->get('twitter_url', 'https://twitter.com/aceorbis');
        return is_string($value) ? $value : (string) $value;
    }

    // ========== BUSINESS LOGIC METHODS ==========
    
    public function calculateShipping($subtotal): float
    {
        if (!$this->shippingEnabled()) {
            return 0;
        }
        
        if ($this->freeShippingThreshold() > 0 && $subtotal >= $this->freeShippingThreshold()) {
            return 0;
        }
        
        return $this->defaultShippingRate();
    }

    public function calculateTax($amount): float
    {
        return round(($amount * $this->taxRate()) / 100, 2);
    }

    public function isLowStock($quantity): bool
    {
        return $quantity <= $this->lowStockThreshold();
    }

    public function clearCache(): void
    {
        Setting::clearCache();
        
        // Clear individual setting caches
        Cache::forget('settings.all');
        Cache::forget('settings.public');
        
        // Clear group caches
        $groups = ['general', 'store', 'payment', 'shipping', 'email', 'seo', 'social'];
        foreach ($groups as $group) {
            Cache::forget("settings.{$group}");
        }
    }
    
    // Paystack Live Keys
    public function paystackLivePublicKey(): string
    {
        return $this->paystackPublicKey();
    }

    public function paystackLiveSecretKey(): string
    {
        return $this->paystackSecretKey();
    }

    // Paystack Test Keys
    public function paystackTestPublicKey(): string
    {
        $value = $this->get('paystack_test_public_key', '');
        return is_string($value) ? $value : (string) $value;
    }

    public function paystackTestSecretKey(): string
    {
        $value = $this->get('paystack_test_secret_key', '');
        return is_string($value) ? $value : (string) $value;
    }
    
    // Additional settings for mail configuration
    public function mailDriver(): string
    {
        $value = $this->get('mail_driver', config('mail.default', 'smtp'));
        return is_string($value) ? $value : (string) $value;
    }
    
    public function mailHost(): string
    {
        $value = $this->get('mail_host', config('mail.mailers.smtp.host', 'smtp.mailtrap.io'));
        return is_string($value) ? $value : (string) $value;
    }
    
    public function mailPort(): int
    {
        return (int) $this->get('mail_port', config('mail.mailers.smtp.port', 2525));
    }
    
    public function mailUsername(): string
    {
        $value = $this->get('mail_username', config('mail.mailers.smtp.username', ''));
        return is_string($value) ? $value : (string) $value;
    }
    
    public function mailPassword(): string
    {
        $value = $this->get('mail_password', config('mail.mailers.smtp.password', ''));
        return is_string($value) ? $value : (string) $value;
    }
    
    public function mailEncryption(): string
    {
        $value = $this->get('mail_encryption', config('mail.mailers.smtp.encryption', 'tls'));
        return is_string($value) ? $value : (string) $value;
    }
}