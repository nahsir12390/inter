<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Order Identification
            $table->string('order_code')->unique();
            $table->string('delivery_code')->unique();
            
            // Customer Information
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->text('customer_address')->nullable();
            $table->string('customer_city')->nullable();
            $table->string('customer_state')->nullable();
            $table->string('customer_country')->nullable()->default('Nigeria');
            $table->string('customer_postal_code')->nullable();
            $table->string('customer_country_code', 2)->nullable(); // Remove 'after' clause
            $table->string('customer_phone_country_code', 5)->nullable(); // Remove 'after' clause
            
            // Pricing
            $table->decimal('subtotal', 12, 2);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('shipping_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            
            // Currency
            $table->string('currency', 3)->default('USD'); // Remove 'after' clause
            $table->decimal('currency_rate', 10, 6)->default(1); // Remove 'after' clause
            
            // Payment Information
            $table->string('payment_reference')->nullable();
            $table->string('payment_method')->default('paystack');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            
            // Order Status
            $table->enum('status', [
                'pending', 
                'payment_received', 
                'confirmed', 
                'processing', 
                'shipped', 
                'delivered', 
                'cancelled'
            ])->default('pending');
            
            // Notes
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();
            
            // WhatsApp Link
            $table->string('whatsapp_link')->nullable();
            
            // Timestamps
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('order_code');
            $table->index('delivery_code');
            $table->index('customer_email');
            $table->index('customer_phone');
            $table->index('payment_status');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};