<?php

namespace App\Providers;

use App\Models\Blog;
use App\Models\Service;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Share active services and published blog posts with all views
        View::share('services', Service::where('status', true)->get());
        View::share('sidebar_blogs', Blog::where('status', 'published')->latest()->limit(6)->get());
    }
}
