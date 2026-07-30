<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
        // Laravel ships Tailwind-flavoured pagination markup by default. This
        // site has no Tailwind, so point it at our own styled view instead.
        Paginator::defaultView('vendor.pagination.gcb');
        Paginator::defaultSimpleView('vendor.pagination.gcb');

        // cPanel terminates TLS at the proxy, so PHP can see the request as
        // plain http and generate http:// asset and form URLs on an https
        // page. Force https in production so nothing is blocked as mixed
        // content and no POST is downgraded.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
