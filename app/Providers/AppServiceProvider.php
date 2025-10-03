<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use App\Http\Repositories\Contracts\CompanyRepositoryInterface;
use App\Http\Repositories\Eloquent\CompanyRepository;
use App\Http\Repositories\Contracts\UserRepositoryInterface;
use App\Http\Repositories\Eloquent\UserRepository;
use App\Http\Repositories\Contracts\SurveyRepositoryInterface;
use App\Http\Repositories\Eloquent\SurveyRepository;
use App\Http\Repositories\Contracts\LandingPageRepositoryInterface;
use App\Http\Repositories\Eloquent\LandingPageRepository;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );
        $this->app->bind(
            CompanyRepositoryInterface::class,
            CompanyRepository::class
        );
        $this->app->bind(
            SurveyRepositoryInterface::class,
            SurveyRepository::class
        );
        $this->app->bind(
            LandingPageRepositoryInterface::class,
            LandingPageRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
        Paginator::useBootstrapFive();
    }
}
