<?php

namespace App\Providers;

use App\Services\SiteSettings;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SiteSettings::class, fn (): SiteSettings => new SiteSettings);
    }

    public function boot(SiteSettings $siteSettings): void
    {
        Paginator::useTailwind();

        if (! $this->app->runningUnitTests()) {
            $siteSettings->applyMailConfiguration();
        }

        View::composer(['layouts.public', 'public.*', 'layouts.admin', 'admin.*'], function ($view) use ($siteSettings): void {
            $view->with('siteSettings', $siteSettings);
        });
    }
}
