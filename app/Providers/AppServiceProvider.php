<?php

namespace App\Providers;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\DegreeLevel;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\SuccessStory;
use App\Services\PortalLayout;
use App\Services\SearchIndex;
use App\Services\SearchMarkup;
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

        foreach ([Achiever::class, Course::class, CourseModule::class, DegreeLevel::class, Event::class, FacultyMember::class, SuccessStory::class] as $searchable) {
            $searchable::saved(SearchIndex::forget(...));
            $searchable::deleted(SearchIndex::forget(...));
        }

        Paginator::defaultView('vendor.pagination.tailwind');

        View::composer(['layouts.app', 'partials.header', 'partials.footer', 'partials.page-notices', 'partials.home.contact', 'partials.campus-contacts', 'components.search-form', 'vendor.pagination.site', 'pages.*', 'errors::404'], function ($view): void {
            $layout = app(PortalLayout::class);

            $view->with(['navigation' => $layout->navigation(), 'contact' => $layout->contact(), 'site' => $layout->settings(), 'labels' => $layout->labels(), 'social' => $layout->social(), 'canonical' => $layout->canonicalUrl(), 'markup' => new SearchMarkup($layout)]);
        });

        if ($this->app->isProduction() || request()->header('x-forwarded-proto') === 'https' || str_contains((string) request()->getHost(), 'ngrok')) {
            URL::forceScheme('https');
        }
    }
}
