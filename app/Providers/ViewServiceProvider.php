<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Services\SettingService;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share settingService with all frontend views
        View::composer('frontend.*', function ($view) {
            $view->with('settingService', app(SettingService::class));
        });

        // Share settingService with admin views too if needed
        View::composer('admin.*', function ($view) {
            $view->with('settingService', app(SettingService::class));
        });
    }
}