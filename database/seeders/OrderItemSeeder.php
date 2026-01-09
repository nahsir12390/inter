<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        // First, let's create some orders if they don't exist
        if (Order::count() === 0) {
            $this->command->info('No orders found. Please run OrderSeeder first or create some orders.');
            return;
        }
        
        $orders = Order::all();
        $products = Product::with('variants')->get();
        
        // Check if we have enough products
        $totalProducts = $products->count();
        if ($totalProducts === 0) {
            $this->command->info('No products found. Please run ProductSeeder first.');
            return;
        }
        
        foreach ($orders as $order) {
            // Each order has 1-4 items, but not more than available products
            $maxItems = min(4, $totalProducts); // Don't request more than available
            $itemCount = rand(1, $maxItems);
            
            // Get random products - handle case when requesting more than available
            $productPool = $products->random(min($itemCount, $totalProducts));
            
            // If only one product is selected, wrap it in an array
            if (!is_array($productPool) && !$productPool instanceof \Illuminate\Support\Collection) {
                $productPool = collect([$productPool]);
            }
            
            foreach ($productPool as $product) {
                $quantity = rand(1, 3);
                $unitPrice = $product->price;
                $variant = null;
                
                // Check if product has simple variants
                if ($product->variants->isNotEmpty()) {
                    $variant = $product->variants->random();
                    $unitPrice = $variant->price ?? $product->price;
                }
                
                $subtotal = $unitPrice * $quantity;
                
                // Prepare attributes from product's simple attributes
                $attributes = [];
                if ($product->attributes->isNotEmpty()) {
                    foreach ($product->attributes as $attr) {
                        $attributes[strtolower($attr->key)] = $attr->value;
                    }
                }
                
                // If variant has a name, add it to attributes
                if ($variant && $variant->name) {
                    $attributes['variant'] = $variant->name;
                }
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'product_sku' => $variant?->sku ?? $product->sku,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'attributes' => !empty($attributes) ? $attributes : null,
                ]);
            }
            
            // Update order subtotal and total based on items
            $itemsSubtotal = $order->items()->sum('subtotal');
            $order->update([
                'subtotal' => $itemsSubtotal,
                'total_amount' => $itemsSubtotal + $order->shipping_amount + $order->tax_amount - $order->discount_amount,
            ]);
        }

        $this->command->info('Order items seeded successfully.');
    }
}