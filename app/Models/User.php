<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'date_of_birth',
        'gender',
        'country',
        'address',
        'city',
        'state',
        'zip_code',
        'is_active',
        'is_banned',
        'last_login_at',
        'last_active_at',
        'timezone',
        'locale',
        'preferences',
        'provider',
        'provider_id',
        'provider_token',
        'total_orders',
        'total_spent',
        'review_count',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'provider_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
        'is_banned' => 'boolean',
        'last_login_at' => 'datetime',
        'last_active_at' => 'datetime',
        'preferences' => 'array',
        'total_spent' => 'decimal:2',
        'total_orders' => 'integer',
        'review_count' => 'integer',
    ];

    protected $appends = [
        'avatar_url',
        'full_address',
        'age',
        'is_verified',
        'loyalty_level',
    ];

    // ========== RELATIONSHIPS ==========
    
    // Orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Addresses
    public function addresses()
    {
        return $this->hasMany(UserAddress::class);
    }

    // Reviews
    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    // Wishlist
    public function wishlist()
    {
        return $this->belongsToMany(Product::class, 'user_wishlists')
                    ->withTimestamps()
                    ->withPivot('created_at')
                    ->orderByPivot('created_at', 'desc');
    }

    // Helpful Votes
    public function helpfulVotes()
    {
        return $this->hasMany(ReviewHelpfulVote::class);
    }

    // Notifications
    public function notifications()
    {
        return $this->hasMany(UserNotification::class)->latest();
    }

    // Unread Notifications
    public function unreadNotifications()
    {
        return $this->notifications()->where('is_read', false);
    }

    // ========== SCOPES ==========
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBanned($query)
    {
        return $query->where('is_banned', true);
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    public function scopeWithOrders($query)
    {
        return $query->where('total_orders', '>', 0);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeByCountry($query, $country)
    {
        return $query->where('country', $country);
    }

    // ========== ACCESSORS ==========
    
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            if (filter_var($this->avatar, FILTER_VALIDATE_URL)) {
                return $this->avatar;
            }
            return asset('storage/' . $this->avatar);
        }
        
        // Generate gravatar or default
        $hash = md5(strtolower(trim($this->email)));
        return "https://www.gravatar.com/avatar/{$hash}?d=mp&s=200";
    }

    public function getFullAddressAttribute()
    {
        $parts = [];
        if ($this->address) $parts[] = $this->address;
        if ($this->city) $parts[] = $this->city;
        if ($this->state) $parts[] = $this->state;
        if ($this->zip_code) $parts[] = $this->zip_code;
        if ($this->country) $parts[] = $this->country;
        
        return implode(', ', $parts);
    }

    public function getAgeAttribute()
    {
        if (!$this->date_of_birth) {
            return null;
        }
        
        return now()->diffInYears($this->date_of_birth);
    }

    public function getIsVerifiedAttribute()
    {
        return !is_null($this->email_verified_at);
    }

    public function getLoyaltyLevelAttribute()
    {
        if ($this->total_spent >= 1000) return 'Platinum';
        if ($this->total_spent >= 500) return 'Gold';
        if ($this->total_spent >= 100) return 'Silver';
        if ($this->total_spent > 0) return 'Bronze';
        return 'New';
    }

    public function getInitialsAttribute()
    {
        $names = explode(' ', $this->name);
        $initials = '';
        
        foreach ($names as $name) {
            $initials .= strtoupper(substr($name, 0, 1));
            if (strlen($initials) >= 2) break;
        }
        
        return $initials;
    }

    // ========== MUTATORS ==========
    
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }

    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower(trim($value));
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucwords(strtolower(trim($value)));
    }

    // ========== HELPER METHODS ==========
    
    public function hasVerifiedEmail()
    {
        return !is_null($this->email_verified_at);
    }

    public function isActive()
    {
        return $this->is_active && !$this->is_banned;
    }

    public function markEmailAsVerified()
    {
        $this->email_verified_at = now();
        $this->save();
    }

    public function updateLastLogin()
    {
        $this->last_login_at = now();
        $this->save();
    }

    public function updateLastActive()
    {
        $this->last_active_at = now();
        $this->save();
    }

    public function ban($reason = null)
    {
        $this->is_banned = true;
        $this->save();
        
        // Log ban action
        UserBanLog::create([
            'user_id' => $this->id,
            'reason' => $reason,
            'banned_by' => auth()->id(),
        ]);
    }

    public function unban()
    {
        $this->is_banned = false;
        $this->save();
    }

    public function addToWishlist($productId)
    {
        $this->wishlist()->syncWithoutDetaching([$productId]);
    }

    public function removeFromWishlist($productId)
    {
        $this->wishlist()->detach($productId);
    }

    public function isInWishlist($productId)
    {
        return $this->wishlist()->where('product_id', $productId)->exists();
    }

    public function getDefaultAddress()
    {
        return $this->addresses()->where('is_default', true)->first();
    }

    public function incrementTotalSpent($amount)
    {
        $this->total_spent += $amount;
        $this->total_orders += 1;
        $this->save();
    }

    // ========== STATIC METHODS ==========
    
    public static function findByEmail($email)
    {
        return static::where('email', strtolower(trim($email)))->first();
    }

    public static function findByPhone($phone)
    {
        return static::where('phone', $phone)->first();
    }

    public static function createFromSocial($provider, $providerUser)
    {
        return static::create([
            'name' => $providerUser->getName(),
            'email' => $providerUser->getEmail(),
            'provider' => $provider,
            'provider_id' => $providerUser->getId(),
            'provider_token' => $providerUser->token,
            'avatar' => $providerUser->getAvatar(),
            'email_verified_at' => now(),
        ]);
    }

    // ========== BOOT METHOD ==========
    
    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($user) {
            // Send welcome notification
            $user->notify(new \App\Notifications\WelcomeNotification($user));
            
            // Create default preferences
            $user->preferences = [
                'email_marketing' => true,
                'email_order_updates' => true,
                'email_product_updates' => true,
                'sms_notifications' => false,
                'newsletter' => true,
            ];
            $user->save();
        });
        
        static::updating(function ($user) {
            // If email is being changed, reset verification
            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }
        });
    }
}