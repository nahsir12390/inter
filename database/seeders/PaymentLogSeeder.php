<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentLog;
use App\Models\Order;

class PaymentLogSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::where('payment_status', 'paid')->get();
        
        foreach ($orders as $order) {
            $status = 'success';
            $amount = $order->total_amount;
            
            PaymentLog::create([
                'reference' => 'PSK_' . strtoupper(substr(md5(uniqid()), 0, 16)),
                'order_code' => $order->order_code,
                'amount' => $amount,
                'currency' => $order->currency,
                'status' => $status,
                'transaction_data' => [
                    'customer' => [
                        'email' => $order->customer_email,
                        'name' => $order->customer_name,
                    ],
                    'metadata' => [
                        'order_id' => $order->id,
                        'order_code' => $order->order_code,
                    ],
                    'authorization' => [
                        'authorization_code' => 'AUTH_' . strtoupper(substr(md5(uniqid()), 0, 12)),
                        'bin' => '408408',
                        'last4' => '4081',
                        'exp_month' => '12',
                        'exp_year' => '2025',
                        'channel' => 'card',
                        'card_type' => 'visa',
                        'bank' => 'TEST BANK',
                        'country_code' => 'NG',
                        'brand' => 'visa',
                        'reusable' => true,
                        'signature' => 'SIG_' . strtoupper(substr(md5(uniqid()), 0, 20)),
                    ],
                    'paid_at' => $order->paid_at?->toDateTimeString(),
                ],
                'event_type' => 'charge.success',
                'metadata' => [
                    'customer_name' => $order->customer_name,
                    'customer_email' => $order->customer_email,
                    'customer_phone' => $order->customer_phone,
                ],
                'is_reconciled' => true,
                'reconciled_at' => $order->paid_at?->copy()->addMinutes(5),
                'created_at' => $order->paid_at,
                'updated_at' => $order->paid_at,
            ]);
        }
        
        // Add some failed payments
        $failedOrders = Order::where('payment_status', 'failed')->get();
        
        foreach ($failedOrders as $order) {
            PaymentLog::create([
                'reference' => 'PSK_' . strtoupper(substr(md5(uniqid()), 0, 16)),
                'order_code' => $order->order_code,
                'amount' => $order->total_amount,
                'currency' => $order->currency,
                'status' => 'failed',
                'transaction_data' => [
                    'customer' => [
                        'email' => $order->customer_email,
                        'name' => $order->customer_name,
                    ],
                    'message' => 'Transaction failed: Insufficient funds',
                ],
                'event_type' => 'charge.failed',
                'error_message' => 'Insufficient funds in account',
                'is_reconciled' => true,
                'created_at' => $order->created_at->copy()->addMinutes(10),
                'updated_at' => $order->created_at->copy()->addMinutes(10),
            ]);
        }

        $this->command->info('Payment logs seeded successfully.');
    }
}