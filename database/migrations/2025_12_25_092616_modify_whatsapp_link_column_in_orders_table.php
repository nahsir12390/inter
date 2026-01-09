<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Check if using MySQL
            if (DB::connection()->getDriverName() === 'mysql') {
                // For MySQL, change to TEXT which can hold up to 65,535 characters
                DB::statement('ALTER TABLE orders MODIFY whatsapp_link TEXT NULL');
            } else {
                // For other databases, use the Schema method
                $table->text('whatsapp_link')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Check if using MySQL
            if (DB::connection()->getDriverName() === 'mysql') {
                // Revert to VARCHAR(1000) - longer than default 255
                DB::statement('ALTER TABLE orders MODIFY whatsapp_link VARCHAR(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL');
            } else {
                // For other databases
                $table->string('whatsapp_link', 1000)->nullable()->change();
            }
        });
    }
};