<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\SettingService;

class PaymentLog extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'reference',
        'order_code',
        'amount',
        'currency',
        'status',
        'transaction_data',
        'event_type',
        'metadata',
        'error_message',
        'is_reconciled',
        'webhook_id',
        'reconciled_at'
    ];
    
    protected $casts = [
        'transaction_data' => 'array',
        'amount' => 'decimal:2',
        'is_reconciled' => 'boolean',
        'metadata' => 'array',
        'reconciled_at' => 'datetime',
    ];
    
    /**
     * Get the order associated with this payment log
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_code', 'order_code');
    }
    
    /**
     * Scope for successful payments
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }
    
    /**
     * Scope for failed payments
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
    
    /**
     * Scope for pending payments
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
    
    /**
     * Scope for unreconciled payments
     */
    public function scopeUnreconciled($query)
    {
        return $query->where('is_reconciled', false);
    }
    
    /**
     * Scope for specific event type
     */
    public function scopeEventType($query, $eventType)
    {
        return $query->where('event_type', $eventType);
    }
    
    /**
     * Mark as reconciled
     */
    public function markAsReconciled()
    {
        $this->update([
            'is_reconciled' => true,
            'reconciled_at' => now()
        ]);
    }
    
    /**
     * Check if payment is successful
     */
    public function isSuccessful()
    {
        return $this->status === 'success';
    }
    
    /**
     * Check if payment is failed
     */
    public function isFailed()
    {
        return $this->status === 'failed';
    }
    
    /**
     * Get payment status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'success' => 'bg-green-100 text-green-800',
            'failed' => 'bg-red-100 text-red-800',
            'pending' => 'bg-yellow-100 text-yellow-800',
            'refunded' => 'bg-gray-100 text-gray-800',
            'verification_failed' => 'bg-red-100 text-red-800',
            'processing_error' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }
    
    /**
     * Get formatted amount with currency
     */
    public function getFormattedAmountAttribute(): string
    {
        $settingService = app(SettingService::class);
        return $settingService->formatPrice($this->amount);
    }
    
    /**
     * Get short reference (first and last 4 characters)
     */
    public function getShortReferenceAttribute(): string
    {
        $ref = $this->reference;
        if (strlen($ref) > 8) {
            return substr($ref, 0, 4) . '...' . substr($ref, -4);
        }
        return $ref;
    }
}