<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class PaystackService
{
    protected $secretKey;
    protected $publicKey;
    protected $baseUrl;
    protected $testMode;
    protected $settingService;

      public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
        
        // Get ALL settings from SettingService
        $this->testMode = $this->settingService->paymentTestMode();
        
        // Get appropriate keys based on test mode
        if ($this->testMode) {
            $this->secretKey = $this->settingService->paystackTestSecretKey() ?? '';
            $this->publicKey = $this->settingService->paystackTestPublicKey() ?? '';
        } else {
            $this->secretKey = $this->settingService->paystackLiveSecretKey() ?? '';
            $this->publicKey = $this->settingService->paystackLivePublicKey() ?? '';
        }
        
        // Use config for static URL, but consider moving to settings too
        $this->baseUrl = config('paystack.base_url', 'https://api.paystack.co');
        
        // Log configuration for debugging
        Log::channel('paystack')->debug('Paystack Service Initialized', [
            'test_mode' => $this->testMode,
            'has_secret_key' => !empty($this->secretKey),
            'has_public_key' => !empty($this->publicKey),
            'base_url' => $this->baseUrl
        ]);
    }

    /**
     * Initialize a transaction with callback URL
     */
       public function initializeTransaction(array $data)
    {
        try {
             if (isset($data['currency'])) {
            $data['currency'] = strtoupper($data['currency']);
        }
            // Ensure callback URL is always set
            if (!isset($data['callback_url'])) {
                $data['callback_url'] = route('payment.callback');
                Log::channel('paystack')->info('Callback URL not provided, using default', [
                    'callback_url' => $data['callback_url']
                ]);
            }

            // Add metadata if not present
            if (!isset($data['metadata'])) {
                $data['metadata'] = [
                    'system' => config('app.name', 'E-Commerce'),
                    'timestamp' => now()->toISOString(),
                    'test_mode' => $this->testMode
                ];
            }

            // Convert amount to smallest unit if not already converted
            if (!isset($data['amount_in_kobo'])) {
                $currency = $data['currency'] ?? $this->settingService->currency();
                $data['amount'] = $this->convertToSmallestUnit($data['amount'], $currency);
            }

            Log::channel('paystack')->info('Initializing Paystack transaction', [
                'email' => $data['email'] ?? 'unknown',
                'original_amount' => $data['original_amount'] ?? 'not_provided',
                'currency' => $data['currency'] ?? 'unknown',
                'converted_amount' => $data['amount'] ?? 0,
                'reference' => $data['reference'] ?? 'unknown',
                'callback_url' => $data['callback_url'],
                'test_mode' => $this->testMode
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->baseUrl . '/transaction/initialize', $data);

            $result = $response->json();
            
            Log::channel('paystack')->info('Paystack initialization response', [
                'success' => $response->successful(),
                'reference' => $data['reference'] ?? 'unknown',
                'status' => $result['status'] ?? false,
                'message' => $result['message'] ?? 'No message',
                'has_authorization_url' => isset($result['data']['authorization_url']),
                'has_access_code' => isset($result['data']['access_code']),
            ]);

            if ($response->successful() && isset($result['status']) && $result['status']) {
                return [
                    'success' => true,
                    'data' => $result['data'],
                    'message' => $result['message'] ?? 'Transaction initialized successfully'
                ];
            }

            $errorMessage = $result['message'] ?? 'Failed to initialize transaction';
            Log::channel('paystack')->error('Paystack initialization failed', [
                'error' => $errorMessage,
                'response_data' => $result,
                'request_data' => array_merge($data, ['amount' => '***', 'callback_url' => $data['callback_url']]), // Hide amount in logs
                'test_mode' => $this->testMode
            ]);

            return [
                'success' => false,
                'message' => $errorMessage,
                'data' => $result
            ];

        } catch (\Exception $e) {
            Log::channel('paystack')->error('Paystack initialization error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'test_mode' => $this->testMode
            ]);
            
            return [
                'success' => false,
                'message' => 'Network error: ' . $e->getMessage()
            ];
        }
    }
    /**
     * Verify a transaction
     */
    public function verifyTransaction($reference)
    {
        try {
            Log::channel('paystack')->info('Verifying Paystack transaction', [
                'reference' => $reference,
                'test_mode' => $this->testMode
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->get($this->baseUrl . '/transaction/verify/' . $reference);

            $result = $response->json();
            
            Log::channel('paystack')->info('Paystack verification response', [
                'reference' => $reference,
                'success' => $response->successful(),
                'status' => $result['data']['status'] ?? 'unknown',
                'test_mode' => $this->testMode,
                'response_status' => $result['status'] ?? false
            ]);

            if ($response->successful() && isset($result['status']) && $result['status']) {
                // Cache successful verification for 5 minutes to prevent duplicate processing
                if ($result['data']['status'] === 'success') {
                    $cacheKey = 'paystack_verified_' . $reference;
                    Cache::put($cacheKey, true, 300); // 5 minutes
                    Log::channel('paystack')->info('Payment verified successfully', ['reference' => $reference]);
                }
                
                return [
                    'success' => true,
                    'data' => $result['data'],
                    'message' => $result['message'] ?? 'Transaction verified successfully'
                ];
            }

            $errorMessage = $result['message'] ?? 'Transaction verification failed';
            Log::channel('paystack')->error('Paystack verification failed', [
                'reference' => $reference,
                'error' => $errorMessage,
                'response_data' => $result,
                'test_mode' => $this->testMode
            ]);

            return [
                'success' => false,
                'message' => $errorMessage,
                'data' => $result
            ];

        } catch (\Exception $e) {
            Log::channel('paystack')->error('Paystack verification error', [
                'reference' => $reference,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'test_mode' => $this->testMode
            ]);
            
            return [
                'success' => false,
                'message' => 'Verification error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Generate a unique transaction reference
     */
    public function generateReference()
    {
        $prefix = $this->testMode ? 'TEST_' : 'PSK_';
        return $prefix . time() . '_' . strtoupper(uniqid()) . '_' . rand(1000, 9999);
    }

    /**
     * Generate a simple reference (for testing)
     */
  public function generateSimpleReference()
    {
        return 'PSK_' . date('YmdHis') . '_' . rand(1000, 9999);
    }

    /**
     * Convert amount to smallest currency unit (kobo/cent)
     */
   /**
 * Convert amount to smallest currency unit (kobo/cent)
 */
public function convertToSmallestUnit($amount, $currency = null): int
{
    if ($currency === null) {
        $currency = $this->settingService->currency();
    }
    
    $amount = floatval($amount);
    $currency = strtoupper($currency);
    
    // ALWAYS multiply by 100 for NGN (and other cent currencies)
    $centCurrencies = ['USD', 'NGN', 'GHS', 'KES', 'ZAR', 'GBP', 'EUR', 'XOF', 'CAD', 'AUD'];
    
    if (in_array($currency, $centCurrencies)) {
        $converted = intval(round($amount * 100));
        
        \Log::channel('paystack')->critical('CONVERSION DEBUG:', [
            'amount' => $amount,
            'currency' => $currency,
            'converted' => $converted,
            'calculation' => "{$amount} × 100 = {$converted}",
            'expected_display' => 'For NGN: ₦' . number_format($amount, 2),
            'what_paystack_gets' => $converted . ' kobo',
        ]);
        
        return $converted;
    }
    
    return intval(round($amount));
}
    /**
     * Convert from smallest unit back to normal
     */
      public function convertFromSmallestUnit($amount, $currency = null)
    {
        if ($currency === null) {
            $currency = $this->settingService->currency();
        }
        
        // Currencies that use cents/kobo
        $centCurrencies = ['USD', 'NGN', 'GHS', 'KES', 'ZAR', 'GBP', 'EUR', 'XOF', 'CAD', 'AUD'];
        
        if (in_array(strtoupper($currency), $centCurrencies)) {
            $converted = $amount / 100;
            Log::channel('paystack')->debug('Amount conversion', [
                'original' => $amount,
                'currency' => $currency,
                'converted' => $converted,
                'type' => 'from_smallest_unit'
            ]);
            return $converted;
        }
        
        Log::channel('paystack')->debug('Amount conversion (no conversion needed)', [
            'original' => $amount,
            'currency' => $currency,
            'converted' => $amount,
            'type' => 'from_smallest_unit'
        ]);
        return $amount;
    }

    /**
     * Get currency code based on country
     */
    public function getCurrencyCode($country)
    {
        $country = strtoupper(trim($country));
        
        $currencyMap = [
            'US' => 'USD', 'UNITED STATES' => 'USD', 'USA' => 'USD',
            'NG' => 'NGN', 'NIGERIA' => 'NGN',
            'GH' => 'GHS', 'GHANA' => 'GHS',
            'KE' => 'KES', 'KENYA' => 'KES',
            'ZA' => 'ZAR', 'SOUTH AFRICA' => 'ZAR',
            'CI' => 'XOF', 'COTE D\'IVOIRE' => 'XOF', 'IVORY COAST' => 'XOF',
            'GB' => 'GBP', 'UK' => 'GBP', 'UNITED KINGDOM' => 'GBP',
            'FR' => 'EUR', 'DE' => 'EUR', 'ES' => 'EUR', 'IT' => 'EUR', 'EU' => 'EUR',
            'CA' => 'CAD', 'CANADA' => 'CAD',
            'AU' => 'AUD', 'AUSTRALIA' => 'AUD',
            'IN' => 'INR', 'INDIA' => 'INR',
            'JP' => 'JPY', 'JAPAN' => 'JPY',
            'CN' => 'CNY', 'CHINA' => 'CNY',
            'SA' => 'SAR', 'SAUDI ARABIA' => 'SAR',
            'AE' => 'AED', 'UNITED ARAB EMIRATES' => 'AED',
            'QA' => 'QAR', 'QATAR' => 'QAR',
            'KW' => 'KWD', 'KUWAIT' => 'KWD',
            'BH' => 'BHD', 'BAHRAIN' => 'BHD',
            'OM' => 'OMR', 'OMAN' => 'OMR',
        ];
        
        $currency = $currencyMap[$country] ?? $this->settingService->currency();
        
        Log::channel('paystack')->debug('Currency code determination', [
            'country' => $country,
            'currency' => $currency
        ]);
        
        return $currency;
    }

    /**
     * Get list of supported countries
     */

  public function getDisplayCurrencyCode($country)
    {
        $country = strtoupper(trim($country));
        
        $currencyMap = [
            'US' => 'USD', 'UNITED STATES' => 'USD', 'USA' => 'USD',
            'NG' => 'NGN', 'NIGERIA' => 'NGN',
            'GH' => 'GHS', 'GHANA' => 'GHS',
            'KE' => 'KES', 'KENYA' => 'KES',
            'ZA' => 'ZAR', 'SOUTH AFRICA' => 'ZAR',
            'CI' => 'XOF', 'COTE D\'IVOIRE' => 'XOF', 'IVORY COAST' => 'XOF',
            'GB' => 'GBP', 'UK' => 'GBP', 'UNITED KINGDOM' => 'GBP',
            'FR' => 'EUR', 'DE' => 'EUR', 'ES' => 'EUR', 'IT' => 'EUR', 'EU' => 'EUR',
            'CA' => 'CAD', 'CANADA' => 'CAD',
            'AU' => 'AUD', 'AUSTRALIA' => 'AUD',
            'IN' => 'INR', 'INDIA' => 'INR',
            'JP' => 'JPY', 'JAPAN' => 'JPY',
            'CN' => 'CNY', 'CHINA' => 'CNY',
            'SA' => 'SAR', 'SAUDI ARABIA' => 'SAR',
            'AE' => 'AED', 'UNITED ARAB EMIRATES' => 'AED',
            'QA' => 'QAR', 'QATAR' => 'QAR',
            'KW' => 'KWD', 'KUWAIT' => 'KWD',
            'BH' => 'BHD', 'BAHRAIN' => 'BHD',
            'OM' => 'OMR', 'OMAN' => 'OMR',
        ];
        
        $currency = $currencyMap[$country] ?? $this->settingService->currency();
        
        return $currency;
    }

   public function getSupportedCountries()
    {
        return [
            'US' => 'United States (USD)',
            'GB' => 'United Kingdom (GBP)',
            'CA' => 'Canada (CAD)',
            'AU' => 'Australia (AUD)',
            'FR' => 'France (EUR)',
            'DE' => 'Germany (EUR)',
            'ES' => 'Spain (EUR)',
            'IT' => 'Italy (EUR)',
            'NG' => 'Nigeria (USD)*',
            'GH' => 'Ghana (USD)*',
            'KE' => 'Kenya (USD)*',
            'ZA' => 'South Africa (USD)*',
            'CI' => 'Ivory Coast (USD)*',
            'IN' => 'India (USD)*',
        ];
    }
    /**
     * Check if service is properly configured
     */
    public function isConfigured()
    {
        $hasLiveKeys = !empty($this->settingService->paystackLiveSecretKey()) && 
                      !empty($this->settingService->paystackLivePublicKey());
        
        $hasTestKeys = !empty($this->settingService->paystackTestSecretKey()) && 
                      !empty($this->settingService->paystackTestPublicKey());
        
        $configured = $hasLiveKeys || $hasTestKeys;
        
        Log::channel('paystack')->debug('Paystack configuration check', [
            'has_live_keys' => $hasLiveKeys,
            'has_test_keys' => $hasTestKeys,
            'is_configured' => $configured,
            'test_mode' => $this->testMode
        ]);
        
        return $configured;
    }

    /**
     * Get API keys for frontend
     */
   public function getFrontendConfig()
    {
        $publicKey = $this->testMode ? 
            $this->settingService->paystackTestPublicKey() : 
            $this->settingService->paystackLivePublicKey();
        
        return [
            'public_key' => $publicKey,
            'test_mode' => $this->testMode,
            'supported_currencies' => ['USD', 'NGN', 'GBP', 'EUR', 'GHS', 'KES', 'ZAR', 'CAD', 'AUD', 'XOF'],
            'currency' => $this->settingService->currency(),
            'currency_symbol' => $this->settingService->currencySymbol(),
            'store_name' => $this->settingService->storeName(),
            'callback_url' => route('payment.callback'),
        ];
    }

    /**
     * Test Paystack connection
     */
    public function testConnection()
    {
        try {
            Log::channel('paystack')->info('Testing Paystack connection');
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->timeout(10)->get($this->baseUrl . '/transaction');
            
            $result = $response->json();
            
            $success = $response->successful() && isset($result['status']);
            
            Log::channel('paystack')->info('Paystack connection test result', [
                'success' => $success,
                'status_code' => $response->status(),
                'has_status' => isset($result['status']),
                'test_mode' => $this->testMode
            ]);
            
            return $success;
            
        } catch (\Exception $e) {
            Log::channel('paystack')->error('Paystack connection test failed', [
                'error' => $e->getMessage(),
                'test_mode' => $this->testMode
            ]);
            return false;
        }
    }

    /**
     * Get callback URL
     */
    public function getCallbackUrl()
    {
        return route('payment.callback');
    }

    /**
     * Get test mode status
     */
    public function paymentTestMode()
    {
        return $this->testMode;
    }

    /**
     * Create a transfer recipient
     */
    public function createTransferRecipient(array $data)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/transferrecipient', $data);

            $result = $response->json();

            if ($response->successful() && isset($result['status']) && $result['status']) {
                return [
                    'success' => true,
                    'data' => $result['data'],
                    'message' => 'Recipient created successfully'
                ];
            }

            return [
                'success' => false,
                'message' => $result['message'] ?? 'Failed to create recipient',
                'data' => $result
            ];

        } catch (\Exception $e) {
            Log::channel('paystack')->error('Create recipient error', [
                'error' => $e->getMessage(),
                'test_mode' => $this->testMode
            ]);
            return [
                'success' => false,
                'message' => 'Network error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Initiate transfer
     */
    public function initiateTransfer(array $data)
    {
        try {
            // Convert amount to smallest unit if needed
            if (isset($data['amount'])) {
                $currency = $data['currency'] ?? $this->settingService->currency();
                $data['amount'] = $this->convertToSmallestUnit($data['amount'], $currency);
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/transfer', $data);

            $result = $response->json();

            if ($response->successful() && isset($result['status']) && $result['status']) {
                return [
                    'success' => true,
                    'data' => $result['data'],
                    'message' => 'Transfer initiated successfully'
                ];
            }

            return [
                'success' => false,
                'message' => $result['message'] ?? 'Failed to initiate transfer',
                'data' => $result
            ];

        } catch (\Exception $e) {
            Log::channel('paystack')->error('Transfer initiation error', [
                'error' => $e->getMessage(),
                'test_mode' => $this->testMode
            ]);
            return [
                'success' => false,
                'message' => 'Network error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get transaction timeline
     */
    public function getTransactionTimeline($reference)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->get($this->baseUrl . '/transaction/timeline/' . $reference);

            $result = $response->json();

            if ($response->successful() && isset($result['status']) && $result['status']) {
                return [
                    'success' => true,
                    'data' => $result['data'],
                    'message' => 'Timeline retrieved successfully'
                ];
            }

            return [
                'success' => false,
                'message' => $result['message'] ?? 'Failed to get transaction timeline',
                'data' => $result
            ];

        } catch (\Exception $e) {
            Log::channel('paystack')->error('Get timeline error', [
                'reference' => $reference,
                'error' => $e->getMessage()
            ]);
            return [
                'success' => false,
                'message' => 'Network error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * List transactions
     */
    public function listTransactions(array $params = [])
    {
        try {
            $query = http_build_query($params);
            $url = $this->baseUrl . '/transaction?' . $query;

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->get($url);

            $result = $response->json();

            if ($response->successful() && isset($result['status']) && $result['status']) {
                return [
                    'success' => true,
                    'data' => $result['data'],
                    'meta' => $result['meta'] ?? null,
                    'message' => 'Transactions retrieved successfully'
                ];
            }

            return [
                'success' => false,
                'message' => $result['message'] ?? 'Failed to list transactions',
                'data' => $result
            ];

        } catch (\Exception $e) {
            Log::channel('paystack')->error('List transactions error', [
                'error' => $e->getMessage()
            ]);
            return [
                'success' => false,
                'message' => 'Network error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Check if transaction is already processed
     */
    public function isTransactionProcessed($reference)
    {
        $cacheKey = 'paystack_processed_' . $reference;
        return Cache::has($cacheKey);
    }

    /**
     * Mark transaction as processed
     */
    public function markTransactionAsProcessed($reference)
    {
        $cacheKey = 'paystack_processed_' . $reference;
        Cache::put($cacheKey, true, 3600); // Cache for 1 hour
    }

    /**
     * Get Paystack charges for an amount
     */
    public function calculateCharges($amount, $currency = null)
    {
        if ($currency === null) {
            $currency = $this->settingService->currency();
        }
        
        $amount = floatval($amount);
        
        // Different charges based on currency
        switch (strtoupper($currency)) {
            case 'USD':
            case 'GBP':
            case 'EUR':
            case 'CAD':
            case 'AUD':
                // International charges: 3.9% + $0.15
                $percentage = 0.039; // 3.9%
                $fixed = 0.15; // $0.15 or equivalent
                $charge = ($amount * $percentage) + $fixed;
                break;
                
            case 'NGN':
                // Nigerian charges: 1.5% + ₦100 for local cards
                $percentage = 0.015; // 1.5%
                $fixed = 100; // ₦100
                $charge = ($amount * $percentage) + $fixed;
                break;
                
            case 'GHS':
                // Ghana charges: 1.5% + GH₵1
                $percentage = 0.015; // 1.5%
                $fixed = 1; // GH₵1
                $charge = ($amount * $percentage) + $fixed;
                break;
                
            case 'KES':
                // Kenya charges: 2.9% + KSh 10
                $percentage = 0.029; // 2.9%
                $fixed = 10; // KSh 10
                $charge = ($amount * $percentage) + $fixed;
                break;
                
            case 'ZAR':
                // South Africa charges: 3.0% + R5
                $percentage = 0.03; // 3.0%
                $fixed = 5; // R5
                $charge = ($amount * $percentage) + $fixed;
                break;
                
            default:
                // Default charges for USD: 3.9% + $0.30
                $percentage = 0.039; // 3.9%
                $fixed = 0.30; // $0.30
                $charge = ($amount * $percentage) + $fixed;
        }
        
        return round($charge, 2);
    }
}