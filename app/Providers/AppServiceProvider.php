<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Render (dan hosting lain) berada di belakang proxy HTTPS. Tanpa ini Laravel membuat URL
        // CSS/JS berawalan http:// sehingga diblokir browser (mixed content) dan tampilan jadi polos.
        if (config('app.env') === 'production') {
            URL::forceHttps();
        }
    }
}
