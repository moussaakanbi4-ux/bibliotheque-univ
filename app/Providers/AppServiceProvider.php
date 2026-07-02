<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Protection structurelle contre le N+1 en local
        if (app()->environment('local')) {
            Model::preventLazyLoading();
        }
    }
}
        
