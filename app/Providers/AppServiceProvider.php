<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Register helper file
        $this->registerHelpers();
    }

    public function boot()
    {
        // Share common data with all views
       
    }

    protected function registerHelpers()
    {
        // Load helper file
      
    }
}