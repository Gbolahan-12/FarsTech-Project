<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Profile;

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
        // defPaginator('pagination');

        
        Schema::defaultStringLength(191);
        
        View::composer('*', function ($view) {
        if (Auth::check()) {
            $view->with('userImage', Auth::user()->profile);
        }
    });
    }
}
