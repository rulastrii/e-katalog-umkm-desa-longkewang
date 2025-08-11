<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\About;
use App\Models\Team;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Kirim data About ke semua view
        View::composer('*', function ($view) {
            $view->with('about', About::first());
        });

        // Kirim data Teams ke semua view
        View::composer('*', function ($view) {
            $view->with('teams', Team::all());
        });
    }
}
