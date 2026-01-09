<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductAttribute;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'Latest Apple smartphone with advanced camera',
                'price' => 999.99,
                'category_id' => 1, // Electronics
                'brand_id' => 1, // Apple
                'attributes' => [
                    ['key' => 'Color', 'value' => 'Space Black'],
                    ['key' => 'Storage', 'value' => '256GB'],
                    ['key' => 'Screen Size', 'value' => '6.1 inch'],
                ],
                'variants' => [
                    ['name' => '128GB, Space Black', 'price' => 899.99, 'quantity' => 10],
                    ['name' => '256GB, Space Black', 'price' => 999.99, 'quantity' => 5],
                ]
            ],
            [
                'name' => 'Nike Air Max 270',
                'description' => 'Comfortable running shoes',
                'price' => 149.99,
                'category_id' => 4, // Sports
                'brand_id' => 3, // Nike
                'attributes' => [
                    ['key' => 'Color', 'value' => 'Black/White'],
                    ['key' => 'Size', 'value' => 'US 10'],
                ],
                'variants' => [
                    ['name' => 'US 9, Black/White', 'quantity' => 15],
                    ['name' => 'US 10, Black/White', 'quantity' => 20],
                    ['name' => 'US 11, Black/White', 'quantity' => 12],
                ]
            ],
            [
                'name' => 'Samsung 4K Smart TV',
                'description' => '55 inch 4K Ultra HD Smart TV',
                'price' => 699.99,
                'category_id' => 1, // Electronics
                'brand_id' => 2, // Samsung
                'attributes' => [
                    ['key' => 'Screen Size', 'value' => '55 inch'],
                    ['key' => 'Resolution', 'value' => '4K Ultra HD'],
                    ['key' => 'Smart Features', 'value' => 'Yes'],
                ]
            ],
        ];

        foreach ($products as $productData) {
            // Create product
            $product = Product::create([
                'name' => $productData['name'],
                'slug' => Str::slug($productData['name']),
                'description' => $productData['description'],
                'short_description' => substr($productData['description'], 0, 100) . '...',
                'price' => $productData['price'],
                'compare_price' => $productData['price'] * 1.2, // 20% higher
                'sku' => 'PROD-' . strtoupper(Str::random(8)),
                'quantity' => rand(10, 50),
                'category_id' => $productData['category_id'],
                'brand_id' => $productData['brand_id'],
                'is_visible' => true,
                'is_featured' => rand(0, 1),
                'is_trending' => rand(0, 1),
                'status' => 'active',
                'currency' => 'USD',
                'published_at' => now(),
            ]);

            // Add simple attributes (key-value pairs)
            if (isset($productData['attributes'])) {
                $order = 0;
                foreach ($productData['attributes'] as $attribute) {
                    ProductAttribute::create([
                        'product_id' => $product->id,
                        'key' => $attribute['key'],
                        'value' => $attribute['value'],
                        'order' => $order++,
                    ]);
                }
            }

            // Add simple variants
            if (isset($productData['variants'])) {
                foreach ($productData['variants'] as $variant) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $variant['name'],
                        'sku' => 'VAR-' . strtoupper(Str::random(6)),
                        'price' => $variant['price'] ?? null,
                        'quantity' => $variant['quantity'],
                        'is_active' => true,
                    ]);
                }
            }

            // Add placeholder images
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'products/placeholder.jpg',
                'is_default' => true,
                'order' => 0,
                'alt_text' => $product->name,
            ]);

            // Add extra images
            for ($i = 1; $i <= 3; $i++) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'products/placeholder' . $i . '.jpg',
                    'is_default' => false,
                    'order' => $i,
                    'alt_text' => $product->name . ' - Image ' . $i,
                ]);
            }
        }
    }
}