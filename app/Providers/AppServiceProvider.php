<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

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
        // The application is a Vue.js single page application running in
        // history mode, so any URL that does not match a server route must
        // return the SPA view and let the client-side Vue Router handle it.
        Route::view('/', 'app');

        Route::fallback(function () {
            return view('app');
        });
    }
}
