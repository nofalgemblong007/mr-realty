<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;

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
        // Prevent lazy loading in non-production
        Model::preventLazyLoading(! app()->isProduction());
        
        // Use Bootstrap 5 for pagination
        Paginator::useBootstrapFive();

        // Force HTTPS in production, but allow local access
        if (app()->isProduction() && !request()->isSecure()) {
            if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
                URL::forceScheme('https');
            } elseif (!app()->runningInConsole() && !in_array(request()->ip(), ['127.0.0.1', '::1'])) {
                 URL::forceScheme('https');
            }
        }
    }
}
