<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\Gate::define('manage-settings', function ($user) {
            return in_array($user->role, ['super_admin', 'admin']) || $user->hasAnyRole(['super_admin', 'admin']);
        });

        \Illuminate\Support\Facades\Gate::define('delete-data', function ($user) {
            return $user->role === 'super_admin' || $user->hasRole('super_admin');
        });
    }
}
