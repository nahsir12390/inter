<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;

class ProductImageSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        
        $imageUrls = [
            'https://images.unsplash.com/photo-1546868871-7041f2a55e12?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        ];
        
        foreach ($products as $index => $product) {
            $isDefault = true;
            
            // Add 3-5 images per product
            $imageCount = rand(3, 5);
            for ($i = 0; $i < $imageCount; $i++) {
                $imageIndex = ($index + $i) % count($imageUrls);
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imageUrls[$imageIndex],
                    'thumbnail_path' => $imageUrls[$imageIndex],
                    'is_default' => $isDefault,
                    'order' => $i + 1,
                    'alt_text' => "{$product->name} - Image " . ($i + 1),
                ]);
                
                $isDefault = false; // Only first image is default
            }
        }

        $this->command->info('Product images seeded successfully.');
    }
}