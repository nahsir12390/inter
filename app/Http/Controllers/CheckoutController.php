<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\SettingService;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    protected $settingService;
    protected $paystackService;
    protected $cart;

    public function __construct(SettingService $settingService, PaystackService $paystackService)
    {
        $this->settingService = $settingService;
        $this->paystackService = $paystackService;
        $this->cart = new \App\Models\Cart();
    }

    public function index()
    {
        $cartItems = $this->cart->items();
        
        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }
        
        $subtotal = $this->cart->total();
        $taxAmount = $this->settingService->calculateTax($subtotal);
        $taxRate = $this->settingService->taxRate();
        $shippingAmount = 0;
        $total = $subtotal + $taxAmount + $shippingAmount;
        
        $countries = config('settings.shipping.available_countries', [
            'US' => 'United States',
            'GB' => 'United Kingdom',
            'CA' => 'Canada',
            'AU' => 'Australia',
            'NG' => 'Nigeria',
            'ZA' => 'South Africa',
            'KE' => 'Kenya',
            'GH' => 'Ghana',
            'IN' => 'India',
            'CN' => 'China',
            'JP' => 'Japan',
            'BR' => 'Brazil',
            'MX' => 'Mexico',
            'AE' => 'United Arab Emirates',
        ]);
        
        $availableCurrencies = $this->settingService->availableCurrencies();
        $defaultCurrency = $this->settingService->defaultCheckoutCurrency();
        $allowCurrencySelection = $this->settingService->allowCurrencySelection();
        $currencyRates = $this->settingService->currencyRates();
        $baseCurrency = $this->settingService->baseCurrency();
        $conversionFeePercent = $this->settingService->currencyConversionFee();
        
        $currencySymbols = [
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
        
        return view('frontend.checkout.index', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'taxAmount' => $taxAmount,
            'taxRate' => $taxRate,
            'shippingAmount' => $shippingAmount,
            'total' => $total,
            'countries' => $countries,
            'availableCurrencies' => $availableCurrencies,
            'defaultCurrency' => $defaultCurrency,
            'allowCurrencySelection' => $allowCurrencySelection,
            'currencyRates' => $currencyRates,
            'baseCurrency' => $baseCurrency,
            'currencySymbols' => $currencySymbols,
            'conversionFeePercent' => $conversionFeePercent,
        ]);
    }

    public function process(Request $request)
    {
        Log::info('Checkout process started', [
            'ip' => $request->ip(),
            'has_cart_items' => !empty($this->cart->items())
        ]);
        
        try {
            $validated = $request->validate([
                'customer_name' => 'required|string|max:255',
                'customer_phone' => 'required|string|max:20',
                'customer_phone_country_code' => 'required|string|max:5',
                'customer_email' => 'required|email|max:255',
                'customer_address' => 'required|string|max:500',
                'customer_city' => 'required|string|max:100',
                'customer_state' => 'required|string|max:100',
                'customer_country' => 'required|string|max:2',
                'customer_postal_code' => 'nullable|string|max:20',
                'currency' => 'nullable|in:' . implode(',', $this->settingService->availableCurrencies()),
                'notes' => 'nullable|string|max:1000',
                'payment_method' => 'required|in:' . implode(',', $this->settingService->supportedPaymentMethods()),
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Please check your information: ' . implode(', ', array_map(function ($errors) {
                    return implode(', ', $errors);
                }, $e->errors())),
            ], 422);
        }

        $cartItems = $this->cart->items();
        
        if (empty($cartItems)) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.'
            ]);
        }

        DB::beginTransaction();
        
        try {
            // Calculate totals in base currency (USD)
            $subtotalBase = $this->cart->total();
            $taxAmountBase = $this->settingService->calculateTax($subtotalBase);
            $shippingAmount = 0;
            $totalBase = $subtotalBase + $taxAmountBase + $shippingAmount;
            
            // Determine selected currency
            $selectedCurrency = $validated['currency'] ?? $this->settingService->defaultCheckoutCurrency();
            $baseCurrency = $this->settingService->baseCurrency();
            
            Log::info('Currency conversion starting', [
                'base_amount' => $totalBase,
                'base_currency' => $baseCurrency,
                'selected_currency' => $selectedCurrency,
                'conversion_fee_percent' => $this->settingService->currencyConversionFee(),
                'rate' => $this->settingService->getExchangeRate($baseCurrency, $selectedCurrency)
            ]);
            
            // Convert amount WITHOUT fee first
            $totalWithoutFee = $this->settingService->convertAmount($totalBase, $baseCurrency, $selectedCurrency);
            
            // Calculate conversion fee if needed
            $conversionFeePercent = $this->settingService->currencyConversionFee();
            $conversionFee = 0;
            
            if ($selectedCurrency !== $baseCurrency && $conversionFeePercent > 0) {
                $conversionFee = $totalWithoutFee * ($conversionFeePercent / 100);
            }
            
            $totalWithFee = $totalWithoutFee + $conversionFee;
            
            Log::info('Amounts calculated', [
                'total_base' => $totalBase,
                'total_without_fee' => $totalWithoutFee,
                'conversion_fee_percent' => $conversionFeePercent,
                'conversion_fee_amount' => $conversionFee,
                'final_total' => $totalWithFee,
                'selected_currency' => $selectedCurrency
            ]);
            
            // Determine Paystack currency (use USD for all if not NGN)
            $paystackCurrency = $this->determinePaystackCurrency($selectedCurrency);
            
            // Convert to Paystack currency if different
            $paystackAmount = $totalWithFee;
            if ($paystackCurrency !== $selectedCurrency) {
                $paystackAmount = $this->settingService->convertAmount($totalWithFee, $selectedCurrency, $paystackCurrency);
                Log::info('Converted to Paystack currency', [
                    'original_amount' => $totalWithFee,
                    'original_currency' => $selectedCurrency,
                    'paystack_amount' => $paystackAmount,
                    'paystack_currency' => $paystackCurrency
                ]);
            }
            
            // Generate order code
            $orderCode = 'ORD' . strtoupper(uniqid()) . date('YmdHis');
            
            // Clean phone number
            $customerPhone = preg_replace('/[^0-9]/', '', $validated['customer_phone']);
            $customerPhoneCountryCode = preg_replace('/[^0-9+]/', '', $validated['customer_phone_country_code']);
            
            // Create order
            $orderData = [
                'order_code' => $orderCode,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $customerPhone,
                'customer_phone_country_code' => $customerPhoneCountryCode,
                'customer_email' => $validated['customer_email'],
                'customer_address' => $validated['customer_address'],
                'customer_city' => $validated['customer_city'],
                'customer_state' => $validated['customer_state'],
                'customer_country' => $validated['customer_country'],
                'customer_postal_code' => $validated['customer_postal_code'],
                'subtotal' => $subtotalBase,
                'tax_amount' => $taxAmountBase,
                'shipping_amount' => $shippingAmount,
                'total_amount' => $paystackAmount,
                'currency' => $paystackCurrency,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => $validated['notes'] . 
                    (($conversionFee > 0) ? 
                    "\n\nCurrency Conversion: {$selectedCurrency}" . 
                    "\nConversion Fee: {$conversionFeePercent}% = " . 
                    $this->settingService->formatPriceForCurrency($conversionFee, $selectedCurrency) : ''),
            ];
            
            $order = Order::create($orderData);
            
            Log::info('Order created', [
                'order_code' => $order->order_code,
                'display_amount' => $totalWithFee,
                'display_currency' => $selectedCurrency,
                'paystack_amount' => $order->total_amount,
                'paystack_currency' => $order->currency,
                'conversion_fee' => $conversionFee,
                'payment_method' => $order->payment_method
            ]);
            
            // Add order items
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'] ?? null,
                    'product_name' => $item['product_name'] ?? 'Product',
                    'product_sku' => $item['sku'] ?? 'SKU-' . ($item['product_id'] ?? 'UNKNOWN'),
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                    'attributes' => !empty($item['attributes']) ? json_encode($item['attributes']) : null,
                ]);
            }
            
            // Generate WhatsApp link
            try {
                $whatsappLink = $this->generateSimpleWhatsAppLink($order, $selectedCurrency, $totalWithFee, $conversionFee);
                $order->update(['whatsapp_link' => $whatsappLink]);
            } catch (\Exception $e) {
                Log::warning('Failed to generate WhatsApp link', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage()
                ]);
                $whatsappLink = '#';
            }
            
            // Process payment based on method
            if ($validated['payment_method'] === 'paystack') {
                Log::info('Processing Paystack payment', [
                    'order_code' => $order->order_code,
                    'display_amount' => $totalWithFee,
                    'display_currency' => $selectedCurrency,
                    'paystack_amount' => $paystackAmount,
                    'paystack_currency' => $paystackCurrency,
                    'conversion_fee' => $conversionFee
                ]);
                
                $paymentResult = $this->processPaystackPayment($order, $selectedCurrency, $totalWithFee, $conversionFee);
                
                if ($paymentResult['success']) {
                    DB::commit();
                    
                    // Clear cart
                    $this->cart->clear();
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Payment initialized successfully.',
                        'redirect_url' => $paymentResult['data']['authorization_url'] ?? null,
                        'order_code' => $order->order_code,
                        'whatsapp_link' => $whatsappLink,
                        'payment_method' => 'paystack',
                    ]);
                } else {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Payment initialization failed: ' . $paymentResult['message'],
                    ]);
                }
            } else {
                // Cash on delivery
                $order->update([
                    'payment_status' => 'pending',
                    'status' => 'confirmed',
                ]);
                
                DB::commit();
                
                // Clear cart
                $this->cart->clear();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Order placed successfully. Please contact us via WhatsApp for delivery.',
                    'whatsapp_link' => $whatsappLink,
                    'order_code' => $order->order_code,
                    'payment_method' => $validated['payment_method'],
                ]);
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout process error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your order. Please try again.',
            ], 500);
        }
    }

    private function determinePaystackCurrency($selectedCurrency): string
    {
        // For Nigeria, use NGN. For others, use USD
        if ($selectedCurrency === 'NGN') {
            return 'NGN';
        }
        
        // Check if Paystack supports this currency
        if ($this->settingService->isCurrencySupportedByPaystack($selectedCurrency)) {
            return $selectedCurrency;
        }
        
        // Default to USD
        return 'USD';
    }

    private function processPaystackPayment($order, $selectedCurrency, $displayAmount, $conversionFee)
{
    try {
        $reference = $this->paystackService->generateReference();
        
        // ALWAYS convert to kobo/cent for ALL currencies including NGN
        $amountInSmallestUnit = $this->paystackService->convertToSmallestUnit(
            $order->total_amount, 
            $order->currency
        );
        
        // DEBUG: Log what we're sending
        Log::channel('paystack')->critical('PAYSTACK PAYMENT DEBUG:', [
            'order_total' => $order->total_amount,
            'currency' => $order->currency,
            'smallest_unit' => $amountInSmallestUnit,
            'calculation' => "{$order->total_amount} × 100 = " . ($order->total_amount * 100),
            'expected_on_paystack' => '₦' . number_format($order->total_amount, 2),
            'what_went_wrong_before' => 'Sent 239984, Paystack showed 2,399.84 (divided by 100)',
        ]);
        
        $paymentData = [
            'email' => $order->customer_email,
            'amount' => $amountInSmallestUnit,
            'currency' => $order->currency,
            'reference' => $reference,
            'callback_url' => route('payment.callback'),
            'metadata' => [
                'order_code' => $order->order_code,
                'customer_name' => $order->customer_name,
                'order_id' => $order->id,
                'display_amount_in_naira' => $order->total_amount, // Add this
                'display_currency' => $selectedCurrency,
                'original_amount' => $displayAmount,
                'note' => 'Amount sent in kobo, please display as Naira',
                // Try adding this flag
                'skip_division' => true,
                'amount_is_in_kobo' => true,
            ]
        ];
        
        Log::info('Sending to Paystack API:', [
            'amount' => $amountInSmallestUnit,
            'currency' => $order->currency,
            'reference' => $reference,
            'metadata_note' => 'Telling Paystack amount is in kobo',
        ]);
        
        $result = $this->paystackService->initializeTransaction($paymentData);
        
        if ($result['success']) {
            $order->update([
                'payment_reference' => $reference,
            ]);
            
            // DEBUG: Check Paystack response
            Log::channel('paystack')->critical('PAYSTACK RESPONSE:', [
                'authorization_url' => $result['data']['authorization_url'] ?? null,
                'access_code' => $result['data']['access_code'] ?? null,
                'reference' => $result['data']['reference'] ?? null,
                'amount_in_response' => $result['data']['amount'] ?? null,
            ]);
            
            return $result;
        }
        
        return $result;
        
    } catch (\Exception $e) {
        Log::error('Paystack payment processing error', [
            'order_id' => $order->id,
            'error' => $e->getMessage()
        ]);
        return [
            'success' => false,
            'message' => 'Payment processing error: ' . $e->getMessage()
        ];
    }
}
    
    private function generateSimpleWhatsAppLink($order, $selectedCurrency, $displayAmount, $conversionFee)
    {
        try {
            $whatsappNumber = $this->settingService->whatsappNumber() ?: '+2348000000000';
            $whatsappNumber = preg_replace('/[^0-9+]/', '', $whatsappNumber);
            
            if (str_starts_with($whatsappNumber, '0')) {
                $whatsappNumber = '234' . substr($whatsappNumber, 1);
            }
            
            $whatsappNumber = ltrim($whatsappNumber, '+');
            
            // Format the amount
            $formattedAmount = $this->settingService->formatPriceForCurrency($displayAmount, $selectedCurrency);
            
            $message = "🛒 New Order: {$order->order_code}\n";
            $message .= "Customer: {$order->customer_name}\n";
            $message .= "Phone: +{$order->customer_phone_country_code}{$order->customer_phone}\n";
            $message .= "Amount: {$formattedAmount} ({$selectedCurrency})";
            
            if ($conversionFee > 0) {
                $formattedFee = $this->settingService->formatPriceForCurrency($conversionFee, $selectedCurrency);
                $message .= "\nConversion Fee ({$this->settingService->currencyConversionFee()}%): {$formattedFee}";
            }
            
            $message .= "\nPayment Method: {$order->payment_method}";
            
            $encodedMessage = urlencode($message);
            return "https://wa.me/{$whatsappNumber}?text={$encodedMessage}";
            
        } catch (\Exception $e) {
            Log::error('WhatsApp link generation failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            
            // Fallback link
            $whatsappNumber = '2348000000000';
            $message = "Order #{$order->order_code}";
            $encodedMessage = urlencode($message);
            
            return "https://wa.me/{$whatsappNumber}?text={$encodedMessage}";
        }
    }

    public function success($orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        
        return view('frontend.checkout.success', [
            'order' => $order,
            'siteTitle' => 'Order Confirmation - ' . $this->settingService->storeName(),
        ]);
    }

    public function failed($orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        
        return view('frontend.checkout.failed', [
            'order' => $order,
            'siteTitle' => 'Payment Failed - ' . $this->settingService->storeName(),
        ]);
    }

    public function validatePhone(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'country' => 'required|string|size:2',
        ]);
        
        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        $country = strtoupper($request->country);
        
        $countryRules = [
            'US' => 10, 'GB' => 10, 'CA' => 10, 'AU' => 9,
            'NG' => 10, 'ZA' => 9, 'KE' => 9, 'GH' => 9,
            'IN' => 10, 'CN' => 11, 'JP' => 10,
        ];
        
        $minLength = $countryRules[$country] ?? 8;
        
        if (strlen($phone) < $minLength) {
            return response()->json([
                'valid' => false,
                'message' => 'Phone number is too short for ' . $country
            ]);
        }
        
        return response()->json([
            'valid' => true,
            'phone' => $phone
        ]);
    }
}