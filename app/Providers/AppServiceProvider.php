<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Hosting memakai proxy TLS, jadi paksa skema https di produksi
        // agar URL form dan asset tidak tertulis http://.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
