<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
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
        Gate::define('employee', function ($user) {
            return in_array($user->role, ['employee', 'موظف', 'admin', 'مدير']);
        });

        Gate::define('waiter', function ($user) {
            return in_array($user->role, ['waiter', 'نادل', 'admin', 'مدير']);
        });

        Gate::define('admin', function ($user) {
            return in_array($user->role, ['admin', 'مدير']);
        });
    }
}
