<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // First, check if the column exists and what values are in it
        $ordersWithInvalidStatus = DB::table('orders')
            ->whereNotIn('status', ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'])
            ->get();
        
        // Update any invalid statuses to 'pending'
        if ($ordersWithInvalidStatus->isNotEmpty()) {
            DB::table('orders')
                ->whereNotIn('status', ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'])
                ->update(['status' => 'pending']);
            
            \Log::info('Updated ' . $ordersWithInvalidStatus->count() . ' orders with invalid status to pending');
        }
        
        // Now safely alter the column
        DB::statement("ALTER TABLE orders 
            MODIFY COLUMN status 
            ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled') 
            DEFAULT 'pending'");
    }

    public function down(): void
    {
        // On rollback, keep the enum but allow any values
        DB::statement("ALTER TABLE orders 
            MODIFY COLUMN status 
            VARCHAR(20) 
            DEFAULT 'pending'");
    }
};