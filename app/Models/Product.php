<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB; // ADD THIS LINE
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'compare_price',
        'cost',
        'sku',
        'barcode',
        'quantity',
        'low_stock_threshold',
        'track_quantity',
        'is_visible',
        'is_featured',
        'is_trending',
        'status',
        'currency',
        'weight',
        'length',
        'width',
        'height',
        'dimensions',
        'main_image',
        'category_id',
        'brand_id',
        // REMOVE: 'condition_id',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'tags',
        'published_at',
        'view_count'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost' => 'decimal:2',
        'track_quantity' => 'boolean',
        'is_visible' => 'boolean',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'published_at' => 'datetime',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'quantity' => 'integer',
        'view_count' => 'integer',
    ];

    // Add boot method for automatic slug generation
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            // Generate slug if not provided
            if (!$product->slug) {
                $product->slug = Str::slug($product->name);
                
                // Ensure slug is unique
                $originalSlug = $product->slug;
                $counter = 1;
                
                while (static::where('slug', $product->slug)->exists()) {
                    $product->slug = $originalSlug . '-' . $counter;
                    $counter++;
                }
            }
            
            // Generate SKU if not provided
            if (!$product->sku) {
                $product->sku = 'PROD-' . strtoupper(Str::random(8));
            }
            
            // Set default values
            $product->quantity = $product->quantity ?? 0;
            $product->track_quantity = $product->track_quantity ?? true;
            $product->is_visible = $product->is_visible ?? true;
            $product->is_featured = $product->is_featured ?? false;
            $product->is_trending = $product->is_trending ?? false;
            $product->status = $product->status ?? 'active';
            $product->currency = $product->currency ?? config('app.currency', 'USD');
            $product->published_at = $product->published_at ?? now();
        });

        static::updating(function ($product) {
            // Update slug if name changed
            if ($product->isDirty('name')) {
                $product->slug = Str::slug($product->name);
                
                // Ensure slug is unique
                $originalSlug = $product->slug;
                $counter = 1;
                
                while (static::where('slug', $product->slug)
                    ->where('id', '!=', $product->id)
                    ->exists()) {
                    $product->slug = $originalSlug . '-' . $counter;
                    $counter++;
                }
            }
        });
    }

    // ========== SIMPLIFIED RELATIONSHIPS ==========
    
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    // REMOVE THIS METHOD:
    // public function condition(): BelongsTo
    // {
    //     return $this->belongsTo(Condition::class);
    // }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    // Simple attributes (key-value pairs)
    public function attributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class)->orderBy('order');
    }

    // Simple variants
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true);
    }

    public function allVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    // Orders relationship
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // ========== SIMPLIFIED ACCESSORS ==========

    public function getMainImageUrlAttribute(): ?string
    {
        if ($this->main_image) {
            return asset('storage/' . $this->main_image);
        }
        
        // Fallback to first product image
        $firstImage = $this->images()->where('is_default', true)->first();
        if ($firstImage) {
            return $firstImage->image_url;
        }
        
        return asset('images/default-product.jpg');
    }

    public function getStockStatusAttribute(): string
    {
        if (!$this->track_quantity) {
            return 'available';
        }

        // Check variants if they exist
        if ($this->variants()->count() > 0) {
            $totalVariantQuantity = $this->variants()->sum('quantity');
            if ($totalVariantQuantity <= 0) {
                return 'out_of_stock';
            }
            if ($totalVariantQuantity <= $this->low_stock_threshold) {
                return 'low_stock';
            }
            return 'in_stock';
        }

        // Check main product quantity
        if ($this->quantity <= 0) {
            return 'out_of_stock';
        }

        if ($this->quantity <= $this->low_stock_threshold) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    public function getDiscountPercentageAttribute(): ?float
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            return round((($this->compare_price - $this->price) / $this->compare_price) * 100, 2);
        }
        
        return null;
    }

    public function getFormattedPriceAttribute(): string
    {
        return config('app.currency_symbol', '$') . number_format($this->price, 2);
    }

    public function getFormattedComparePriceAttribute(): ?string
    {
        return $this->compare_price ? config('app.currency_symbol', '$') . number_format($this->compare_price, 2) : null;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'active' => 'bg-green-100 text-green-800',
            'inactive' => 'bg-red-100 text-red-800',
            'draft' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'active' => 'Active',
            'inactive' => 'Inactive',
            'draft' => 'Draft',
            default => 'Unknown'
        };
    }

    public function getTotalSoldAttribute(): int
    {
        return $this->orderItems()->sum('quantity');
    }

    public function getStockLevelAttribute(): string
    {
        return match($this->stock_status) {
            'out_of_stock' => 'Out of Stock',
            'low_stock' => 'Low Stock',
            'in_stock' => 'In Stock',
            default => 'Available'
        };
    }

    public function getStockBadgeClassAttribute(): string
    {
        return match($this->stock_status) {
            'out_of_stock' => 'bg-red-100 text-red-800',
            'low_stock' => 'bg-amber-100 text-amber-800',
            'in_stock' => 'bg-green-100 text-green-800',
            default => 'bg-blue-100 text-blue-800'
        };
    }

    public function getHasVariantsAttribute(): bool
    {
        return $this->variants()->count() > 0;
    }

    public function getTotalStockAttribute(): int
    {
        if ($this->has_variants) {
            return $this->variants()->sum('quantity');
        }
        
        return $this->quantity;
    }

    // ========== SIMPLIFIED SCOPES ==========

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true)
                     ->where('status', 'active')
                     ->where('published_at', '<=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->visible();
    }

    public function scopeTrending($query)
    {
        return $query->where('is_trending', true)->visible();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInStock($query)
    {
        return $query->where(function($q) {
            $q->where('track_quantity', false)
              ->orWhere('quantity', '>', 0)
              ->orWhereHas('variants', function($q2) {
                  $q2->where('quantity', '>', 0);
              });
        });
    }

    public function scopeLowStock($query)
    {
        return $query->where('track_quantity', true)
                     ->where(function($q) {
                         $q->whereColumn('quantity', '<=', 'low_stock_threshold')
                           ->orWhereHas('variants', function($q2) {
                               $q2->whereColumn('quantity', '<=', DB::raw('products.low_stock_threshold'));
                           });
                     })
                     ->where('quantity', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('track_quantity', true)
                     ->where('quantity', '<=', 0)
                     ->whereDoesntHave('variants', function($q) {
                         $q->where('quantity', '>', 0);
                     });
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // ========== SIMPLIFIED METHODS ==========

    public function decreaseStock(int $quantity): bool
    {
        if (!$this->track_quantity) {
            return true;
        }

        if ($this->quantity < $quantity) {
            return false;
        }

        $this->decrement('quantity', $quantity);
        return true;
    }

    public function isInStock(): bool
    {
        if (!$this->track_quantity) {
            return true;
        }

        if ($this->has_variants) {
            return $this->variants()->where('quantity', '>', 0)->exists();
        }

        return $this->quantity > 0;
    }

    /**
     * Check if product has discount
     */
    public function hasDiscount(): bool
    {
        return !empty($this->compare_price) && $this->compare_price > $this->price;
    }

    /**
     * Get product attributes as simple array
     */
    public function getAttributesArray(): array
    {
        $attributes = [];
        
        foreach ($this->attributes as $attribute) {
            $key = str_replace('_', ' ', $attribute->key);
            $attributes[Str::slug($key)] = [
                'name' => ucwords($key),
                'value' => $attribute->value
            ];
        }
        
        return $attributes;
    }

    /**
     * Get all images including main image
     */
    public function getAllImagesAttribute(): array
    {
        $images = [];
        
        if ($this->main_image) {
            $images[] = [
                'url' => asset('storage/' . $this->main_image),
                'is_default' => true,
                'type' => 'main'
            ];
        }
        
        foreach ($this->images as $image) {
            $images[] = [
                'url' => $image->image_url,
                'is_default' => $image->is_default,
                'type' => 'gallery',
                'id' => $image->id
            ];
        }
        
        return $images;
    }

    /**
     * Get price range for variants
     */
    public function getPriceRangeAttribute(): ?string
    {
        if (!$this->has_variants) {
            return null;
        }
        
        $prices = $this->variants()->pluck('price')->filter()->toArray();
        
        if (empty($prices)) {
            return null;
        }
        
        $minPrice = min($prices);
        $maxPrice = max($prices);
        
        if ($minPrice === $maxPrice) {
            return config('app.currency_symbol', '$') . number_format($minPrice, 2);
        }
        
        return config('app.currency_symbol', '$') . number_format($minPrice, 2) . ' - ' . 
               config('app.currency_symbol', '$') . number_format($maxPrice, 2);
    }
}