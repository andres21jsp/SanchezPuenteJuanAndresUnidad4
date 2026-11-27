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
        if (app()->runningInConsole()) {
            return;
        }

        $appUrl = config('app.url');
        $configuredHost = parse_url($appUrl, PHP_URL_HOST);

        if (str_ends_with($configuredHost ?? '', '.app.github.dev')) {
            URL::forceRootUrl($appUrl);
            URL::forceScheme('https');
        } elseif (
            str_ends_with(request()->getHost(), '.trycloudflare.com')
        ) {
            URL::forceScheme('https');
        }
    }
}