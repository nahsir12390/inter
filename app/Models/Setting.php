<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
        'options',
        'order',
        'is_public',
        'is_encrypted'
    ];

    protected $casts = [
        'order' => 'integer',
        'is_public' => 'boolean',
        'is_encrypted' => 'boolean',
        'options' => 'array'
    ];

    // Scopes
    public function scopeGroup($query, $group)
    {
        return $query->where('group', $group)->orderBy('order');
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopePrivate($query)
    {
        return $query->where('is_public', false);
    }

    public function scopeGeneral($query)
    {
        return $query->group('general');
    }

    public function scopeStore($query)
    {
        return $query->group('store');
    }

    public function scopePayment($query)
    {
        return $query->group('payment');
    }

    public function scopeShipping($query)
    {
        return $query->group('shipping');
    }

    public function scopeEmail($query)
    {
        return $query->group('email');
    }

    public function scopeSeo($query)
    {
        return $query->group('seo');
    }

    public function scopeSocial($query)
    {
        return $query->group('social');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    // Accessors
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'string' => 'Text',
            'boolean' => 'Yes/No',
            'integer' => 'Number',
            'decimal' => 'Decimal',
            'json' => 'JSON',
            'text' => 'Text Area',
            default => 'Text'
        };
    }

    public function getGroupLabelAttribute(): string
    {
        return match($this->group) {
            'general' => 'General',
            'store' => 'Store',
            'payment' => 'Payment',
            'shipping' => 'Shipping',
            'email' => 'Email',
            'seo' => 'SEO',
            'social' => 'Social Media',
            default => ucfirst($this->group)
        };
    }

    public function getValueAttribute($value)
{
    // Handle null value
    if ($value === null) {
        return $value;
    }
    
    // Decrypt value if encrypted
    if ($this->is_encrypted && !empty($value)) {
        try {
            return decrypt($value);
        } catch (\Exception $e) {
            \Log::error('Failed to decrypt setting value for key: ' . $this->key . ' - ' . $e->getMessage());
            return $value;
        }
    }

    return $value;
}

    public function setValueAttribute($value)
    {
        // Encrypt value if needed
        if ($this->is_encrypted && $value) {
            $this->attributes['value'] = encrypt($value);
        } else {
            $this->attributes['value'] = $value;
        }
    }

    public function getProcessedValueAttribute()
    {
        $value = $this->value;

        if ($this->type === 'boolean') {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        if ($this->type === 'integer') {
            return (int) $value;
        }

        if ($this->type === 'decimal') {
            return (float) $value;
        }

        if ($this->type === 'json') {
            if (is_string($value) && !empty($value)) {
                try {
                    $decoded = json_decode($value, true);
                    return $decoded !== null ? $decoded : $value;
                } catch (\Exception $e) {
                    return $value;
                }
            }
            return $value;
        }

        return $value;
    }

    public function getFormattedValueAttribute(): string
    {
        $value = $this->processed_value;

        if ($this->type === 'boolean') {
            return $value ? 'Yes' : 'No';
        }

        if ($this->type === 'decimal') {
            return number_format($value, 2);
        }

        if (is_array($value)) {
            return implode(', ', array_map('ucfirst', $value));
        }

        return (string) $value;
    }

    // Methods
    public static function getByKey($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        
        if (!$setting) {
            return $default;
        }

        return $setting->processed_value;
    }

    public static function setByKey($key, $value): bool
    {
        $setting = self::where('key', $key)->first();
        
        if (!$setting) {
            return false;
        }

        $setting->update(['value' => $value]);
        return true;
    }

    public static function getGroup($group): array
    {
        return self::group($group)
            ->get()
            ->keyBy('key')
            ->map(function ($setting) {
                return $setting->processed_value;
            })
            ->toArray();
    }

    public static function getAllSettings(): array
    {
        return self::all()
            ->groupBy('group')
            ->map(function ($settings, $group) {
                return $settings->keyBy('key')
                    ->map(function ($setting) {
                        return $setting->processed_value;
                    })
                    ->toArray();
            })
            ->toArray();
    }

    public static function getPublicSettings(): array
    {
        return self::public()
            ->get()
            ->keyBy('key')
            ->map(function ($setting) {
                return $setting->processed_value;
            })
            ->toArray();
    }

    protected static function boot()
    {
        parent::boot();

        static::saved(function () {
            self::clearCache();
        });

        static::deleted(function () {
            self::clearCache();
        });
    }

    public static function clearCache(): void
    {
        \Cache::forget('settings.all');
        \Cache::forget('settings.public');
        \Cache::forget('settings.general');
        \Cache::forget('settings.store');
        \Cache::forget('settings.payment');
        \Cache::forget('settings.shipping');
        \Cache::forget('settings.email');
        \Cache::forget('settings.seo');
        \Cache::forget('settings.social');
        
        // Clear individual setting caches
        $settings = self::all();
        foreach ($settings as $setting) {
            \Cache::forget("setting.{$setting->key}");
        }
    }
}