<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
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
        // Paksa pakai HTTPS kalau sedang online (Ngrok)
        if($this->app->environment('production') || env('NGROK_URL')) {
            URL::forceScheme('https');
        }
    }
}
