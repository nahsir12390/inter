@extends('layouts.app')

@section('title', 'Checkout - ' . $settingService->storeName())

@push('styles')
<style>
.form-input {
    @apply w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-primary focus:border-pink-primary transition-colors;
}

.form-label {
    @apply block text-sm font-medium text-gray-700 mb-2;
}

.form-group {
    @apply mb-6;
}
</style>
@endpush

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Checkout</h1>
    <p class="text-gray-600 mb-8">Complete your order with shipping details</p>

    @if(count($cartItems) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            <form id="checkout-form" action="{{ route('checkout.process') }}" method="POST">
                @csrf
                
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Shipping Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Full Name -->
                        <div class="form-group md:col-span-2">
                            <label class="form-label" for="customer_name">Full Name *</label>
                            <input type="text" 
                                   id="customer_name" 
                                   name="customer_name" 
                                   required
                                   class="form-input"
                                   placeholder="John Doe">
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="form-label" for="customer_email">Email Address *</label>
                            <input type="email" 
                                   id="customer_email" 
                                   name="customer_email" 
                                   required
                                   class="form-input"
                                   placeholder="john@example.com">
                        </div>

                        <!-- Phone -->
                        <div class="form-group">
                            <label class="form-label" for="customer_phone">Phone Number *</label>
                            <div class="flex">
                                <select name="customer_phone_country_code" 
                                        class="border border-gray-300 rounded-l-lg px-3 bg-gray-50 focus:outline-none">
                                    <option value="234">+234 (NG)</option>
                                    <option value="1">+1 (US)</option>
                                    <option value="44">+44 (UK)</option>
                                    <option value="33">+33 (FR)</option>
                                    <option value="49">+49 (DE)</option>
                                </select>
                                <input type="text" 
                                       id="customer_phone" 
                                       name="customer_phone" 
                                       required
                                       class="form-input rounded-l-none"
                                       placeholder="801 234 5678">
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="form-group md:col-span-2">
                            <label class="form-label" for="customer_address">Address *</label>
                            <textarea id="customer_address" 
                                      name="customer_address" 
                                      required
                                      rows="3"
                                      class="form-input"
                                      placeholder="Street address, apartment, suite, etc."></textarea>
                        </div>

                        <!-- City -->
                        <div class="form-group">
                            <label class="form-label" for="customer_city">City *</label>
                            <input type="text" 
                                   id="customer_city" 
                                   name="customer_city" 
                                   required
                                   class="form-input"
                                   placeholder="Lagos">
                        </div>

                        <!-- State -->
                        <div class="form-group">
                            <label class="form-label" for="customer_state">State / Province *</label>
                            <input type="text" 
                                   id="customer_state" 
                                   name="customer_state" 
                                   required
                                   class="form-input"
                                   placeholder="Lagos State">
                        </div>

                        <!-- Country -->
                        <div class="form-group">
                            <label class="form-label" for="customer_country">Country *</label>
                            <select id="customer_country" 
                                    name="customer_country" 
                                    required
                                    class="form-input">
                                <option value="">Select Country</option>
                                @foreach($countries as $code => $name)
                                <option value="{{ $code }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Postal Code -->
                        <div class="form-group">
                            <label class="form-label" for="customer_postal_code">Postal Code</label>
                            <input type="text" 
                                   id="customer_postal_code" 
                                   name="customer_postal_code"
                                   class="form-input"
                                   placeholder="100001">
                        </div>
                    </div>
                </div>

                <!-- ========== DYNAMIC CURRENCY SELECTOR ========== -->
                @if($allowCurrencySelection && count($availableCurrencies) > 1)
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-gray-900">
                            <i class="bi bi-currency-exchange mr-2"></i> Currency Selection
                        </h2>
                        <span class="text-sm bg-gray-100 text-gray-600 px-3 py-1 rounded-full">
                            Base: {{ $baseCurrency }}
                        </span>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Select your preferred currency:
                            <span class="text-xs text-gray-500 ml-2">
                                (Prices converted from {{ $baseCurrency }})
                            </span>
                        </label>
                        
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                            @foreach($availableCurrencies as $currency)
                                @php
                                    $symbol = $currencySymbols[$currency] ?? $currency;
                                    $rate = $currencyRates[$currency] ?? 1;
                                    $isSelected = $currency === $defaultCurrency;
                                    $isPaystackSupported = $settingService->isCurrencySupportedByPaystack($currency);
                                @endphp
                                
                                <div class="relative">
                                    <input type="radio" 
                                           id="currency-{{ $currency }}" 
                                           name="currency" 
                                           value="{{ $currency }}"
                                           class="hidden peer"
                                           {{ $isSelected ? 'checked' : '' }}
                                           onchange="updateCurrencyPrices('{{ $currency }}')">
                                    
                                    <label for="currency-{{ $currency }}" 
                                           class="flex flex-col items-center p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 
                                                  peer-checked:border-pink-primary peer-checked:bg-pink-50 
                                                  hover:border-gray-400 {{ $isSelected ? 'border-pink-primary bg-pink-50' : 'border-gray-200' }}">
                                        
                                        <div class="flex items-center justify-between w-full mb-2">
                                            <span class="text-2xl font-bold">{{ $symbol }}</span>
                                            @if($isPaystackSupported)
                                                <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">
                                                    <i class="bi bi-check-circle mr-1"></i>Paystack
                                                </span>
                                            @else
                                                <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">
                                                    <i class="bi bi-info-circle mr-1"></i>Converted
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <div class="text-center">
                                            <span class="block text-lg font-semibold text-gray-900">{{ $currency }}</span>
                                            @if($currency !== $baseCurrency)
                                                <span class="block text-xs text-gray-500 mt-1">
                                                    1 {{ $baseCurrency }} = {{ number_format($rate, 2) }} {{ $currency }}
                                                </span>
                                            @endif
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div id="currency-notice" class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg hidden">
                        <div class="flex items-start">
                            <i class="bi bi-info-circle text-blue-500 mt-0.5 mr-2"></i>
                            <div class="text-sm text-blue-700">
                                <p class="font-medium" id="conversion-notice"></p>
                                <p class="mt-1 text-xs" id="fee-notice"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hidden field to store currency for form submission -->
                <input type="hidden" id="currency-hidden" name="currency" value="{{ $defaultCurrency }}">
                @endif

                <!-- Payment Method -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Payment Method</h2>
                    
                    <div class="space-y-4">
                        <!-- Paystack -->
                        <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-pink-primary transition-colors cursor-pointer">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="paystack" 
                                       checked
                                       class="h-5 w-5 text-pink-primary focus:ring-pink-primary">
                                <div class="ml-4">
                                    <span class="font-medium text-gray-900">Pay with Paystack</span>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Secure payment with credit/debit card or bank transfer
                                    </p>
                                </div>
                                <div class="ml-auto">
                                    <img src="https://paystack.com/images/logos/paystack-mark.svg" 
                                         alt="Paystack" 
                                         class="h-8">
                                </div>
                            </label>
                        </div>

                        <!-- Cash on Delivery -->
                        <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-pink-primary transition-colors cursor-pointer">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="cash"
                                       class="h-5 w-5 text-pink-primary focus:ring-pink-primary">
                                <div class="ml-4">
                                    <span class="font-medium text-gray-900">Cash on Delivery</span>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Pay with cash when your order is delivered
                                    </p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Additional Information</h2>
                    
                    <div class="form-group">
                        <label class="form-label" for="notes">Order Notes (Optional)</label>
                        <textarea id="notes" 
                                  name="notes" 
                                  rows="4"
                                  class="form-input"
                                  placeholder="Special instructions for delivery, etc."></textarea>
                    </div>
                </div>
            </form>
        </div>

        <!-- Order Summary with Dynamic Currency -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>
                
                <!-- Currency Display -->
                <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Selected Currency:</span>
                        <span id="selected-currency-display" class="font-semibold text-gray-900">
                            {{ $defaultCurrency }} ({{ $currencySymbols[$defaultCurrency] ?? $defaultCurrency }})
                        </span>
                    </div>
                </div>
                
                <!-- Order Items -->
                <div class="mb-6 max-h-64 overflow-y-auto pr-2">
                    @foreach($cartItems as $item)
                    <div class="flex items-center justify-between mb-4 pb-4 border-b last:border-b-0">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                @if($item['image'])
                                    <img src="{{ $item['image'] }}" 
                                         alt="{{ $item['product_name'] }}"
                                         class="w-full h-full object-cover rounded-lg">
                                @else
                                    <i class="bi bi-image text-gray-400"></i>
                                @endif
                            </div>
                            <div class="max-w-[120px]">
                                <h4 class="font-medium text-sm truncate">{{ $item['product_name'] }}</h4>
                                <p class="text-xs text-gray-500">Qty: {{ $item['quantity'] }}</p>
                            </div>
                        </div>
                        <span class="font-semibold item-price" data-base-price="{{ $item['price'] * $item['quantity'] }}">
                            {{ $settingService->formatPriceForCurrency($item['price'] * $item['quantity'], $defaultCurrency) }}
                        </span>
                    </div>
                    @endforeach
                </div>

                <!-- Order Totals with Dynamic Currency -->
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span id="subtotal-price" class="font-medium">
                            {{ $settingService->formatPriceForCurrency($subtotal, $defaultCurrency) }}
                        </span>
                    </div>
                    
                    @if($taxAmount > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Tax ({{ $taxRate }}%)</span>
                        <span id="tax-price" class="font-medium">
                            {{ $settingService->formatPriceForCurrency($taxAmount, $defaultCurrency) }}
                        </span>
                    </div>
                    @endif
                    
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Shipping</span>
                        <span id="shipping-price" class="font-medium">
                            {{ $settingService->formatPriceForCurrency($shippingAmount, $defaultCurrency) }}
                        </span>
                    </div>
                    
                    <!-- Conversion Fee (if applicable) -->
                    <div id="conversion-fee-row" class="flex justify-between text-sm text-yellow-600 hidden">
                        <span>Currency Conversion Fee ({{ $settingService->currencyConversionFee() }}%)</span>
                        <span id="conversion-fee-amount"></span>
                    </div>
                    
                    <div class="border-t pt-3 mt-3">
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span id="total-price" class="text-pink-dark text-2xl">
                                {{ $settingService->formatPriceForCurrency($total, $defaultCurrency) }}
                            </span>
                        </div>
                        @if($defaultCurrency !== $baseCurrency)
                        <div class="text-xs text-gray-500 text-right mt-1">
                            ≈ {{ $settingService->formatPriceForCurrency($total / ($currencyRates[$defaultCurrency] ?? 1), $baseCurrency) }} {{ $baseCurrency }}
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Terms & Conditions -->
                <div class="mb-6">
                    <label class="flex items-start">
                        <input type="checkbox" 
                               id="terms" 
                               required
                               class="mt-1 h-4 w-4 text-pink-primary rounded focus:ring-pink-primary">
                        <span class="ml-3 text-sm text-gray-600">
                            I agree to the <a href="{{ route('terms') }}" class="text-pink-primary hover:underline">Terms & Conditions</a> 
                            and <a href="{{ route('privacy') }}" class="text-pink-primary hover:underline">Privacy Policy</a>
                        </span>
                    </label>
                </div>

                <!-- Place Order Button -->
                <button type="button" 
                        onclick="submitCheckout()" 
                        id="place-order-btn"
                        class="w-full btn-pink py-4 text-lg flex items-center justify-center">
                    <i class="fas fa-lock mr-2"></i>
                    <span id="btn-text">Place Order</span>
                    <div id="btn-loading" class="hidden ml-2">
                        <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                    </div>
                </button>

                <!-- Security Info -->
                <div class="mt-6 text-center text-sm text-gray-500">
                    <div class="flex items-center justify-center mb-2">
                        <i class="fas fa-shield-alt text-pink-primary mr-2"></i>
                        <span>Secure & Encrypted Payment</span>
                    </div>
                    <p>Supports {{ implode(', ', $availableCurrencies) }} currencies</p>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Empty Cart Message -->
    <div class="text-center py-16">
        <div class="w-24 h-24 mx-auto mb-6 bg-pink-light rounded-full flex items-center justify-center">
            <i class="fas fa-shopping-cart text-3xl text-pink-primary"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 mb-3">Your Cart is Empty</h3>
        <p class="text-gray-600 mb-8">Please add items to your cart before checkout.</p>
        <a href="{{ route('products.index') }}" class="btn-pink">
            <i class="fas fa-bag-shopping mr-2"></i>Continue Shopping
        </a>
    </div>
    @endif
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-8">
        <div class="text-center">
            <div class="w-20 h-20 mx-auto mb-6 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-3xl text-green-600"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Order Placed Successfully!</h3>
            <p class="text-gray-600 mb-4">Your order has been received and is being processed.</p>
            <p class="text-sm text-gray-500 mb-6">Order ID: <span id="order-code" class="font-mono font-bold"></span></p>
            <div id="whatsapp-section" class="hidden mb-6">
                <p class="text-gray-600 mb-4">Contact delivery agent via WhatsApp to negotiate delivery fee:</p>
                <a id="whatsapp-link" 
                   target="_blank" 
                   class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-green-700 transition-colors">
                    <i class="fab fa-whatsapp text-xl mr-3"></i>
                    <span>Open WhatsApp</span>
                </a>
            </div>
            <div class="flex flex-col gap-3">
                <a href="{{ route('home') }}" 
                   class="btn-pink-outline">
                    Continue Shopping
                </a>
                <a href="{{ route('track.index') }}" 
                   class="text-pink-primary hover:text-pink-dark font-medium">
                    Track Your Order
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div id="errorModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6">
        <div class="text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Checkout Error</h3>
            <p id="error-message" class="text-gray-600 mb-4"></p>
            <div id="debug-info" class="hidden text-left mb-4 p-3 bg-gray-100 rounded-lg">
                <p class="text-sm font-medium text-gray-700 mb-1">Debug Information:</p>
                <pre id="debug-content" class="text-xs text-gray-600 overflow-auto max-h-40"></pre>
            </div>
            <button onclick="closeErrorModal()" class="btn-pink w-full">
                Try Again
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ========== DYNAMIC CURRENCY CONVERSION ==========

// Store base prices in original currency
let basePrices = {
    subtotal: {{ $subtotal }},
    tax: {{ $taxAmount }},
    shipping: {{ $shippingAmount }},
    total: {{ $total }},
    baseCurrency: '{{ $baseCurrency }}'
};

let currencyRates = @json($currencyRates);
let currencySymbols = @json($currencySymbols);
let currencyDecimalPlaces = {{ $settingService->currencyDecimalPlaces() }};
let currencyConversionFee = {{ $conversionFeePercent ?? 0 }};
let paystackSupportedCurrencies = @json($settingService->paystackSupportedCurrencies());
let $availableCurrencies = @json($availableCurrencies);

function updateCurrencyPrices(selectedCurrency) {
    console.log('Updating currency to:', selectedCurrency);
    
    // Update hidden form field
    $('#currency-hidden').val(selectedCurrency);
    
    // Update display
    $('#selected-currency-display').html(
        selectedCurrency + ' (' + (currencySymbols[selectedCurrency] || selectedCurrency) + ')'
    );
    
    let rate = 1;
    if (selectedCurrency !== basePrices.baseCurrency && currencyRates[selectedCurrency]) {
        rate = currencyRates[selectedCurrency];
    }
    
    // Calculate converted prices WITHOUT CONVERSION FEE
    let convertedSubtotal = (basePrices.subtotal * rate);
    let convertedTax = (basePrices.tax * rate);
    let convertedShipping = (basePrices.shipping * rate);
    let convertedTotalWithoutFee = convertedSubtotal + convertedTax + convertedShipping;
    
    // Note: Conversion fee is calculated server-side now
    // Frontend only displays information about potential fee
    let showConversionFee = false;
    
    if (selectedCurrency !== basePrices.baseCurrency && currencyConversionFee > 0) {
        showConversionFee = true;
    }
    
    // Get currency symbol
    let symbol = currencySymbols[selectedCurrency] || selectedCurrency + ' ';
    
    // Format numbers
    function formatCurrency(amount) {
        return symbol + amount.toLocaleString('en-US', {
            minimumFractionDigits: currencyDecimalPlaces,
            maximumFractionDigits: currencyDecimalPlaces
        });
    }
    
    // Update item prices
    $('.item-price').each(function() {
        let basePrice = parseFloat($(this).data('base-price'));
        let convertedPrice = basePrice * rate;
        $(this).text(formatCurrency(convertedPrice));
    });
    
    // Update summary prices
    $('#subtotal-price').text(formatCurrency(convertedSubtotal));
    $('#tax-price').text(formatCurrency(convertedTax));
    $('#shipping-price').text(formatCurrency(convertedShipping));
    
    // Show conversion fee notice (not calculated amount)
    if (showConversionFee) {
        $('#conversion-fee-row').removeClass('hidden');
        // Note: We don't calculate the fee amount in frontend anymore
        // Server calculates and includes it in the total
        let estimatedFee = convertedTotalWithoutFee * (currencyConversionFee / 100);
        $('#conversion-fee-amount').text('~' + formatCurrency(estimatedFee));
    } else {
        $('#conversion-fee-row').addClass('hidden');
    }
    
    // Update total (without fee - server will add it)
    $('#total-price').text(formatCurrency(convertedTotalWithoutFee));
    
    // Show base currency equivalent if different
    if (selectedCurrency !== basePrices.baseCurrency) {
        $('#total-price').next('.text-xs').remove();
        $('#total-price').after(
            '<div class="text-xs text-gray-500 text-right mt-1">' +
            'Base: ' + currencySymbols[basePrices.baseCurrency] + 
            (basePrices.total).toLocaleString('en-US', {
                minimumFractionDigits: currencyDecimalPlaces,
                maximumFractionDigits: currencyDecimalPlaces
            }) + 
            ' ' + basePrices.baseCurrency + '<br>' +
            'Note: ' + currencyConversionFee + '% conversion fee may apply' +
            '</div>'
        );
    } else {
        // Remove any existing base currency display
        $('#total-price').next('.text-xs').remove();
    }
    
    // Show conversion notice
    updateConversionNotice(selectedCurrency, rate, showConversionFee);
}

function updateConversionNotice(selectedCurrency, rate, showConversionFee) {
    let notice = $('#currency-notice');
    let conversionNotice = $('#conversion-notice');
    let feeNotice = $('#fee-notice');
    
    if (selectedCurrency === basePrices.baseCurrency) {
        notice.addClass('hidden');
        return;
    }
    
    notice.removeClass('hidden');
    
    // Check if Paystack supports this currency
    if (paystackSupportedCurrencies.includes(selectedCurrency)) {
        conversionNotice.html(`
            <i class="bi bi-check-circle text-green-500 mr-1"></i>
            Paystack directly supports ${selectedCurrency} payments.
            No currency conversion needed.
        `);
        
        if (showConversionFee) {
            feeNotice.text(`A ${currencyConversionFee}% conversion fee applies to your order total.`);
        } else {
            feeNotice.text('No additional fees for currency conversion.');
        }
    } else {
        // Find best Paystack currency
        let bestCurrency = 'USD';
        for (let supported of paystackSupportedCurrencies) {
            if (currencyRates[supported]) {
                bestCurrency = supported;
                break;
            }
        }
        
        conversionNotice.html(`
            <i class="bi bi-info-circle text-yellow-500 mr-1"></i>
            ${selectedCurrency} will be converted to ${bestCurrency} for payment processing.
        `);
        
        if (showConversionFee) {
            feeNotice.text(
                `A ${currencyConversionFee}% conversion fee applies. ` +
                `Exchange rate: 1 ${basePrices.baseCurrency} = ${rate.toFixed(4)} ${selectedCurrency}`
            );
        } else {
            feeNotice.text(
                `Exchange rate: 1 ${basePrices.baseCurrency} = ${rate.toFixed(4)} ${selectedCurrency}`
            );
        }
    }
}

// Helper function to suggest currency based on country
function getCurrencyForCountry(countryCode) {
    const countryCurrencyMap = {
        'US': 'USD', 'GB': 'GBP', 'CA': 'CAD', 'AU': 'AUD',
        'NG': 'NGN', 'GH': 'USD', 'KE': 'USD', 'ZA': 'USD',
        'IN': 'USD', 'CN': 'USD', 'JP': 'USD', 'FR': 'EUR',
        'DE': 'EUR', 'IT': 'EUR', 'ES': 'EUR', 'BR': 'USD',
        'MX': 'USD', 'AE': 'USD', 'SA': 'USD'
    };
    
    return countryCurrencyMap[countryCode] || null;
}

// Initialize currency selection
$(document).ready(function() {
    // Get initially selected currency
    let initialCurrency = $('input[name="currency"]:checked').val() || '{{ $defaultCurrency }}';
    updateCurrencyPrices(initialCurrency);
    
    // Auto-select currency based on country if not already selected
    $('#customer_country').on('change', function() {
        let country = $(this).val();
        let suggestedCurrency = getCurrencyForCountry(country);
        
        if (suggestedCurrency && $availableCurrencies.includes(suggestedCurrency)) {
            // Check if user hasn't manually selected a currency
            if (!$('input[name="currency"]:checked').length || 
                $('input[name="currency"]:checked').val() === '{{ $defaultCurrency }}') {
                
                $(`#currency-${suggestedCurrency}`).prop('checked', true);
                updateCurrencyPrices(suggestedCurrency);
            }
        }
    });
});

// ========== CHECKOUT PROCESSING ==========
let isProcessing = false;

function submitCheckout() {
    if (isProcessing) return;
    
    // Get selected currency
    const selectedCurrency = $('#currency-hidden').val() || '{{ $defaultCurrency }}';
    console.log('Submitting checkout with currency:', selectedCurrency);
    
    // Validate currency selection
    if (!selectedCurrency) {
        showError('Please select a currency');
        return;
    }
    
    // Validate terms
    if (!document.getElementById('terms').checked) {
        showError('Please accept the terms and conditions');
        return;
    }
    
    // Validate form
    const form = document.getElementById('checkout-form');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    // Show loading
    isProcessing = true;
    $('#btn-text').hide();
    $('#btn-loading').removeClass('hidden');
    $('#place-order-btn').prop('disabled', true);
    
    // Log form data for debugging
    const formData = $(form).serializeArray();
    console.log('Submitting checkout form:', formData);
    
    // Submit form via AJAX
    $.ajax({
        url: form.action,
        method: 'POST',
        data: $(form).serialize(),
        success: function(response) {
            console.log('Checkout success response:', response);
            
            if (response.success) {
                if (response.payment_method === 'paystack' && response.redirect_url) {
                    // Redirect to Paystack
                    console.log('Redirecting to Paystack:', response.redirect_url);
                    window.location.href = response.redirect_url;
                } else {
                    // Show success modal for cash on delivery
                    $('#order-code').text(response.order_code);
                    
                    if (response.whatsapp_link) {
                        $('#whatsapp-section').removeClass('hidden');
                        $('#whatsapp-link').attr('href', response.whatsapp_link);
                    }
                    
                    $('#successModal').removeClass('hidden').addClass('flex');
                    
                    // Clear cart from session
                    $.post('{{ route("cart.clear") }}', {
                        _token: '{{ csrf_token() }}'
                    });
                }
            } else {
                showError(response.message || 'An error occurred during checkout');
                resetButton();
            }
        },
        error: function(xhr, status, error) {
            console.error('Checkout AJAX error:', {
                xhr: xhr,
                status: status,
                error: error,
                responseText: xhr.responseText
            });
            
            let message = 'An error occurred. Please try again.';
            let debugInfo = '';
            
            if (xhr.responseJSON) {
                if (xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                
                // Collect debug information
                debugInfo = 'Status: ' + xhr.status + '\n';
                debugInfo += 'Message: ' + (xhr.responseJSON.message || 'No message') + '\n';
                
                if (xhr.responseJSON.debug_error) {
                    debugInfo += 'Error: ' + xhr.responseJSON.debug_error + '\n';
                }
                if (xhr.responseJSON.debug_file) {
                    debugInfo += 'File: ' + xhr.responseJSON.debug_file + '\n';
                }
                if (xhr.responseJSON.errors) {
                    debugInfo += 'Validation Errors: ' + JSON.stringify(xhr.responseJSON.errors, null, 2) + '\n';
                }
            } else if (xhr.responseText) {
                try {
                    const parsed = JSON.parse(xhr.responseText);
                    if (parsed.message) {
                        message = parsed.message;
                    }
                    debugInfo = 'Response: ' + xhr.responseText;
                } catch (e) {
                    debugInfo = 'Raw Response: ' + xhr.responseText;
                }
            }
            
            showErrorWithDebug(message, debugInfo);
            resetButton();
        }
    });
}

function resetButton() {
    isProcessing = false;
    $('#btn-text').show();
    $('#btn-loading').addClass('hidden');
    $('#place-order-btn').prop('disabled', false);
}

function showError(message) {
    $('#error-message').text(message);
    $('#debug-info').addClass('hidden');
    $('#errorModal').removeClass('hidden').addClass('flex');
}

function showErrorWithDebug(message, debugInfo) {
    $('#error-message').text(message);
    if (debugInfo && ('{{ env("APP_DEBUG") }}' === '1' || window.location.hostname === 'localhost')) {
        $('#debug-content').text(debugInfo);
        $('#debug-info').removeClass('hidden');
    } else {
        $('#debug-info').addClass('hidden');
    }
    $('#errorModal').removeClass('hidden').addClass('flex');
}

function closeErrorModal() {
    $('#errorModal').addClass('hidden').removeClass('flex');
    resetButton();
}

// Phone validation
$('#customer_phone').on('blur', function() {
    const phone = $(this).val();
    const country = $('#customer_country').val();
    
    if (phone && country) {
        $.ajax({
            url: '{{ route("checkout.validate-phone") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                phone: phone,
                country: country
            },
            success: function(response) {
                if (!response.valid) {
                    showError(response.message);
                }
            }
        });
    }
});

// Auto-format phone
$('#customer_phone').on('input', function() {
    let value = $(this).val().replace(/\D/g, '');
    if (value.length > 10) {
        value = value.substring(0, 10);
    }
    $(this).val(value);
});

// Auto-select phone country code based on selected country
$('#customer_country').on('change', function() {
    const country = $(this).val();
    const phoneCodeMap = {
        'US': '1',
        'GB': '44',
        'CA': '1',
        'AU': '61',
        'DE': '49',
        'FR': '33',
        'IT': '39',
        'ES': '34',
        'NG': '234',
        'ZA': '27',
        'KE': '254',
        'GH': '233',
        'IN': '91',
        'CN': '86',
        'JP': '81',
        'BR': '55',
        'MX': '52',
        'AE': '971',
        'SA': '966'
    };
    
    if (phoneCodeMap[country]) {
        $('select[name="customer_phone_country_code"]').val(phoneCodeMap[country]);
    }
});

// Close modals when clicking outside
$('#successModal').on('click', function(e) {
    if (e.target === this) {
        $(this).addClass('hidden').removeClass('flex');
    }
});

$('#errorModal').on('click', function(e) {
    if (e.target === this) {
        closeErrorModal();
    }
});

// Close modals with Escape key
$(document).on('keydown', function(e) {
    if (e.key === 'Escape') {
        if (!$('#successModal').hasClass('hidden')) {
            $('#successModal').addClass('hidden').removeClass('flex');
        }
        if (!$('#errorModal').hasClass('hidden')) {
            closeErrorModal();
        }
    }
});

// Pre-fill form for testing
@if(env('APP_DEBUG') && env('APP_ENV') === 'local')
$(document).ready(function() {
    console.log('Development mode: Pre-filling form for testing');
    
    if (!$('#customer_name').val()) {
        $('#customer_name').val('Test Customer');
        $('#customer_email').val('test@example.com');
        $('#customer_phone').val('8012345678');
        $('#customer_address').val('123 Test Street');
        $('#customer_city').val('Lagos');
        $('#customer_state').val('Lagos State');
        $('#customer_country').val('NG');
        $('select[name="customer_phone_country_code"]').val('234');
        $('#customer_postal_code').val('100001');
    }
});
@endif
</script>
@endpush