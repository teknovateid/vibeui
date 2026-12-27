<?php

namespace App\Providers;

use Illuminate\Foundation\DevCommands;
use Illuminate\Support\ServiceProvider;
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
         if (config('app.force_https') && ! filter_var(request()->getHost(), FILTER_VALIDATE_IP)) URL::forceScheme('https');

        if ($this->app->runningInConsole() && class_exists(DevCommands::class)) {
            DevCommands::artisan('serve', 'server');
        }
    }
}
