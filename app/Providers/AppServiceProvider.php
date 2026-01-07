<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Page;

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
        view()->composer('layout.app', function ($view) {
        $navPages = Page::query()
            ->where('is_published', true)
            ->whereNull('parent_id')
            ->orderBy('order')
            ->with(['children' => function ($q) {
                $q->where('is_published', true)->orderBy('order');
            }])
            ->get(['id', 'title', 'slug', 'parent_id', 'order']);

        $view->with('navPages', $navPages);
    });
    }
}
