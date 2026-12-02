<?php

namespace App\Providers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use App\Models\User;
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
        if (request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        if (str_contains(request()->getHost(), 'ngrok-free.dev') || app()->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::define('access-superadmin', function (User $user) {
            return $user->role === 'superadmin';
        });
    }
}
