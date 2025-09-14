<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Country;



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
        // Inject biến $categories vào layout
        View::composer(['components.header', 'components.footer'], function ($view) {
            $categories = Category::all();
            $countries  = Country::all();

            $view->with(compact('categories', 'countries'));
        });
    }
}
