<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        config(['app.locale' => 'id']);
        Carbon::setLocale('id');
        date_default_timezone_set('Asia/Jakarta');

        // In production, APP_URL is the externally visible URL, including a reverse-proxy prefix.
        // This keeps url(), route(), redirects, and asset() under the configured subdirectory.
        if (app()->environment('production') && trim((string) config('app.url')) !== '') {
            $applicationUrl = rtrim(config('app.url'), '/');
            \URL::forceRootUrl($applicationUrl);
            $scheme = parse_url($applicationUrl, PHP_URL_SCHEME);
            if ($scheme) \URL::forceScheme($scheme);
        }
    }
}
