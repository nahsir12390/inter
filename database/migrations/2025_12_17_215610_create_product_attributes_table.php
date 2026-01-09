<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('key'); // Simple: "Color", "Size", "Material", etc.
            $table->string('value'); // Simple: "Red", "Large", "Cotton", etc.
            $table->integer('order')->default(0);
            $table->timestamps();
            
            $table->index('product_id');
            $table->index(['product_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attributes');
    }
};