<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingColumnsToOrdersTable extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Check if each column exists before adding it
            
            if (!Schema::hasColumn('orders', 'conversion_fee_percent')) {
                $table->decimal('conversion_fee_percent', 5, 2)->default(0)->after('discount_amount');
            }
            
            if (!Schema::hasColumn('orders', 'conversion_fee_amount')) {
                $table->decimal('conversion_fee_amount', 12, 2)->default(0)->after('conversion_fee_percent');
            }
            
            if (!Schema::hasColumn('orders', 'total_without_fee')) {
                $table->decimal('total_without_fee', 12, 2)->default(0)->after('conversion_fee_amount');
            }
            
            if (!Schema::hasColumn('orders', 'display_currency')) {
                $table->string('display_currency', 3)->default('USD')->after('currency');
            }
            
            if (!Schema::hasColumn('orders', 'base_currency')) {
                $table->string('base_currency', 3)->default('USD')->after('display_currency');
            }
            
            if (!Schema::hasColumn('orders', 'currency_rate')) {
                $table->decimal('currency_rate', 12, 6)->default(1)->after('base_currency');
            }
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Only drop columns if they exist
            if (Schema::hasColumn('orders', 'conversion_fee_percent')) {
                $table->dropColumn('conversion_fee_percent');
            }
            
            if (Schema::hasColumn('orders', 'conversion_fee_amount')) {
                $table->dropColumn('conversion_fee_amount');
            }
            
            if (Schema::hasColumn('orders', 'total_without_fee')) {
                $table->dropColumn('total_without_fee');
            }
            
            if (Schema::hasColumn('orders', 'display_currency')) {
                $table->dropColumn('display_currency');
            }
            
            if (Schema::hasColumn('orders', 'base_currency')) {
                $table->dropColumn('base_currency');
            }
            
            if (Schema::hasColumn('orders', 'currency_rate')) {
                $table->dropColumn('currency_rate');
            }
        });
    }
}