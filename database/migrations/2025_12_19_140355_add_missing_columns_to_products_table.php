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
        Schema::table('products', function (Blueprint $table) {
            // Add main_image column for main product image
            if (!Schema::hasColumn('products', 'main_image')) {
                $table->string('main_image')->nullable()->after('has_variations');
            }
            
            // Add currency column for international support
            if (!Schema::hasColumn('products', 'currency')) {
                $table->string('currency', 3)->default('USD')->after('height');
            }
            
            // Add status column (active, inactive, draft)
            if (!Schema::hasColumn('products', 'status')) {
                $table->string('status')->default('active')->after('currency');
            }
            
            // Add dimensions as a text field for formatted dimensions
            if (!Schema::hasColumn('products', 'dimensions')) {
                $table->string('dimensions')->nullable()->after('weight');
            }
            
            // Add trending flag
            if (!Schema::hasColumn('products', 'is_trending')) {
                $table->boolean('is_trending')->default(false)->after('is_featured');
            }
            
            // Add meta fields for SEO
            if (!Schema::hasColumn('products', 'meta_title')) {
                $table->string('meta_title')->nullable()->after('seo_description');
            }
            
            if (!Schema::hasColumn('products', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('meta_title');
            }
            
            if (!Schema::hasColumn('products', 'meta_keywords')) {
                $table->text('meta_keywords')->nullable()->after('meta_description');
            }
            
            if (!Schema::hasColumn('products', 'tags')) {
                $table->text('tags')->nullable()->after('meta_keywords');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Remove added columns
            $columnsToDrop = [
                'main_image',
                'currency',
                'status',
                'dimensions',
                'is_trending',
                'meta_title',
                'meta_description',
                'meta_keywords',
                'tags'
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};