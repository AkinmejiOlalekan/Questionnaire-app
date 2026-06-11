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
        if (!app()->runningInConsole() || app()->runningUnitTests()) {
            $tab = request()->query('tab') ?? request()->header('X-Tab-Id');
            if ($tab && preg_match('/^[a-zA-Z0-9_\-]+$/', $tab)) {
                config(['session.cookie' => 'laravel_session_' . $tab]);
            }
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
