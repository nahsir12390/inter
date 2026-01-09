<?php

namespace App\Models;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use App\Models\Product;
use App\Models\ProductVariant;

class Cart
{
    protected $sessionKey = 'cart';

    
    public function all()
    {
        return Session::get($this->sessionKey, []);
    }

    public function add($productId, $quantity = 1, $attributes = [], $variantId = null)
    {
        $cart = $this->all();
        
        $key = $this->generateKey($productId, $variantId, $attributes);
        
        // Check stock before adding/updating
        $product = Product::with('variants')->findOrFail($productId);
        
        if ($variantId) {
            $variant = ProductVariant::find($variantId);
            if (!$variant || !$variant->is_active) {
                throw new \Exception('Selected variant is not available.');
            }
            
            if ($variant->quantity < ($cart[$key]['quantity'] ?? 0) + $quantity) {
                throw new \Exception('Insufficient stock for selected variant.');
            }
            
            $price = $variant->price ?? $product->price;
            $sku = $variant->sku ?? $product->sku;
            $weight = $variant->weight ?? $product->weight ?? 0;
        } else {
            if ($product->track_quantity && $product->quantity < ($cart[$key]['quantity'] ?? 0) + $quantity) {
                throw new \Exception('Insufficient stock for this product.');
            }
            
            $price = $product->price;
            $sku = $product->sku;
            $weight = $product->weight ?? 0;
        }
        
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'product_id' => $productId,
                'variant_id' => $variantId,
                'product_name' => $product->name,
                'product_slug' => $product->slug,
                'price' => $price,
                'sku' => $sku,
                'image' => $product->main_image_url,
                'quantity' => $quantity,
                'attributes' => $attributes,
                'weight' => $weight,
                'key' => $key
            ];
        }
        
        Session::put($this->sessionKey, $cart);
        
        return $cart[$key];
    }

    public function update($key, $quantity)
    {
        $cart = $this->all();
        
        if (!isset($cart[$key])) {
            return null;
        }

        $item = $cart[$key];
        
        // Check stock before updating
        $maxQuantity = $this->getMaxQuantity($item);
        if ($quantity > $maxQuantity) {
            $quantity = $maxQuantity;
        }

        $cart[$key]['quantity'] = max(1, $quantity);
        Session::put($this->sessionKey, $cart);
        
        return $cart[$key];
    }

    public function remove($key)
    {
        $cart = $this->all();
        
        if (isset($cart[$key])) {
            unset($cart[$key]);
            Session::put($this->sessionKey, $cart);
        }
        
        return true;
    }

    public function clear()
    {
        Session::forget($this->sessionKey);
        return true;
    }

    public function count()
    {
        $cart = $this->all();
        return array_sum(array_column($cart, 'quantity'));
    }

    public function total()
    {
        $cart = $this->all();
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return $total;
    }

    public function formattedTotal()
    {
        $settingService = App::make(\App\Services\SettingService::class);
        return $settingService->formatPrice($this->total());
    }

    public function items()
    {
        $cart = $this->all();
        $items = [];
        
        foreach ($cart as $key => $item) {
            $item['key'] = $key;
            $item['total'] = $item['price'] * $item['quantity'];
            $items[] = $item;
        }
        
        return $items;
    }

    protected function generateKey($productId, $variantId, $attributes)
    {
        $key = (string) $productId;
        
        if ($variantId) {
            $key .= '_' . $variantId;
        }
        
        if (!empty($attributes)) {
            ksort($attributes);
            $key .= '_' . md5(json_encode($attributes));
        }
        
        return $key;
    }

    public function getFormattedItemTotal($key)
    {
        $cart = $this->all();
        if (isset($cart[$key])) {
            $item = $cart[$key];
            $settingService = App::make(\App\Services\SettingService::class);
            return $settingService->formatPrice($item['price'] * $item['quantity']);
        }
        
        $settingService = App::make(\App\Services\SettingService::class);
        return $settingService->formatPrice(0);
    }

    public function getWeight()
    {
        $cart = $this->all();
        $totalWeight = 0;
        
        foreach ($cart as $item) {
            $totalWeight += ($item['weight'] ?? 0) * $item['quantity'];
        }
        
        return $totalWeight;
    }

    public function getItem($key)
    {
        $cart = $this->all();
        return $cart[$key] ?? null;
    }

    public function getMaxQuantity($item)
    {
        if ($item['variant_id']) {
            $variant = ProductVariant::find($item['variant_id']);
            return $variant ? $variant->quantity : 0;
        } else {
            $product = Product::find($item['product_id']);
            if (!$product || !$product->track_quantity) {
                return 999; // Unlimited if not tracking quantity
            }
            return $product->quantity;
        }
    }
}