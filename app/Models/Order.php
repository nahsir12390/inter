<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_code',
        'delivery_code',
        'customer_name',
        'customer_phone',
        'customer_phone_country_code',
        'customer_email',
        'customer_address',
        'customer_city',
        'customer_state',
        'customer_country',
        'customer_country_code',
        'customer_postal_code',
        'subtotal',
        'tax_amount',
        'shipping_amount',
        'discount_amount',
        'total_amount',
        'currency',
        'display_currency', 
        'currency_rate',
        'payment_reference',
        'payment_method',
        'payment_status',
        'status',
        'notes',
        'admin_notes',
        'whatsapp_link',
        'paid_at',
        'delivered_at'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'currency_rate' => 'decimal:6',
        'paid_at' => 'datetime',
        'delivered_at' => 'datetime'
    ];

    // Relationships
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
                     ->whereYear('created_at', now()->year);
    }

    // Methods
    public function markAsPaid($paymentReference = null): void
    {
        $this->update([
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'payment_reference' => $paymentReference ?? $this->payment_reference,
            'paid_at' => now(),
            'whatsapp_link' => $this->generateWhatsAppLink()
        ]);
    }

    // Generate WhatsApp link for delivery negotiation - SHORTENED VERSION
    public function generateWhatsAppLink(): string
    {
        $settingService = App::make(\App\Services\SettingService::class);
        
        // Get delivery agent phone from settings
        $deliveryAgentPhone = $settingService->whatsappNumber() ?: '+2348000000000';
        
        // Clean phone number
        $deliveryAgentPhone = preg_replace('/[^0-9+]/', '', $deliveryAgentPhone);
        if (str_starts_with($deliveryAgentPhone, '0')) {
            $deliveryAgentPhone = '234' . substr($deliveryAgentPhone, 1);
        } elseif (!str_starts_with($deliveryAgentPhone, '+') && !str_starts_with($deliveryAgentPhone, '234')) {
            $deliveryAgentPhone = '234' . $deliveryAgentPhone;
        }

        // Remove leading + if present
        $deliveryAgentPhone = ltrim($deliveryAgentPhone, '+');
        
        // Get country name from config
        $countries = config('settings.shipping.available_countries', []);
        $countryName = $countries[$this->customer_country] ?? $this->customer_country;
        
        // Create a SHORTENED message to avoid URL length issues
        $message = "🛒 NEW ORDER CONFIRMED\n\n";
        $message .= "Order: {$this->order_code}\n";
        $message .= "Customer: {$this->customer_name}\n";
        $message .= "Phone: +{$this->full_phone}\n";
        
        if ($this->customer_email) {
            $message .= "Email: {$this->customer_email}\n";
        }
        
        $message .= "Location: {$this->customer_city}, {$this->customer_state}\n";
        $message .= "Country: {$countryName}\n";
        
        $message .= "\nTOTAL: {$this->formatted_total}\n";
        
        // Add only item count, not full item details
        $message .= "Items: " . $this->items->count() . "\n";
        
        if ($this->notes) {
            $message .= "\nNotes: {$this->notes}\n";
        }
        
        $message .= "\nPlease contact customer for delivery.";
        
        $encodedMessage = urlencode($message);
        return "https://wa.me/{$deliveryAgentPhone}?text={$encodedMessage}";
    }

    // NEW: Generate even shorter WhatsApp link for checkout
    public function generateShortWhatsAppLink(): string
    {
        $settingService = App::make(\App\Services\SettingService::class);
        
        // Get delivery agent phone from settings
        $deliveryAgentPhone = $settingService->whatsappNumber() ?: '+2348000000000';
        
        // Clean phone number
        $deliveryAgentPhone = preg_replace('/[^0-9+]/', '', $deliveryAgentPhone);
        if (str_starts_with($deliveryAgentPhone, '0')) {
            $deliveryAgentPhone = '234' . substr($deliveryAgentPhone, 1);
        }
        $deliveryAgentPhone = ltrim($deliveryAgentPhone, '+');
        
        // Create a VERY SHORT message
        $message = "🛒 New Order\n";
        $message .= "Code: {$this->order_code}\n";
        $message .= "Customer: {$this->customer_name}\n";
        $message .= "Phone: +{$this->customer_phone_country_code}{$this->customer_phone}\n";
        $message .= "Total: " . $settingService->formatPrice($this->total_amount);
        
        $encodedMessage = urlencode($message);
        return "https://wa.me/{$deliveryAgentPhone}?text={$encodedMessage}";
    }

    // Accessors
    public function getFormattedTotalAttribute(): string
    {
        $settingService = App::make(\App\Services\SettingService::class);
        return $settingService->formatPrice($this->total_amount);
    }

    public function getFormattedSubtotalAttribute(): string
    {
        $settingService = App::make(\App\Services\SettingService::class);
        return $settingService->formatPrice($this->subtotal);
    }

    public function getFormattedShippingAttribute(): string
    {
        $settingService = App::make(\App\Services\SettingService::class);
        return $settingService->formatPrice($this->shipping_amount);
    }

    public function getFormattedTaxAttribute(): string
    {
        $settingService = App::make(\App\Services\SettingService::class);
        return $settingService->formatPrice($this->tax_amount);
    }

    public function getFormattedDiscountAttribute(): string
    {
        $settingService = App::make(\App\Services\SettingService::class);
        return $settingService->formatPrice($this->discount_amount);
    }

    public function getFullPhoneAttribute(): string
    {
        $countryCode = $this->customer_phone_country_code ?? '234';
        return $countryCode . $this->customer_phone;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-blue-100 text-blue-800',
            'processing' => 'bg-indigo-100 text-indigo-800',
            'shipped' => 'bg-purple-100 text-purple-800',
            'delivered' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            'payment_received' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    public function getPaymentStatusBadgeClassAttribute(): string
    {
        return match($this->payment_status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'paid' => 'bg-green-100 text-green-800',
            'failed' => 'bg-red-100 text-red-800',
            'refunded' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (!$order->order_code) {
                $order->order_code = 'ORD' . date('YmdHis') . rand(100, 999);
            }
            if (!$order->delivery_code) {
                $order->delivery_code = 'DEL' . strtoupper(substr(md5(uniqid()), 0, 8));
            }
            if (!$order->currency) {
                $order->currency = 'USD';
            }
            if (!$order->customer_country_code) {
                $order->customer_country_code = strtoupper($order->customer_country);
            }
            if (!$order->customer_phone_country_code) {
                $order->customer_phone_country_code = $order->getPhoneCode($order->customer_country_code);
            }
        });

        static::updated(function ($order) {
            // Generate WhatsApp link when payment status changes to paid
            if ($order->isDirty('payment_status') && $order->payment_status === 'paid' && !$order->whatsapp_link) {
                $order->update(['whatsapp_link' => $order->generateShortWhatsAppLink()]);
            }
        });
    }

    private function getPhoneCode($countryCode): string
    {
        $phoneCodes = [
            'US' => '1', 'GB' => '44', 'CA' => '1', 'AU' => '61',
            'DE' => '49', 'FR' => '33', 'IT' => '39', 'ES' => '34',
            'JP' => '81', 'CN' => '86', 'IN' => '91', 'BR' => '55',
            'MX' => '52', 'NG' => '234', 'ZA' => '27', 'AE' => '971',
            'SA' => '966', 'KE' => '254', 'GH' => '233',
        ];
        
        return $phoneCodes[strtoupper($countryCode)] ?? '1';
    }
}