<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Utilizar HTTPS cuando ExpenseFlow se acceda
        // mediante el dominio público de Cloudflare Tunnel.
        if (
            app()->runningInConsole() === false &&
            str_ends_with(
                request()->getHost(),
                '.trycloudflare.com'
            )
        ) {
            URL::forceScheme('https');
        }
    }
}