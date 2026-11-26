<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use App\Services\WeatherService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFour(); // matches the .pagination styles in layouts/app

        // Gates: general "may this user do this?" checks (UserPolicy is auto-discovered).
        Gate::define('manage-ssg', fn (User $user) => $user->hasRole('Officer'));
        Gate::define('view-reports', fn (User $user) => $user->hasRole('Officer', 'Adviser'));
        Gate::define('use-attendance', fn (User $user) => $user->hasRole('Student'));

        // Every time partials.weather is shown, give it the weather (the Blade file never calls the API).
        View::composer('partials.weather', function ($view) {
            $service = app(WeatherService::class);
            $weather = $service->current();

            $view->with('weather', $weather)
                ->with('weatherLabel', $weather ? $service->label(data_get($weather, 'weather_code')) : null);
        });
    }
}
