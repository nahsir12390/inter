<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
        $paymentStatuses = ['pending', 'paid', 'failed'];
        $countries = ['US', 'GB', 'CA', 'AU', 'DE', 'FR', 'NG', 'ZA'];
        $countryNames = [
            'US' => 'United States',
            'GB' => 'United Kingdom',
            'CA' => 'Canada',
            'AU' => 'Australia',
            'DE' => 'Germany',
            'FR' => 'France',
            'NG' => 'Nigeria',
            'ZA' => 'South Africa',
        ];
        
        $phoneCodes = [
            'US' => '1', 'GB' => '44', 'CA' => '1', 'AU' => '61',
            'DE' => '49', 'FR' => '33', 'NG' => '234', 'ZA' => '27',
        ];
        
        for ($i = 1; $i <= 50; $i++) {
            $countryCode = $countries[array_rand($countries)];
            $status = $statuses[array_rand($statuses)];
            $paymentStatus = $paymentStatuses[array_rand($paymentStatuses)];
            
            $subtotal = rand(5000, 50000) / 100; // $50 to $500
            $shipping = rand(500, 2000) / 100; // $5 to $20
            $tax = $subtotal * 0.1; // 10% tax
            $total = $subtotal + $shipping + $tax;
            
            $createdAt = Carbon::now()->subDays(rand(0, 60));
            
            $order = Order::create([
                'order_code' => 'ORD' . date('Ymd') . str_pad($i, 4, '0', STR_PAD_LEFT),
                'delivery_code' => 'DEL' . strtoupper(substr(md5(uniqid()), 0, 8)),
                'customer_name' => 'Customer ' . $i,
                'customer_phone' => '7' . str_pad(rand(0, 999999999), 9, '0'),
                'customer_phone_country_code' => $phoneCodes[$countryCode],
                'customer_email' => 'customer' . $i . '@example.com',
                'customer_address' => rand(100, 999) . ' Main Street',
                'customer_city' => ['New York', 'London', 'Toronto', 'Sydney', 'Berlin', 'Paris', 'Lagos', 'Johannesburg'][array_rand($countries)],
                'customer_state' => ['NY', 'LN', 'ON', 'NSW', 'BE', 'IDF', 'LA', 'GP'][array_rand($countries)],
                'customer_country' => $countryNames[$countryCode],
                'customer_country_code' => $countryCode,
                'customer_postal_code' => strtoupper(substr(md5(uniqid()), 0, 6)),
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'shipping_amount' => $shipping,
                'discount_amount' => rand(0, 2) ? rand(100, 1000) / 100 : 0, // $1 to $10 discount sometimes
                'total_amount' => $total,
                'currency' => 'USD',
                'currency_rate' => 1.0,
                'payment_method' => 'paystack',
                'payment_status' => $paymentStatus,
                'status' => $status,
                'notes' => rand(0, 1) ? 'Please deliver before 5 PM' : null,
                'admin_notes' => rand(0, 1) ? 'VIP customer' : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
            
            // Set delivered_at for delivered orders
            if ($status === 'delivered') {
                $order->update([
                    'delivered_at' => $createdAt->copy()->addDays(rand(2, 7))
                ]);
            }
            
            // Set paid_at for paid orders
            if ($paymentStatus === 'paid') {
                $order->update([
                    'paid_at' => $createdAt->copy()->addHours(rand(1, 24))
                ]);
            }
        }

        $this->command->info('Orders seeded successfully.');
    }
}