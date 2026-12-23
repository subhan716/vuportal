<?php

namespace App\Providers;

use App\Services\PortalLayout;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(PortalLayout::class);
    }

    public function boot(): void
    {
        Password::defaults(fn (): Password => Password::min(12)->letters()->numbers());

        Paginator::defaultView('vendor.pagination.tailwind');

        View::composer(['layouts.app', 'partials.header', 'partials.footer', 'partials.page-notices', 'partials.home.contact', 'partials.campus-contacts', 'components.search-form', 'vendor.pagination.site', 'pages.*', 'errors::*'], function ($view): void {
            $layout = app(PortalLayout::class);

            $view->with(['navigation' => $layout->navigation(), 'contact' => $layout->contact(), 'site' => $layout->settings(), 'labels' => $layout->labels(), 'social' => $layout->social()]);
        });

        if ($this->app->isProduction() || request()->header('x-forwarded-proto') === 'https' || str_contains((string) request()->getHost(), 'ngrok')) {
            URL::forceScheme('https');
        }
    }
}
