<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            [
                'name' => 'Nike',
                'description' => 'Just Do It - Athletic footwear and apparel',
                'website' => 'https://nike.com',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Adidas',
                'description' => 'Impossible is Nothing - Sportswear manufacturer',
                'website' => 'https://adidas.com',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Apple',
                'description' => 'Think Different - Technology and electronics',
                'website' => 'https://apple.com',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Samsung',
                'description' => 'Do What You Can\'t - Electronics and appliances',
                'website' => 'https://samsung.com',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Zara',
                'description' => 'Fast fashion clothing and accessories',
                'website' => 'https://zara.com',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Levi\'s',
                'description' => 'Quality denim and casual wear',
                'website' => 'https://levi.com',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Gucci',
                'description' => 'Italian luxury brand of fashion and leather goods',
                'website' => 'https://gucci.com',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Sony',
                'description' => 'Japanese multinational conglomerate corporation',
                'website' => 'https://sony.com',
                'order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($brands as $brand) {
            $brand['slug'] = Str::slug($brand['name']);
            Brand::create($brand);
        }

        $this->command->info('Brands seeded successfully.');
    }
}