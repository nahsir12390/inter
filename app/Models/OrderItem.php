<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Services\SettingService;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id', // Changed from 'variation_id' to 'variant_id'
        'product_name',
        'product_sku',
        'unit_price',
        'quantity',
        'subtotal',
        'attributes'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'attributes' => 'array'
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id'); // Changed from 'variation_id' to 'variant_id'
    }

    // Accessors
    public function getFormattedUnitPriceAttribute(): string
    {
        $settingService = app(SettingService::class);
        return $settingService->formatPrice($this->unit_price);
    }

    public function getFormattedSubtotalAttribute(): string
    {
        $settingService = app(SettingService::class);
        return $settingService->formatPrice($this->subtotal);
    }

    public function getAttributesTextAttribute(): string
    {
        if (!$this->attributes) {
            return '';
        }

        $attrs = $this->attributes;
        if (empty($attrs)) {
            return '';
        }

        $text = [];
        foreach ($attrs as $key => $value) {
            $text[] = ucfirst($key) . ': ' . $value;
        }

        return implode(', ', $text);
    }
}