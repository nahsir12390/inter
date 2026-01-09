<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\AdminSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            
          
     AdminSeeder::class,
            BrandSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            ProductImageSeeder::class,
         SettingsTableSeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class,
            PaymentLogSeeder::class,
        ]);
    }
}