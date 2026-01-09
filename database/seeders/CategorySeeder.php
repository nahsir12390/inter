<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Latest electronics and gadgets',
                'order' => 1,
                'is_active' => true,
                'children' => [
                    ['name' => 'Smartphones', 'order' => 1, 'is_active' => true],
                    ['name' => 'Laptops', 'order' => 2, 'is_active' => true],
                    ['name' => 'Tablets', 'order' => 3, 'is_active' => true],
                    ['name' => 'Wearables', 'order' => 4, 'is_active' => true],
                ],
            ],
            [
                'name' => 'Fashion',
                'description' => 'Clothing and accessories',
                'order' => 2,
                'is_active' => true,
                'children' => [
                    ['name' => 'Men\'s Clothing', 'order' => 1, 'is_active' => true],
                    ['name' => 'Women\'s Clothing', 'order' => 2, 'is_active' => true],
                    ['name' => 'Kids\' Clothing', 'order' => 3, 'is_active' => true],
                    ['name' => 'Shoes', 'order' => 4, 'is_active' => true],
                    ['name' => 'Accessories', 'order' => 5, 'is_active' => true],
                ],
            ],
            [
                'name' => 'Home & Kitchen',
                'description' => 'Home appliances and kitchenware',
                'order' => 3,
                'is_active' => true,
                'children' => [
                    ['name' => 'Furniture', 'order' => 1, 'is_active' => true],
                    ['name' => 'Kitchen Appliances', 'order' => 2, 'is_active' => true],
                    ['name' => 'Home Decor', 'order' => 3, 'is_active' => true],
                    ['name' => 'Bedding', 'order' => 4, 'is_active' => true],
                ],
            ],
            [
                'name' => 'Sports & Outdoors',
                'description' => 'Sports equipment and outdoor gear',
                'order' => 4,
                'is_active' => true,
                'children' => [
                    ['name' => 'Exercise Equipment', 'order' => 1, 'is_active' => true],
                    ['name' => 'Outdoor Recreation', 'order' => 2, 'is_active' => true],
                    ['name' => 'Team Sports', 'order' => 3, 'is_active' => true],
                ],
            ],
            [
                'name' => 'Beauty & Health',
                'description' => 'Beauty products and health supplements',
                'order' => 5,
                'is_active' => true,
                'children' => [
                    ['name' => 'Skincare', 'order' => 1, 'is_active' => true],
                    ['name' => 'Makeup', 'order' => 2, 'is_active' => true],
                    ['name' => 'Fragrances', 'order' => 3, 'is_active' => true],
                    ['name' => 'Vitamins', 'order' => 4, 'is_active' => true],
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            $children = $categoryData['children'];
            unset($categoryData['children']);
            
            $categoryData['slug'] = Str::slug($categoryData['name']);
            $parent = Category::create($categoryData);
            
            foreach ($children as $childData) {
                $childData['slug'] = Str::slug($childData['name']);
                $childData['parent_id'] = $parent->id;
                Category::create($childData);
            }
        }

        $this->command->info('Categories seeded successfully.');
    }
}