<?php

namespace App\Providers;

use App\Services\PortalLayout;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(PortalLayout::class);
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.tailwind');

        View::composer(['partials.header', 'partials.footer', 'partials.home.contact', 'partials.campus-contacts', 'pages.admissions', 'pages.contact'], function ($view): void {
            $layout = app(PortalLayout::class);

            $view->with(['navigation' => $layout->navigation(), 'contact' => $layout->contact()]);
        });

        if (request()->header('x-forwarded-proto') === 'https' || str_contains((string) request()->getHost(), 'ngrok')) {
            URL::forceScheme('https');
        }
    }
}
