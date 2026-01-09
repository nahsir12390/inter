<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Fix string settings that might be incorrectly set as json
        $stringSettings = [
            'store_name',
            'store_email', 
            'store_phone',
            'store_address',
            'currency_symbol',
            'currency_position',
            'default_currency',
            'whatsapp_number',
            'delivery_agent_phone',
            'paystack_public_key',
            'paystack_secret_key',
            'paystack_test_public_key',
            'paystack_test_secret_key',
            'mail_from_address',
            'mail_from_name',
            'admin_notification_email',
            'site_title',
            'meta_description',
            'meta_keywords',
            'google_analytics_id',
            'facebook_url',
            'instagram_url',
            'twitter_url'
        ];
        
        foreach ($stringSettings as $key) {
            DB::table('settings')
                ->where('key', $key)
                ->where('type', 'json')
                ->update(['type' => 'string']);
        }
    }

    public function down(): void
    {
        // No rollback needed
    }
};