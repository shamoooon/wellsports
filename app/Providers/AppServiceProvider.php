<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        Gate::before(fn (User $user) => $user->is_active && $user->isSuperAdmin() ? true : null);

        foreach (array_keys(config('admin.permissions', [])) as $permission) {
            Gate::define($permission, fn (User $user) => $user->hasPermission($permission));
        }

        // Product images can be edited from the product form or the media library.
        Gate::define('images.edit', fn (User $user) => $user->hasPermission('products.manage') || $user->hasPermission('media.manage'));

        RateLimiter::for('enquiries', fn (Request $request) => Limit::perMinute(6)->by($request->ip()));
        RateLimiter::for('admin-login', fn (Request $request) => Limit::perMinute(5)->by(strtolower((string) $request->input('email')).'|'.$request->ip()));

        Paginator::defaultView('pagination.default');

        // Shared navigation data for the public layout (header & footer).
        View::composer('layouts.app', function ($view) {
            try {
                $sports = \App\Models\SportCategory::ordered()->get(['id', 'name', 'slug', 'href', 'is_active']);
                $nav = [
                    'navSports' => $sports,
                    'navMenu' => \App\Support\CollectionMenu::build($sports),
                    'navHasBlog' => \App\Models\Post::published()->exists(),
                    'navHasFaq' => \App\Models\Faq::active()->exists(),
                ];
            } catch (\Illuminate\Database\QueryException) {
                // Database not migrated yet: fall back to the config navigation.
                $nav = ['navSports' => collect(), 'navMenu' => ['sports' => [], 'categories' => [], 'min_order' => null], 'navHasBlog' => false, 'navHasFaq' => false];
            }
            $view->with($nav);
        });
    }
}
