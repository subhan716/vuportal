<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
        Paginator::defaultView('vendor.pagination.tailwind');

        if (request()->header('x-forwarded-proto') === 'https' || str_contains((string) request()->getHost(), 'ngrok')) {
            URL::forceScheme('https');
        }
    }
}
