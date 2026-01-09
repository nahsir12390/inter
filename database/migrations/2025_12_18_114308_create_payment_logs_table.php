<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_logs', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('order_code')->index();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('status'); // success, failed, pending, refunded
            $table->json('transaction_data')->nullable();
            $table->string('event_type')->nullable();
            $table->json('metadata')->nullable();
            $table->text('error_message')->nullable();
            $table->boolean('is_reconciled')->default(false);
            $table->string('webhook_id')->nullable();
            $table->timestamp('reconciled_at')->nullable();
            $table->timestamps();
            
            $table->index(['status', 'created_at']);
            $table->index(['order_code', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_logs');
    }
};