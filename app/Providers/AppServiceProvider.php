<?php

namespace App\Providers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;
use Statamic\Facades\GlobalSet;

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
        try {
            $redirects = GlobalSet::find('permanent_redirects')->fileData()['data']['redirects'];
            Config::set('missing-page-redirector.redirects', $redirects);
        } catch (\Throwable $exception) {
        }

    }
}
